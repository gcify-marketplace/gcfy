<?php

namespace Tests\Feature;

use App\Models\CampusSafeZone;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use App\Models\StoreImage;
use App\Models\User;
use App\Models\VendorType;
use App\Services\CartService;
use App\Services\OrderService;
use App\Support\VendorHub;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\SeedsVendorDirectory;
use Tests\TestCase;

// Vendor Hub pages on real data: vendor@test.com owns store 7 ("GC MarketPlace").
class VendorHubTest extends TestCase
{
    use RefreshDatabase, SeedsVendorDirectory;

    private function ownProduct(): Product
    {
        return Product::where('store_id', self::OWN_VENDOR)->where('status', 'active')->orderBy('product_id')->firstOrFail();
    }

    private function placeOrder(Product $product, int $qty = 1): Order
    {
        $buyer = User::factory()->create();
        $product->update(['stock_count' => max($product->stock_count, $qty)]);
        CartService::add($buyer, $product->fresh(), $qty);

        return OrderService::placeFromCart($buyer, 'cash', CampusSafeZone::firstOrFail())->first();
    }

    public function test_dashboard_products_and_inventory_show_the_vendors_own_store(): void
    {
        $vendor = $this->vendorAccount();
        $store = Store::find(self::OWN_VENDOR);
        $product = $this->ownProduct();

        $this->actingAs($vendor)->get('/vendor/dashboard')->assertOk()->assertSee($store->store_name)->assertDontSee('Creative Prints & Services');

        $products = $this->actingAs($vendor)->get('/vendor/products')->assertOk()->assertDontSee('Organic Cotton T-Shirt')->viewData('products');
        $this->assertSame(Product::where('store_id', self::OWN_VENDOR)->count(), count($products));
        $this->assertContains(VendorHub::sku($product->product_id), array_column($products, 'sku'));

        $this->actingAs($vendor)->get('/vendor/inventory')->assertOk()->assertSee(VendorHub::sku($product->product_id));
    }

    public function test_vendor_adds_edits_and_archives_a_product(): void
    {
        Storage::fake('public');
        $vendor = $this->vendorAccount();

        $created = $this->actingAs($vendor)->post('/vendor/products', [
            'name' => 'Binding Service', 'type' => 'Digital', 'price' => 45, 'category' => 'Digital Services',
            'description' => 'Soft binding for thesis copies.', 'image' => UploadedFile::fake()->image('bind.jpg'),
        ], ['Accept' => 'application/json'])->assertCreated()->json('product');

        $product = Product::findOrFail($created['id']);
        $this->assertSame(self::OWN_VENDOR, $product->store_id);
        $this->assertSame('service', $product->product_type);
        $this->assertSame(0, $product->stock_count);
        $this->assertSame(1, $product->images()->where('is_primary', 1)->count());

        $this->actingAs($vendor)->postJson("/vendor/products/{$product->product_id}", [
            'name' => 'Thesis Binding', 'type' => 'Digital', 'price' => 60, 'category' => 'Digital Services',
        ])->assertOk()->assertJsonPath('product.name', 'Thesis Binding');

        $this->actingAs($vendor)->postJson('/vendor/products', ['name' => 'X', 'type' => 'Physical', 'price' => 0, 'category' => 'Nope'])
            ->assertJsonValidationErrors(['price', 'category']);

        $this->actingAs($vendor)->patchJson("/vendor/products/{$product->product_id}/archive")->assertOk();
        $this->assertSame('archived', $product->fresh()->status);

        // Another store's product is not reachable.
        $other = Product::where('store_id', self::OTHER_VENDOR)->firstOrFail();
        $this->actingAs($vendor)->patchJson("/vendor/products/{$other->product_id}/archive")->assertNotFound();
        $this->actingAs($vendor)->postJson("/vendor/products/{$other->product_id}", ['name' => 'Hijack', 'type' => 'Physical', 'price' => 1, 'category' => 'School Supplies'])->assertNotFound();
    }

    public function test_csv_template_and_import(): void
    {
        $vendor = $this->vendorAccount();
        $product = $this->ownProduct();
        $sku = VendorHub::sku($product->product_id);

        $csv = $this->actingAs($vendor)->get('/vendor/inventory/template.csv')->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8')->getContent();
        $this->assertStringContainsString('sku,name,stock', $csv);
        $this->assertStringContainsString($sku, $csv);

        $file = UploadedFile::fake()->createWithContent('stock.csv', "\xEF\xBB\xBFSKU,Name,Stock\n{$sku},Whatever,42\n");
        $this->actingAs($vendor)->post('/vendor/inventory/import', ['file' => $file], ['Accept' => 'application/json'])
            ->assertOk()->assertJsonPath('updated.0.stock', 42);
        $this->assertSame(42, $product->fresh()->stock_count);

        // One bad row -> nothing saved.
        $other = Product::where('store_id', self::OTHER_VENDOR)->firstOrFail();
        $bad = UploadedFile::fake()->createWithContent('stock.csv', "sku,stock\n{$sku},7\n".VendorHub::sku($other->product_id).",9\n");
        $this->actingAs($vendor)->post('/vendor/inventory/import', ['file' => $bad], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('file');
        $this->assertSame(42, $product->fresh()->stock_count);
        $this->assertNotSame(9, $other->fresh()->stock_count);

        $noHeader = UploadedFile::fake()->createWithContent('stock.csv', "{$sku},5\n");
        $this->actingAs($vendor)->post('/vendor/inventory/import', ['file' => $noHeader], ['Accept' => 'application/json'])->assertUnprocessable();

        $negative = UploadedFile::fake()->createWithContent('stock.csv', "sku,stock\n{$sku},-3\n");
        $this->actingAs($vendor)->post('/vendor/inventory/import', ['file' => $negative], ['Accept' => 'application/json'])->assertUnprocessable();
    }

    public function test_orders_page_and_status_buttons(): void
    {
        $vendor = $this->vendorAccount();
        $order = $this->placeOrder($this->ownProduct());

        $rows = $this->actingAs($vendor)->get('/vendor/orders')->assertOk()->assertSee($order->order_number)->viewData('orders');
        $this->assertSame('Pending', $rows[0]['status']);
        $this->assertSame('Pickup', $rows[0]['delivery']['type']);

        $this->actingAs($vendor)->patchJson("/orders/{$order->order_id}/status", ['status' => 'completed'])->assertUnprocessable();
        $this->actingAs($vendor)->patchJson("/orders/{$order->order_id}/status", ['status' => 'pending_meetup'])->assertOk()->assertJsonPath('status', 'pending_meetup');
        $this->actingAs($vendor)->patchJson("/orders/{$order->order_id}/status", ['status' => 'completed'])->assertOk();
        $this->assertSame('completed', $order->fresh()->status);
    }

    public function test_review_reply_saves(): void
    {
        $vendor = $this->vendorAccount();
        $order = $this->placeOrder($this->ownProduct());
        $order->update(['status' => 'completed']);
        $review = Review::create(['order_id' => $order->order_id, 'reviewer_id' => $order->buyer_id, 'store_id' => self::OWN_VENDOR,
            'product_id' => $order->items()->first()->product_id, 'rating' => 4, 'comment' => 'Nice print quality']);

        $this->actingAs($vendor)->get('/vendor/reviews')->assertOk()->assertSee('Nice print quality');
        $this->actingAs($vendor)->postJson("/reviews/{$review->review_id}/reply", ['reply' => 'Salamat po!'])->assertOk();
        $this->assertSame('Salamat po!', $review->fresh()->seller_reply);
    }

    public function test_payouts_page_uses_the_default_wallet(): void
    {
        $vendor = $this->vendorAccount();
        $this->actingAs($vendor)->postJson('/store/payment-methods', ['provider' => 'maya', 'account_name' => 'GC MarketPlace', 'account_number' => '09181112222'])->assertCreated();

        $this->actingAs($vendor)->get('/vendor/payouts')->assertOk()->assertSee('Maya 0918 •••• 2222')->assertDontSee('PO-2048');
    }

    public function test_store_settings_save_profile_contacts_and_logo(): void
    {
        Storage::fake('public');
        $vendor = $this->vendorAccount();
        $type = VendorType::firstOrCreate(['name' => 'Printing']);

        $this->actingAs($vendor)->post('/vendor/store-settings', [
            'name' => 'GC MarketPlace Prints', 'email' => 'prints@example.com', 'description' => 'Fast printing.',
            'instagram' => '@gcprints', 'facebook' => '', 'company' => 'GC Prints Co.', 'address' => 'Olongapo City',
            'contactPerson' => 'Ana Cruz', 'secondContact' => '09170001111', 'companyType' => $type->vendor_type_id, 'campus' => 'Annex',
            'logo' => UploadedFile::fake()->image('logo.png'),
        ], ['Accept' => 'application/json'])->assertOk();

        $store = Store::with(['vendorProfile', 'contacts', 'defaultMeetupZone'])->find(self::OWN_VENDOR);
        $this->assertSame('GC MarketPlace Prints', $store->store_name);
        $this->assertSame('GC Prints Co.', $store->vendorProfile->company_name);
        $this->assertSame($type->vendor_type_id, $store->vendorProfile->vendor_type_id);
        $this->assertSame(2, $store->defaultMeetupZone->campus_id);
        $this->assertSame('@gcprints', $store->contacts->firstWhere('contact_type', 'instagram')->value);
        $this->assertNull($store->contacts->firstWhere('contact_type', 'facebook'));
        $this->assertSame('Ana Cruz', $store->contacts->firstWhere('contact_type', 'phone')->label);
        $logo = StoreImage::where('store_id', self::OWN_VENDOR)->where('image_type', 'logo')->sole();
        Storage::disk('public')->assertExists(substr($logo->path, strlen('storage/')));

        $this->actingAs($vendor)->get('/vendor/store-settings')->assertOk()->assertSee('GC Prints Co.');
    }

    public function test_user_settings_name_password_and_notification_switches(): void
    {
        $vendor = $this->vendorAccount();
        $originalFirst = $vendor->first_name;
        $originalLast = $vendor->last_name;
        $vendor->forceFill(['password' => Hash::make('old-password')])->save();

        $this->actingAs($vendor)->patchJson('/vendor/user-settings', ['name' => 'Vena Dor', 'email' => $vendor->email, 'currentPassword' => 'wrong', 'password' => 'new-password1', 'password_confirmation' => 'new-password1'])
            ->assertJsonValidationErrors('currentPassword');

        $this->actingAs($vendor)->patchJson('/vendor/user-settings', [
            'name' => 'Vena Dor', 'email' => $vendor->email, 'currentPassword' => 'old-password', 'password' => 'new-password1',
            'password_confirmation' => 'new-password1', 'notifyOrders' => false, 'notifyLowStock' => false,
        ])->assertOk();

        $vendor->refresh();
        $this->assertSame($originalFirst, $vendor->first_name);
        $this->assertSame($originalLast, $vendor->last_name);
        $this->assertTrue(Hash::check('new-password1', $vendor->password));
        $this->assertDatabaseHas('user_preferences', ['user_id' => $vendor->user_id, 'notify_orders' => 0, 'notify_low_stock' => 0]);

        // Switches off: no "New order" and no low-stock bell for this vendor.
        $before = Notification::where('user_id', $vendor->user_id)->count();
        $product = $this->ownProduct();
        $product->update(['stock_count' => 1]);
        $this->placeOrder($product->fresh());
        $this->assertSame($before, Notification::where('user_id', $vendor->user_id)->count());
    }

    public function test_low_stock_alert_after_a_sale(): void
    {
        $vendor = $this->vendorAccount();
        $product = $this->ownProduct();
        $product->update(['stock_count' => 3]);

        $this->placeOrder($product->fresh(), 1);

        $this->assertDatabaseHas('notifications', ['user_id' => $vendor->user_id, 'title' => 'Low stock: '.$product->name, 'link_url' => '/vendor/inventory']);
        $this->assertDatabaseHas('notifications', ['user_id' => $vendor->user_id, 'link_url' => '/vendor/orders']);
    }
}
