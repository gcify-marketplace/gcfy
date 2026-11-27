<?php

namespace Tests\Feature;

use App\Models\CampusSafeZone;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\StoreTransaction;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\Voucher;
use App\Services\CartService;
use App\Services\FeeService;
use App\Services\OrderService;
use App\Services\OrderStatusService;
use Database\Seeders\OrganizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// The modules finished on 2026-11-26: platform fee, meet-up scheduling (logistics), returns & refunds,
// customer support tickets, wishlist, search, login redirect, admin marketplace tools, account lifecycle.
class FinalModulesTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buyer = User::factory()->create(['first_name' => 'Bea', 'last_name' => 'Buyer']);
    }

    /** Buyer orders 1 x product 2 (store 2) and returns the order. */
    private function order(int $productId = 2, int $qty = 1): Order
    {
        CartService::add($this->buyer, Product::find($productId), $qty);

        return OrderService::placeFromCart($this->buyer, 'cash', CampusSafeZone::find(1))->first();
    }

    private function complete(Order $order): Order
    {
        $seller = $order->store->owner;
        OrderStatusService::change($seller, $order, 'pending_meetup');

        return OrderStatusService::change($seller, $order->fresh(), 'completed')->fresh();
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => 1]);
    }

    // ------------------------------------------------------------------ platform fee

    public function test_first_ten_orders_are_fee_free_then_five_percent(): void
    {
        config(['gcfy.fee_free_orders' => 1, 'gcfy.platform_fee_percent' => 5]);

        $first = $this->complete($this->order());
        $this->assertSame('0.00', $first->platform_fee_amount);
        $this->assertDatabaseMissing('store_transactions', ['order_id' => $first->order_id, 'type' => 'fee']);

        $second = $this->complete($this->order());
        $expected = round($second->total() * 0.05, 2);
        $this->assertEquals($expected, (float) $second->platform_fee_amount);
        $this->assertEquals(-$expected, (float) StoreTransaction::where('order_id', $second->order_id)->where('type', 'fee')->value('amount'));

        $trial = FeeService::trial($second->store_id);
        $this->assertFalse($trial['active']);
    }

    // ------------------------------------------------------------------ meet-up scheduling

    public function test_checkout_saves_the_preferred_meetup_time_and_note(): void
    {
        CartService::add($this->buyer, Product::find(2), 1);
        $date = now()->addDays(2)->toDateString();

        $this->actingAs($this->buyer)->post('/checkout', [
            'payment_mode' => 'cash', 'meetup_location' => CampusSafeZone::find(1)->name,
            'phone' => '09171234567', 'campus' => 'Main',
            'meetup_date' => $date, 'meetup_time' => '14:30', 'meetup_notes' => 'Blue shirt',
        ])->assertRedirect(route('checkout.index'));

        $order = Order::where('buyer_id', $this->buyer->user_id)->firstOrFail();
        $this->assertSame("{$date} 14:30", $order->meetup->scheduled_at->format('Y-m-d H:i'));
        $this->assertSame('Blue shirt', $order->meetup->notes);
    }

    public function test_seller_reschedules_and_buyer_gets_a_bell_outsiders_cannot(): void
    {
        $order = $this->order();
        $seller = $order->store->owner;
        $date = now()->addDays(3)->toDateString();

        $this->actingAs($seller)->patch("/orders/{$order->order_id}/meetup", [
            'meetup_location' => CampusSafeZone::find(2)->name, 'meetup_date' => $date, 'meetup_time' => '09:00',
        ])->assertRedirect();

        $order->refresh();
        $this->assertSame(2, (int) $order->meetup->safe_zone_id);
        $this->assertSame("{$date} 09:00", $order->meetup->scheduled_at->format('Y-m-d H:i'));
        $this->assertDatabaseHas('notifications', ['user_id' => $this->buyer->user_id, 'title' => 'Meet-up rescheduled: '.$order->order_number]);

        $this->actingAs(User::factory()->create())->patch("/orders/{$order->order_id}/meetup", [
            'meetup_date' => $date, 'meetup_time' => '09:00',
        ])->assertForbidden();

        // Past times and unknown slots are refused.
        $this->actingAs($seller)->patch("/orders/{$order->order_id}/meetup", ['meetup_date' => now()->subDay()->toDateString(), 'meetup_time' => '09:00'])
            ->assertSessionHasErrors('meetup_date');
        $this->actingAs($seller)->patch("/orders/{$order->order_id}/meetup", ['meetup_date' => $date, 'meetup_time' => '03:00'])
            ->assertSessionHasErrors('meetup_time');
    }

    public function test_buyer_confirms_order_received(): void
    {
        $order = $this->order();
        OrderStatusService::change($order->store->owner, $order, 'pending_meetup');

        $this->actingAs($this->buyer)->patch("/orders/{$order->order_id}/status", ['status' => 'completed', '_return' => '/profile?tab=purchases'])
            ->assertRedirect('/profile?tab=purchases');

        $this->assertSame('completed', $order->fresh()->status);
        $this->assertDatabaseHas('store_transactions', ['order_id' => $order->order_id, 'type' => 'sale']);
    }

    public function test_return_field_only_accepts_local_paths(): void
    {
        $order = $this->order();

        $this->actingAs($this->buyer)->from('/cart')->patch("/orders/{$order->order_id}/status", ['status' => 'cancelled', '_return' => '//evil.test/x'])
            ->assertRedirect('/cart');
    }

    // ------------------------------------------------------------------ returns & refunds

    public function test_full_return_and_refund_flow(): void
    {
        config(['gcfy.fee_free_orders' => 0, 'gcfy.platform_fee_percent' => 5]);
        $order = $this->complete($this->order(2, 2));
        $stock = Product::find(2)->stock_count;
        $seller = $order->store->owner;

        $this->actingAs($this->buyer)->get('/profile?tab=purchases')->assertOk()->assertSee('Return / Refund');

        $this->actingAs($this->buyer)->post("/orders/{$order->order_id}/return", ['reason' => 'Damaged or defective item', 'details' => 'Cracked'])
            ->assertRedirect();
        $return = OrderReturn::where('order_id', $order->order_id)->firstOrFail();
        $this->assertSame('requested', $return->status);
        $this->assertDatabaseHas('notifications', ['user_id' => $seller->user_id, 'title' => 'Return requested: '.$order->order_number]);

        // Only once per order.
        $this->actingAs($this->buyer)->post("/orders/{$order->order_id}/return", ['reason' => 'Other', 'details' => 'again'])
            ->assertSessionHas('error');

        // Another user cannot decide; the seller can.
        $this->actingAs(User::factory()->create())->patch("/returns/{$return->return_id}", ['action' => 'approve'])->assertForbidden();
        $this->actingAs($seller)->patch("/returns/{$return->return_id}", ['action' => 'approve'])->assertRedirect();
        $this->assertSame('approved', $return->fresh()->status);

        $this->actingAs($seller)->patch("/returns/{$return->return_id}", ['action' => 'refund'])->assertRedirect();
        $return->refresh();
        $order->refresh();
        $this->assertSame('refunded', $return->status);
        $this->assertSame('refunded', $order->status);
        $this->assertEquals($order->total(), (float) $return->refund_amount);
        $this->assertEquals(-$order->total(), (float) StoreTransaction::where('order_id', $order->order_id)->where('type', 'refund')->value('amount'));
        $this->assertEquals((float) $order->platform_fee_amount, (float) StoreTransaction::where('order_id', $order->order_id)->where('type', 'fee_reversal')->value('amount'));
        $this->assertSame($stock + 2, Product::find(2)->stock_count);
    }

    public function test_rejecting_needs_a_note_and_returns_expire(): void
    {
        $order = $this->complete($this->order());
        $this->actingAs($this->buyer)->post("/orders/{$order->order_id}/return", ['reason' => 'Changed my mind']);
        $return = OrderReturn::where('order_id', $order->order_id)->firstOrFail();

        $this->actingAs($order->store->owner)->patch("/returns/{$return->return_id}", ['action' => 'reject'])->assertSessionHas('error');
        $this->actingAs($order->store->owner)->patch("/returns/{$return->return_id}", ['action' => 'reject', 'seller_note' => 'Used item'])->assertRedirect();
        $this->assertSame('rejected', $return->fresh()->status);

        // Outside the window: no request possible.
        $late = $this->complete($this->order());
        $late->forceFill(['completed_at' => now()->subDays(30)])->save();
        $this->actingAs($this->buyer)->post("/orders/{$late->order_id}/return", ['reason' => 'Changed my mind'])->assertSessionHas('error');
        $this->assertDatabaseMissing('order_returns', ['order_id' => $late->order_id]);
    }

    public function test_admin_sees_returns_and_can_decide(): void
    {
        $order = $this->complete($this->order());
        $this->actingAs($this->buyer)->post("/orders/{$order->order_id}/return", ['reason' => 'Wrong item received']);
        $return = OrderReturn::firstOrFail();
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/returns')->assertOk()->assertSee($order->order_number)->assertSee('Wrong item received');
        $this->actingAs($admin)->patch("/returns/{$return->return_id}", ['action' => 'approve'])->assertRedirect();
        $this->assertSame('approved', $return->fresh()->status);
    }

    public function test_seller_and_vendor_order_pages_show_the_return(): void
    {
        $order = $this->complete($this->order());
        $this->actingAs($this->buyer)->post("/orders/{$order->order_id}/return", ['reason' => 'Wrong item received']);

        $this->actingAs($order->store->owner)->withSession(['mode' => 'seller'])->get('/seller/orders')
            ->assertOk()->assertSee('Return requested')->assertSee('Approve');
    }

    // ------------------------------------------------------------------ customer support

    public function test_contact_form_creates_a_ticket_and_admin_answers_it(): void
    {
        Mail::fake();
        $this->post('/support/contact', [
            'name' => 'Guest Person', 'email' => 'guest@example.com', 'subject' => 'Order Problem', 'message' => 'Help please', 'role' => 'Guest',
        ])->assertRedirect()->assertSessionHas('success');

        $ticket = SupportTicket::firstOrFail();
        $this->assertSame('guest', $ticket->sender_role);
        $this->assertNull($ticket->user_id);

        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/support')->assertOk()->assertSee('Help please');
        $this->actingAs($admin)->post("/admin/support/{$ticket->ticket_id}/answer", ['reply' => 'We are on it.'])->assertRedirect();
        $this->assertSame('answered', $ticket->fresh()->status);

        $this->actingAs($admin)->patch("/admin/support/{$ticket->ticket_id}/close")->assertRedirect();
        $this->assertSame('closed', $ticket->fresh()->status);

        $this->actingAs($this->buyer)->get('/admin/support')->assertForbidden();
    }

    public function test_members_see_their_tickets_and_articles_have_pages(): void
    {
        $this->actingAs($this->buyer)->post('/support/contact', [
            'name' => 'Bea', 'email' => $this->buyer->email, 'subject' => 'Account Issue', 'message' => 'Hi',
        ]);
        $this->actingAs($this->buyer)->get('/support/contact')->assertOk()->assertSee('Your support tickets')->assertSee('Account Issue');

        $this->get('/support/help-center')->assertOk()->assertSee(route('support.article', 'seller-payouts'), false);
        $this->get('/support/articles/seller-payouts')->assertOk()->assertSee('first 10 completed orders are free');
        $this->get('/support/articles/nope')->assertNotFound();
    }

    // ------------------------------------------------------------------ wishlist, search, login redirect

    public function test_wishlist_toggle_and_profile_tab(): void
    {
        $this->actingAs($this->buyer)->postJson('/wishlist/3')->assertOk()->assertJson(['saved' => true]);
        $this->assertDatabaseHas('wishlist_items', ['user_id' => $this->buyer->user_id, 'product_id' => 3]);

        $this->actingAs($this->buyer)->get('/profile?tab=wishlist')->assertOk()->assertSee(Product::find(3)->name);

        $this->actingAs($this->buyer)->postJson('/wishlist/3')->assertOk()->assertJson(['saved' => false]);
        $this->assertDatabaseMissing('wishlist_items', ['user_id' => $this->buyer->user_id, 'product_id' => 3]);

        $this->app['auth']->forgetGuards();
        $this->postJson('/wishlist/3')->assertUnauthorized();
    }

    public function test_header_search_filters_products_on_the_server(): void
    {
        $name = Product::find(4)->name;
        $other = Product::find(2)->name;

        $query = mb_substr($name, 0, 50);
        $this->get('/products?q='.urlencode($name))->assertOk()->assertSee('for <span class="font-bold text-gray-900">“'.e($query).'”</span>', false)
            ->assertViewHas('products', fn ($products) => collect($products)->pluck('name')->contains($name) && ! collect($products)->pluck('name')->contains($other));
        $this->get('/products?q=zzzznothing')->assertOk()->assertSee('No matches');
    }

    public function test_login_redirect_brings_the_guest_back(): void
    {
        $this->get('/login?redirect='.urlencode('/products/2'))->assertOk();
        $this->post('/login', ['email' => $this->buyer->email, 'password' => 'password'])->assertRedirect(url('/products/2'));
    }

    public function test_login_redirect_ignores_other_sites(): void
    {
        $this->get('/login?redirect='.urlencode('https://evil.test/x'))->assertOk();
        $this->assertNull(session('url.intended'));
    }

    // ------------------------------------------------------------------ admin marketplace + campaigns

    public function test_admin_manages_categories_zones_listings_and_platform_codes(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/catalog')->assertOk()->assertSee('Campus safe zones');

        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Art Supplies', 'kind' => 'essential'])->assertRedirect();
        $this->assertDatabaseHas('categories', ['name' => 'Art Supplies']);

        $this->actingAs($admin)->post('/admin/safe-zones', ['campus_id' => 1, 'name' => 'Gym Entrance'])->assertRedirect();
        $zone = CampusSafeZone::where('name', 'Gym Entrance')->firstOrFail();
        $this->actingAs($admin)->patch("/admin/safe-zones/{$zone->safe_zone_id}")->assertRedirect();
        $this->assertSame(0, (int) $zone->fresh()->is_active);

        $this->actingAs($admin)->patch('/admin/listings/3', ['status' => 'archived', 'reason' => 'Duplicate'])->assertRedirect();
        $this->assertSame('archived', Product::find(3)->status);
        $this->assertDatabaseHas('notifications', ['user_id' => Product::find(3)->store->owner_user_id, 'title' => 'Listing hidden by an admin']);

        $this->actingAs($admin)->post('/admin/vouchers', [
            'code' => 'enroll15', 'title' => 'Enrollment week', 'type' => 'percentage', 'value' => 15, 'startDate' => now()->toDateString(), 'ongoing' => 1,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $voucher = Voucher::where('code', 'ENROLL15')->firstOrFail();
        $this->assertNull($voucher->store_id);
        $this->actingAs($admin)->get('/admin/vouchers')->assertOk()->assertSee('ENROLL15');

        $this->actingAs($this->buyer)->get('/admin/catalog')->assertForbidden();
    }

    public function test_admin_dashboard_shows_platform_fees(): void
    {
        // Redesigned dashboard (ab6f40c): the support line only shows when tickets are open ("N open support tickets").
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Platform Fees');
    }

    // ------------------------------------------------------------------ organizations (database)

    public function test_organization_page_reads_the_database(): void
    {
        $this->seed(OrganizationSeeder::class);

        $this->get('/organizations/ccssc')->assertOk()->assertSee('CCSSC')->assertSee('CCS Tech Week 2026');
        $this->get('/organizations/nso')->assertOk();
        $this->get('/organizations/unknown')->assertNotFound();
    }

    // ------------------------------------------------------------------ account lifecycle

    public function test_account_without_history_is_deleted_with_history_is_closed(): void
    {
        $fresh = User::factory()->create();
        $this->actingAs($fresh)->delete('/profile', ['password' => 'password'])->assertRedirect('/');
        $this->assertDatabaseMissing('users', ['user_id' => $fresh->user_id]);

        $order = $this->order();
        // Open order blocks closing.
        $this->actingAs($this->buyer)->delete('/profile', ['password' => 'password'])->assertSessionHasErrorsIn('userDeletion', 'password');

        OrderStatusService::change($this->buyer, $order, 'cancelled');
        $this->actingAs($this->buyer)->delete('/profile', ['password' => 'password'])->assertRedirect('/');
        $this->assertSame('closed', $this->buyer->fresh()->status);

        // A closed account cannot log in again.
        $this->post('/login', ['email' => $this->buyer->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
