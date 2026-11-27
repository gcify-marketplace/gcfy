<?php

namespace Tests\Feature;

use App\Models\CampusSafeZone;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Buyer "My Purchases" (profile) and seller "Order Management" (/seller/orders) on real orders.
class OrderPagesTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private User $buyer;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        // Buyer orders 2 notebooks from store 2 (EduStore Hub, owner = user 2).
        $this->buyer = User::factory()->create(['first_name' => 'Bea', 'last_name' => 'Buyer']);
        CartService::add($this->buyer, Product::find(2), 2);
        $this->order = OrderService::placeFromCart($this->buyer, 'cash', CampusSafeZone::find(1))->first();
    }

    private function seller(): User
    {
        return $this->storeOwner(2);
    }

    public function test_buyer_sees_their_orders_with_status_and_cancel_button(): void
    {
        $product = Product::find(2);

        $this->actingAs($this->buyer)->get('/profile?tab=purchases')
            ->assertOk()
            ->assertSee($this->order->order_number)
            ->assertSee($product->name)
            ->assertSee('href="'.route('products.show', $product->product_id).'"', false)
            ->assertSee('Message Seller')
            ->assertSee("detail: { store: {$this->order->store_id}, product: {$product->product_id} }", false)
            ->assertSee('To Pay')
            ->assertSee('Cancel order')
            ->assertDontSee('Sample Item');
    }

    public function test_message_seller_button_appears_on_completed_and_cancelled_purchases(): void
    {
        foreach (['pending_meetup', 'completed', 'cancelled'] as $status) {
            $this->order->update(['status' => $status]);

            $this->actingAs($this->buyer)->get('/profile?tab=purchases')
                ->assertOk()
                ->assertSee('Message Seller')
                ->assertSee("detail: { store: {$this->order->store_id}, product: 2 }", false);
        }
    }

    public function test_buyer_does_not_see_other_peoples_orders(): void
    {
        $other = User::factory()->create();

        $this->actingAs($other)->get('/profile?tab=purchases')
            ->assertOk()
            ->assertDontSee($this->order->order_number)
            ->assertSee('No purchases yet');
    }

    public function test_buyer_cancels_from_the_purchases_tab_and_the_stock_comes_back(): void
    {
        $stock = Product::find(2)->stock_count;

        $this->actingAs($this->buyer)->from('/profile?tab=purchases')
            ->patch("/orders/{$this->order->order_id}/status", ['status' => 'cancelled'])
            ->assertRedirect('/profile?tab=purchases');

        $this->assertSame('cancelled', $this->order->fresh()->status);
        $this->assertSame($stock + 2, Product::find(2)->stock_count);
    }

    public function test_cancel_button_is_gone_once_the_seller_confirms(): void
    {
        $this->order->update(['status' => 'pending_meetup']);

        $this->actingAs($this->buyer)->get('/profile?tab=purchases')
            ->assertSee('To Meet Up')
            ->assertDontSee('Cancel order');
    }

    public function test_seller_sees_their_store_orders_with_real_actions(): void
    {
        $this->actingAs($this->seller())->withSession(['mode' => 'seller'])->get('/seller/orders')
            ->assertOk()
            ->assertSee($this->order->order_number)
            ->assertSee('Bea Buyer')
            ->assertSee('Confirm meet-up')
            ->assertSee('Showing 1 order')
            ->assertDontSee('ORD-1001'); // the old dummy rows are gone
    }

    public function test_seller_does_not_see_other_stores_orders(): void
    {
        $this->actingAs($this->storeOwner(1))->withSession(['mode' => 'seller'])->get('/seller/orders')
            ->assertOk()
            ->assertDontSee($this->order->order_number);
    }

    public function test_seller_confirms_then_completes_from_the_orders_page(): void
    {
        $seller = $this->seller();

        $this->actingAs($seller)->from('/seller/orders')
            ->patch("/orders/{$this->order->order_id}/status", ['status' => 'pending_meetup'])
            ->assertRedirect('/seller/orders');

        $this->actingAs($seller)->withSession(['mode' => 'seller'])->get('/seller/orders')->assertSee('Mark as Completed')->assertSee('Processing');

        $this->actingAs($seller)->from('/seller/orders')
            ->patch("/orders/{$this->order->order_id}/status", ['status' => 'completed']);

        $this->assertSame('completed', $this->order->fresh()->status);
        $this->actingAs($seller)->withSession(['mode' => 'seller'])->get('/seller/orders')->assertSee('No actions: this order is completed.');
    }

    public function test_user_without_a_store_sees_the_no_store_message(): void
    {
        $this->actingAs($this->buyer)->withSession(['mode' => 'seller'])->get('/seller/orders')
            ->assertOk()
            ->assertSee('You do not have a store yet');
    }
}
