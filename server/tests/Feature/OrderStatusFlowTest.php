<?php

namespace Tests\Feature;

use App\Models\CampusSafeZone;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreTransaction;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// to_pay -> pending_meetup -> completed (or cancelled), and who may do each step.
class OrderStatusFlowTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private User $buyer;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        // Buyer orders 2 notebooks (product 2, store 2 = EduStore Hub, owner user 2, price 45).
        $this->buyer = User::factory()->create();
        CartService::add($this->buyer, Product::find(2), 2);
        $this->order = OrderService::placeFromCart($this->buyer, 'cash', CampusSafeZone::find(1))->first();
    }

    private function move(User $who, string $to)
    {
        return $this->actingAs($who)->from('/admin/orders')->patch("/orders/{$this->order->order_id}/status", ['status' => $to]);
    }

    public function test_seller_walks_the_order_to_completed_and_the_ledger_gets_a_sale(): void
    {
        $seller = $this->storeOwner(2);

        $this->move($seller, 'pending_meetup')->assertSessionHas('status');
        $this->assertSame('pending_meetup', $this->order->fresh()->status);

        $this->move($seller, 'completed');
        $order = $this->order->fresh();
        $this->assertSame('completed', $order->status);
        $this->assertNotNull($order->completed_at);

        // Ledger: one sale row = SUM(quantity * unit_price) = 2 * 45.
        $this->assertSame('90.00', StoreTransaction::where('order_id', $order->order_id)->where('type', 'sale')->value('amount'));
    }

    public function test_steps_cannot_be_skipped(): void
    {
        $this->move($this->storeOwner(2), 'completed')->assertSessionHas('error');
        $this->assertSame('to_pay', $this->order->fresh()->status);
    }

    public function test_buyer_can_cancel_while_to_pay_and_stock_comes_back(): void
    {
        $this->assertSame(8, Product::find(2)->stock_count); // 10 - 2

        $this->move($this->buyer, 'cancelled');

        $this->assertSame('cancelled', $this->order->fresh()->status);
        $this->assertSame(10, Product::find(2)->stock_count);
    }

    public function test_buyer_cannot_confirm_or_complete(): void
    {
        $this->move($this->buyer, 'pending_meetup')->assertSessionHas('error');
        $this->assertSame('to_pay', $this->order->fresh()->status);
    }

    public function test_strangers_cannot_touch_the_order(): void
    {
        $this->move(User::factory()->create(), 'cancelled')->assertForbidden();
        $this->assertSame('to_pay', $this->order->fresh()->status);
    }

    public function test_finished_orders_cannot_change(): void
    {
        $seller = $this->storeOwner(2);
        $this->move($seller, 'pending_meetup');
        $this->move($seller, 'completed');

        $this->move($seller, 'cancelled')->assertSessionHas('error');
        $this->assertSame('completed', $this->order->fresh()->status);
    }

    public function test_admin_sees_orders_and_can_move_them(): void
    {
        $admin = User::factory()->create(['is_admin' => 1]);

        $this->actingAs($admin)->get('/admin/orders')
            ->assertOk()
            ->assertSee($this->order->order_number)
            ->assertSee('EduStore Hub')
            ->assertSee('Confirm meet-up');

        $this->move($admin, 'pending_meetup');
        $this->assertSame('pending_meetup', $this->order->fresh()->status);
    }

    public function test_orders_page_is_admin_only(): void
    {
        $this->actingAs($this->buyer)->get('/admin/orders')->assertForbidden();
    }
}
