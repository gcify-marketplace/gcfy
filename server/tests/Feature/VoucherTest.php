<?php

namespace Tests\Feature;

use App\Models\CampusSafeZone;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreTransaction;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherRedemption;
use App\Services\CartService;
use App\Services\OrderStatusService;
use App\Services\VoucherService;
use Database\Seeders\VoucherSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsVendorDirectory;
use Tests\TestCase;

// Promo codes: cart box (POST /cart/voucher), checkout redemption, Vendor Hub "Promotions" (vouchers).
class VoucherTest extends TestCase
{
    use RefreshDatabase, SeedsVendorDirectory;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(VoucherSeeder::class);
        $this->buyer = User::factory()->create(['phone' => '09170000000', 'campus_id' => 1]);
    }

    private function addToCart(int $productId, int $qty = 1): CartItem
    {
        return CartService::add($this->buyer, Product::findOrFail($productId), $qty);
    }

    private function checkout(array $query = []): void
    {
        $this->actingAs($this->buyer)->get('/checkout'.($query ? '?'.http_build_query($query) : ''))->assertOk();
        $this->actingAs($this->buyer)->post('/checkout', [
            'payment_mode' => 'cash',
            'meetup_location' => CampusSafeZone::firstOrFail()->name,
        ])->assertRedirect('/checkout');
    }

    public function test_platform_code_previews_and_is_saved_on_the_order(): void
    {
        $this->addToCart(2);
        $price = (float) Product::find(2)->price;

        $this->actingAs($this->buyer)->postJson('/cart/voucher', ['code' => 'gcfy10'])
            ->assertOk()->assertJsonPath('voucher.code', 'GCFY10')->assertJsonPath('voucher.discount', round($price * 0.1, 2));

        $this->actingAs($this->buyer)->get('/checkout')->assertSee('Promo code GCFY10');
        $this->checkout();

        $order = Order::where('buyer_id', $this->buyer->user_id)->with('items', 'voucherRedemption')->firstOrFail();
        $this->assertSame(round($price * 0.1, 2), $order->discount());
        $this->assertSame(round($price * 0.9, 2), $order->total());
        $this->assertSame(1, VoucherRedemption::count());

        // Once per buyer.
        $this->addToCart(3);
        $this->actingAs($this->buyer)->postJson('/cart/voucher', ['code' => 'GCFY10'])
            ->assertUnprocessable()->assertJsonValidationErrors('code');
    }

    public function test_completed_order_ledger_uses_the_discounted_total(): void
    {
        $this->addToCart(2);
        $this->actingAs($this->buyer)->postJson('/cart/voucher', ['code' => 'GCFY10'])->assertOk();
        $this->checkout();
        $order = Order::where('buyer_id', $this->buyer->user_id)->firstOrFail();
        $seller = $order->store->owner;

        OrderStatusService::change($seller, $order, 'pending_meetup');
        OrderStatusService::change($seller, $order->fresh(), 'completed');

        $this->assertSame($order->fresh()->load('items', 'voucherRedemption')->total(), (float) StoreTransaction::where('order_id', $order->order_id)->value('amount'));
    }

    public function test_empty_selection_gets_a_clear_message(): void
    {
        $this->actingAs($this->buyer)->postJson('/cart/voucher', ['code' => 'GCFY10'])
            ->assertJsonValidationErrors(['code' => 'Select at least one item in your cart first.']);
    }

    public function test_unknown_expired_and_limited_codes_are_refused(): void
    {
        $this->addToCart(2);
        $this->actingAs($this->buyer)->postJson('/cart/voucher', ['code' => 'NOPE'])->assertJsonValidationErrors('code');

        Voucher::create(['code' => 'OLD', 'title' => 'Old', 'discount_type' => 'fixed', 'discount_value' => 50, 'ends_at' => now()->subDay()]);
        $this->actingAs($this->buyer)->postJson('/cart/voucher', ['code' => 'OLD'])->assertJsonValidationErrors('code');

        Voucher::create(['code' => 'ZERO', 'title' => 'Used up', 'discount_type' => 'fixed', 'discount_value' => 50, 'usage_limit' => 0]);
        $this->actingAs($this->buyer)->postJson('/cart/voucher', ['code' => 'ZERO'])->assertJsonValidationErrors('code');

        Voucher::create(['code' => 'BIG', 'title' => 'Big spenders', 'discount_type' => 'fixed', 'discount_value' => 50, 'min_purchase' => 999999]);
        $this->actingAs($this->buyer)->postJson('/cart/voucher', ['code' => 'BIG'])->assertJsonValidationErrors('code');
    }

    public function test_store_code_only_counts_that_stores_items(): void
    {
        // GCMARKET20 belongs to store 7: 20% off from ₱300.
        $own = Product::where('store_id', self::OWN_VENDOR)->where('status', 'active')->where('price', '>=', 300)->firstOrFail();
        $this->addToCart(2); // store 2's item: not counted

        $this->actingAs($this->buyer)->postJson('/cart/voucher', ['code' => 'GCMARKET20'])->assertJsonValidationErrors('code');

        $this->addToCart($own->product_id);
        $this->actingAs($this->buyer)->postJson('/cart/voucher', ['code' => 'GCMARKET20'])
            ->assertOk()->assertJsonPath('voucher.code', 'GCMARKET20');
        $this->assertEquals(round((float) $own->price * 0.2, 2), VoucherService::quote($this->buyer, 'GCMARKET20', VoucherService::cartLines($this->buyer))['discount']);

        $this->checkout();
        $redemption = VoucherRedemption::with('order')->firstOrFail();
        $this->assertSame(self::OWN_VENDOR, $redemption->order->store_id);
    }

    public function test_checkout_orders_only_the_selected_lines(): void
    {
        $keep = $this->addToCart(2);
        $buy = $this->addToCart(3);

        $this->checkout(['items' => (string) $buy->cart_item_id]);

        $this->assertSame([3], Order::where('buyer_id', $this->buyer->user_id)->with('items')->get()->flatMap->items->pluck('product_id')->all());
        $this->assertDatabaseHas('cart_items', ['cart_item_id' => $keep->cart_item_id]);
        $this->assertDatabaseMissing('cart_items', ['cart_item_id' => $buy->cart_item_id]);
    }

    public function test_vendor_creates_edits_and_deactivates_a_code(): void
    {
        $vendor = $this->vendorAccount();
        $payload = ['code' => 'finals15', 'title' => '15% off finals', 'type' => 'percentage', 'value' => 15, 'minPurchase' => 100,
            'startDate' => now()->toDateString(), 'endDate' => now()->addWeek()->toDateString(), 'ongoing' => false, 'usageLimit' => 20];

        $this->actingAs($vendor)->postJson('/vendor/promotions', $payload)->assertCreated();
        $voucher = Voucher::where('code', 'FINALS15')->firstOrFail();
        $this->assertSame(self::OWN_VENDOR, $voucher->store_id);

        $this->actingAs($vendor)->postJson('/vendor/promotions', $payload)->assertJsonValidationErrors('code'); // unique
        $this->actingAs($vendor)->putJson("/vendor/promotions/{$voucher->voucher_id}", ['ongoing' => true, 'endDate' => null] + $payload)->assertOk();
        $this->assertNull($voucher->fresh()->ends_at);

        $this->actingAs($vendor)->get('/vendor/promotions')->assertOk()->assertSee('FINALS15')->assertSee('GCMARKET20')->assertDontSee('FREESHIP');

        // Another store can't touch it; the platform code can't be edited from a store.
        $this->actingAs(Store::find(self::OTHER_VENDOR)->owner)->patchJson("/vendor/promotions/{$voucher->voucher_id}/deactivate")->assertNotFound();
        $platform = Voucher::where('code', 'GCFY10')->first();
        $this->actingAs($vendor)->patchJson("/vendor/promotions/{$platform->voucher_id}/deactivate")->assertNotFound();

        $this->actingAs($vendor)->patchJson("/vendor/promotions/{$voucher->voucher_id}/deactivate")->assertOk();
        $this->actingAs($vendor)->get('/vendor/promotions')->assertDontSee('FINALS15');
    }
}
