<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Store;
use App\Models\User;
use App\Support\LandingPresenter;
use App\Support\VendorPresenter;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// 2026-11-25: app/Support/Mock is gone. These pages now read the database.
class MockMigrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_the_full_seeder_creates_the_vendor_directory_promotions_and_notifications(): void
    {
        $this->assertSame(9, Store::where('store_id', '>=', 7)->whereHas('vendorProfile')->count());
        $this->assertSame('vendor@test.com', Store::find(7)->owner->email);
        $this->assertSame(12, Product::where('product_id', '>=', 101)->count());
        $this->assertSame(4, Promotion::count());
        $this->assertGreaterThan(0, User::firstWhere('email', 'buyer@test.com')->gcfyNotifications()->count());
    }

    public function test_vendor_profile_comes_from_store_images_and_contacts(): void
    {
        $vendor = VendorPresenter::vendor(VendorPresenter::vendors()->where('store_id', 7)->firstOrFail(), withProducts: true);

        $this->assertSame('GC MarketPlace', $vendor['name']);
        $this->assertSame('images/landingPage/LOGO/gc.png', $vendor['logo']);
        $this->assertCount(3, $vendor['showcase_images']);
        $this->assertSame('+63903944856', $vendor['contacts'][0]['phone']);
        $this->assertSame('Hardbound Thesis Printing', $vendor['products'][0]['name']);
        $this->assertContains('Printing', $vendor['tags']);

        $this->get('/vendor/7')->assertOk()->assertSee('GC MarketPlace')->assertSee('Hardbound Thesis Printing');
        $this->get('/vendor/1')->assertNotFound(); // store 1 is a student seller, not a partner vendor
        $this->get('/products/101')->assertOk()->assertSee('Hardbound Thesis Printing');
    }

    public function test_landing_page_uses_live_vendors_deals_stats_and_meetups(): void
    {
        $deals = LandingPresenter::flashDeals();
        $this->assertCount(4, $deals);
        $this->assertSame(840.0, collect($deals)->firstWhere('title', 'Advanced Organic Chemistry')['price']); // 1200 - 30%

        Promotion::query()->update(['ends_at' => now()->subMinute()]);
        $this->assertSame([], LandingPresenter::flashDeals(), 'ended promotions disappear');

        $this->assertNotEmpty(LandingPresenter::meetups());
        $this->get('/')->assertOk()->assertSee('GC MarketPlace')->assertSee('Product Listing');
    }

    public function test_gcash_orders_show_the_sellers_gcash_account_to_the_buyer(): void
    {
        $buyer = User::firstWhere('email', 'buyer@test.com');
        PaymentMethod::create(['store_id' => 2, 'provider' => 'gcash', 'account_name' => 'EduStore Hub', 'account_number' => '09171234567', 'is_default' => 1]);
        Order::create(['order_number' => 'GC-PAY-0001', 'buyer_id' => $buyer->user_id, 'store_id' => 2, 'status' => 'to_pay', 'payment_mode' => 'gcash']);

        $this->actingAs($buyer)->get('/profile?tab=purchases')
            ->assertOk()
            ->assertSee('GCash')
            ->assertSee('09171234567');
    }
}
