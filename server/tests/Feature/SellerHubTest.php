<?php

namespace Tests\Feature;

use App\Models\CampusSafeZone;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\OrderStatusService;
use App\Support\SellerHub;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Seller Hub pages on real data: dashboard, products, inventory, reviews, payout.
class SellerHubTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private User $seller;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        // Store 2 (owner = user 2) sells 2 x product 2; the seller completes the order; the buyer reviews it.
        $this->seller = $this->storeOwner(2);
        $buyer = User::factory()->create(['first_name' => 'Bea', 'last_name' => 'Buyer']);
        CartService::add($buyer, Product::find(2), 2);
        $this->order = OrderService::placeFromCart($buyer, 'cash', CampusSafeZone::find(1))->first();
        OrderStatusService::change($this->seller, $this->order, 'pending_meetup');
        OrderStatusService::change($this->seller, $this->order->fresh(), 'completed');
        Review::create(['order_id' => $this->order->order_id, 'reviewer_id' => $buyer->user_id, 'store_id' => 2, 'product_id' => 2, 'rating' => 5, 'comment' => 'Great notebooks!']);
    }

    private function hub(string $page)
    {
        return $this->actingAs($this->seller)->withSession(['mode' => 'seller'])->get("/seller/{$page}");
    }

    public function test_dashboard_shows_real_sales_orders_and_activity(): void
    {
        $total = number_format($this->order->fresh()->total(), 2);

        $this->hub('dashboard')
            ->assertOk()
            ->assertSee('₱'.$total)
            ->assertSee($this->order->order_number)
            ->assertSee('Bea Buyer')
            ->assertSee(Product::find(2)->name)
            ->assertSee('Review received')
            ->assertDontSee('ORD-10048')       // old dummy order
            ->assertDontSee('Oct 25 &ndash; Nov 7, 2026', false);
    }

    public function test_products_and_inventory_list_only_this_stores_listings(): void
    {
        $mine = Product::find(2)->name;
        $other = Product::find(1)->name; // store 1

        $this->hub('products')->assertOk()->assertSee($mine)->assertDontSee($other)->assertSee(route('listings.status', 2), false);
        $this->hub('inventory')->assertOk()->assertSee($mine)->assertDontSee($other)->assertSee('Save stock');
    }

    public function test_archiving_from_the_products_page_stays_on_the_page_and_hides_it(): void
    {
        $this->actingAs($this->seller)->from('/seller/products')
            ->patch('/listings/2/status', ['status' => 'archived', 'return' => 'back'])
            ->assertRedirect('/seller/products');

        // Its row (with its archive form) is gone.
        $this->hub('products')->assertDontSee(route('listings.status', 2), false);
        $this->assertSame('archived', Product::find(2)->status);
    }

    public function test_inventory_save_stock_updates_the_product(): void
    {
        $this->actingAs($this->seller)->patchJson('/listings/2/stock', ['stock' => 3])
            ->assertOk()->assertJson(['stock' => 3]);
        $this->assertSame(3, Product::find(2)->stock_count);

        $this->actingAs($this->storeOwner(1))->patchJson('/listings/2/stock', ['stock' => 99])->assertForbidden();
        $this->actingAs($this->seller)->patchJson('/listings/2/stock', ['stock' => -1])->assertStatus(422);
    }

    public function test_reviews_page_lists_reviews_and_the_seller_can_reply(): void
    {
        $review = Review::firstOrFail();

        $this->hub('reviews')->assertOk()->assertSee('Great notebooks!')->assertSee('Bea Buyer')->assertDontSee('Juanjuan');

        $this->actingAs($this->seller)->from('/seller/reviews')
            ->post("/reviews/{$review->review_id}/reply", ['reply' => 'Thank you, Bea!'])
            ->assertRedirect('/seller/reviews');

        $this->assertSame('Thank you, Bea!', $review->fresh()->seller_reply);
        $this->hub('reviews')->assertSee('Your reply:')->assertSee('Edit reply');

        // The reply shows on the product page too.
        $this->get('/products/2')->assertSee('Thank you, Bea!');
    }

    public function test_only_the_store_owner_can_reply(): void
    {
        $review = Review::firstOrFail();

        $this->actingAs($this->storeOwner(1))->post("/reviews/{$review->review_id}/reply", ['reply' => 'Not my store'])->assertForbidden();
        $this->assertNull($review->fresh()->seller_reply);
    }

    public function test_payout_shows_the_ledger_balance(): void
    {
        $total = number_format($this->order->fresh()->total(), 2);

        $this->hub('payout')->assertOk()->assertSee('₱'.$total)->assertSee($this->order->order_number)->assertDontSee('GC1234567');
    }

    public function test_chart_helpers_pick_round_axis_values(): void
    {
        $this->assertSame(2000.0, (float) SellerHub::niceMax(0));
        $this->assertSame(1000.0, (float) SellerHub::niceMax(900));
        $this->assertSame('8k', SellerHub::short(8000));
        $this->assertSame('1.5k', SellerHub::short(1500));
        $this->assertSame('250', SellerHub::short(250));
        $this->assertSame('+50% vs previous 14 days', SellerHub::trend(150, 100));
    }

    public function test_a_user_without_a_store_sees_empty_pages_not_errors(): void
    {
        $nobody = User::factory()->create();

        foreach (['dashboard', 'products', 'inventory', 'reviews', 'payout'] as $page) {
            $this->actingAs($nobody)->withSession(['mode' => 'seller'])->get("/seller/{$page}")->assertOk();
        }
    }
}
