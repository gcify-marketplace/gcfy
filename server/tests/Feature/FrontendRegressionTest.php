<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ListingService;
use App\Support\ProductPresenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsVendorDirectory;
use Tests\TestCase;

// Bugs a headless-browser run found on 2026-11-25 (PHP tests could not see them before):
//   - a double quote inside an x-data="..." comment ended the attribute -> the whole Alpine component broke
//   - Vendor Products "+ Add New Product" called a method outside its Alpine component
//   - the reviews list used freshId without defining it
//   - uploaded images ("storage/...") loaded relative to the page URL (/vendor/storage/... 404)
class FrontendRegressionTest extends TestCase
{
    use RefreshDatabase, SeedsVendorDirectory;

    /** Every x-data="..." attribute must not contain a stray double quote (it would end the attribute). */
    public function test_alpine_components_are_not_cut_by_quotes(): void
    {
        $vendor = $this->vendorAccount();
        $pages = ['/vendor/orders', '/vendor/products', '/vendor/inventory', '/vendor/promotions', '/vendor/payouts', '/vendor/store-settings', '/vendor/user-settings', '/vendor/reviews', '/vendor/messages'];

        foreach ($pages as $page) {
            $html = $this->actingAs($vendor)->get($page)->assertOk()->getContent();
            // An x-data object must end with "}" right before its closing quote.
            preg_match_all('/x-data="(\{.*?)"/s', $html, $m);
            foreach ($m[1] as $src) {
                $this->assertStringEndsWith('}', rtrim($src), "$page: x-data cut short near: ".substr($src, -80));
            }
        }

        $this->get('/products/2')->assertOk()->assertSee('freshId: null', false);
    }

    public function test_add_new_product_button_reaches_its_component(): void
    {
        $this->actingAs($this->vendorAccount())->get('/vendor/products')->assertOk()
            ->assertSee("\$dispatch('vendor-product-create')", false)
            ->assertSee('x-on:vendor-product-create.window="openCreate()"', false);
    }

    public function test_uploaded_image_paths_are_root_relative_and_edits_keep_them(): void
    {
        $this->assertSame('/storage/listings/a.jpg', ProductPresenter::src('storage/listings/a.jpg'));
        $this->assertSame('/images/x.jpg', ProductPresenter::src('/images/x.jpg'));
        $this->assertSame('https://cdn.test/x.jpg', ProductPresenter::src('https://cdn.test/x.jpg'));
        $this->assertSame('', ProductPresenter::src(null));

        $product = Product::findOrFail(1);
        ProductImage::where('product_id', 1)->delete();
        ProductImage::create(['product_id' => 1, 'path' => 'storage/listings/a.jpg', 'is_primary' => 1, 'sort_order' => 0]);
        $this->assertSame('/storage/listings/a.jpg', ProductPresenter::product($product->fresh(['images']))['image']);

        // The edit form sends the displayed "/storage/..." path back as "keep": the photo must stay.
        $owner = $product->store->owner;
        ListingService::save($owner, [
            'category' => $product->category->name, 'location' => array_key_first(ListingService::LOCATIONS), 'name' => $product->name,
            'description' => 'x', 'price' => 10, 'stock' => 1, 'condition' => array_key_first(ListingService::CONDITIONS), 'mainTag' => 'T',
        ], [], ['/storage/listings/a.jpg'], $product);
        $this->assertDatabaseHas('product_images', ['product_id' => 1, 'path' => 'storage/listings/a.jpg']);
    }
}
