<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\MeetupDetail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// The core-design checkout rules, one test each.
class CheckoutOrderTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private function buyerWithCart(array $lines): User
    {
        $buyer = User::factory()->create(['phone' => '09171234567', 'campus_id' => 1]);
        foreach ($lines as $productId => $qty) {
            CartService::add($buyer, Product::find($productId), $qty);
        }

        return $buyer;
    }

    private function checkout(User $buyer, string $payment = 'cash')
    {
        return $this->actingAs($buyer)->post('/checkout', ['payment_mode' => $payment, 'meetup_location' => 'Student Center']);
    }

    public function test_one_order_per_store(): void
    {
        // Products 2 and 5 are EduStore Hub (store 2); product 1 is Daniel Nacionales (store 1).
        $buyer = $this->buyerWithCart([1 => 1, 2 => 2, 5 => 1]);

        $this->checkout($buyer);

        $this->assertSame(2, Order::count());
        $this->assertSame([1, 2], Order::orderBy('store_id')->pluck('store_id')->all());
        $this->assertSame(2, Order::where('store_id', 2)->first()->items()->count());
    }

    public function test_unit_price_is_a_snapshot(): void
    {
        $buyer = $this->buyerWithCart([3 => 1]); // blazer, 850.00
        $this->checkout($buyer);

        Product::find(3)->update(['price' => 999]); // the seller raises the price later

        $this->assertSame('850.00', OrderItem::first()->unit_price);
        $this->assertSame(850.0, Order::first()->total());
    }

    public function test_stock_goes_down_and_the_cart_is_emptied(): void
    {
        $buyer = $this->buyerWithCart([9 => 3]); // power bank, stock 10

        $this->checkout($buyer);

        $this->assertSame(7, Product::find(9)->stock_count);
        $this->assertSame(0, CartItem::count());
    }

    public function test_status_payment_mode_and_meetup_are_saved(): void
    {
        $buyer = $this->buyerWithCart([4 => 1]);

        $this->checkout($buyer, 'gcash');

        $order = Order::first();
        $this->assertSame('to_pay', $order->status);
        $this->assertSame('online', $order->payment_mode);      // gcash -> online (placeholder mapping)
        $this->assertSame('0.00', $order->platform_fee_amount);  // fee % still undecided
        $this->assertMatchesRegularExpression('/^GC-\d{4}-\d{4}-\d{4}$/', $order->order_number);
        $this->assertSame('Student Center', MeetupDetail::find($order->order_id)->safeZone->name);
    }

    public function test_not_enough_stock_saves_nothing(): void
    {
        $buyer = $this->buyerWithCart([1 => 1, 7 => 2]);
        Product::find(7)->update(['stock_count' => 1]); // someone else bought one meanwhile

        $this->checkout($buyer)->assertSessionHas('status', fn ($s) => str_contains($s, 'Not enough stock'));

        // The whole checkout rolled back: no orders, stock unchanged, cart kept.
        $this->assertSame(0, Order::count());
        $this->assertSame(10, Product::find(1)->stock_count);
        $this->assertSame(2, CartItem::count());
    }

    public function test_empty_cart_cannot_check_out(): void
    {
        $buyer = User::factory()->create(['phone' => '0917', 'campus_id' => 1]);

        $this->checkout($buyer)->assertSessionHas('status', 'Your cart is empty.');
        $this->assertSame(0, Order::count());
    }

    public function test_unknown_meetup_spot_is_rejected(): void
    {
        $buyer = $this->buyerWithCart([1 => 1]);

        $this->actingAs($buyer)->post('/checkout', ['payment_mode' => 'cash', 'meetup_location' => 'Somewhere off campus'])
            ->assertSessionHasErrors('meetup_location');
    }

    public function test_missing_phone_and_campus_are_asked_and_saved(): void
    {
        $buyer = User::factory()->create(['phone' => null, 'campus_id' => null]);
        CartService::add($buyer, Product::find(1));

        $this->actingAs($buyer)->post('/checkout', ['payment_mode' => 'cash', 'meetup_location' => 'Library Lobby'])
            ->assertSessionHasErrors(['phone', 'campus']);

        $this->actingAs($buyer)->post('/checkout', [
            'payment_mode' => 'cash', 'meetup_location' => 'Library Lobby', 'phone' => '09998887777', 'campus' => 'Annex',
        ]);

        $this->assertSame('09998887777', $buyer->fresh()->phone);
        $this->assertSame(2, $buyer->fresh()->campus_id);
        $this->assertSame(1, Order::count());
    }

    public function test_checkout_page_lists_the_cart_and_real_meetup_spots(): void
    {
        $buyer = $this->buyerWithCart([2 => 1]);

        $this->actingAs($buyer)->get('/checkout')
            ->assertOk()
            ->assertSee('Premium Hardbound Notebook')
            ->assertSee('Annex Guard House');
    }
}
