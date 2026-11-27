<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Services\PromotionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

class FlashDealsAndPriceEditTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    public function test_flash_deals_display_active_promotions_link_to_product_page_and_apply_discounts(): void
    {
        $owner = $this->storeOwner(2);
        $product = Product::findOrFail(2);
        $basePrice = (float) $product->price;

        $this->actingAs($owner)->postJson('/seller/promotions', [
            'name' => 'Midterm Flash Sale',
            'description' => 'Limited time discount',
            'discount' => 25,
            'products' => 'All Categories',
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->toDateString(),
        ])->assertCreated();

        $discounted = PromotionService::price($basePrice, 25);

        // Landing page Flash Deals links directly to /products/{id} with discounted & original prices.
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('products.show', $product->product_id).'"', false)
            ->assertSee('-25%')
            ->assertSee('₱'.number_format($discounted, 2))
            ->assertSee('₱'.number_format($basePrice, 2));

        // /products marketplace grid also carries the discounted price, original_price, and discount_percent.
        $this->get('/products')
            ->assertOk()
            ->assertViewHas('products', function (array $products) use ($product, $basePrice, $discounted) {
                $row = collect($products)->firstWhere('id', $product->product_id);

                return $row !== null
                    && (float) $row['price'] === $discounted
                    && (float) $row['original_price'] === $basePrice
                    && (float) $row['discount_percent'] === 25.0;
            });
    }

    public function test_deactivating_promotion_removes_it_from_flash_deals_and_restores_base_price(): void
    {
        $owner = $this->storeOwner(2);
        $product = Product::findOrFail(2);
        $basePrice = (float) $product->price;

        $promoId = $this->actingAs($owner)->postJson('/seller/promotions', [
            'name' => 'Quick Sale',
            'discount' => 30,
            'products' => 'All Categories',
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->addDay()->toDateString(),
        ])->assertCreated()->json('id');

        $this->actingAs($owner)->patchJson("/seller/promotions/{$promoId}/deactivate")->assertOk();

        $this->get('/products')
            ->assertOk()
            ->assertViewHas('products', function (array $products) use ($product, $basePrice) {
                $row = collect($products)->firstWhere('id', $product->product_id);

                return $row !== null
                    && (float) $row['price'] === $basePrice
                    && ! isset($row['discount_percent']);
            });
    }

    public function test_editing_product_price_with_active_promotion_preserves_base_price_in_modal_and_recalculates_discount(): void
    {
        $owner = $this->storeOwner(2);
        $product = Product::findOrFail(2);
        $originalBase = (float) $product->price;

        $promotion = Promotion::create([
            'store_id' => 2,
            'name' => 'Active 20% Promo',
            'discount_percent' => 20,
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addDay(),
        ]);
        $promotion->products()->attach([$product->product_id]);

        // Product page passes base original_price (not discounted price) into listing-form-modal payload.
        $page = $this->actingAs($owner)
            ->withSession(['mode' => 'seller'])
            ->get('/products/'.$product->product_id)
            ->assertOk();

        $html = $page->getContent();
        $this->assertMatchesRegularExpression('/"price":'.preg_quote(json_encode($originalBase), '/').'/', $html);

        // Updating price via POST /listings/{product} persists the new base price and recalculates the 20% promo price.
        $keep = $product->images()->first()->path;
        $this->actingAs($owner)->post('/listings/'.$product->product_id, [
            'name' => $product->name,
            'description' => $product->description ?: 'Updated description',
            'price' => '500.00',
            'stock' => (string) max(1, $product->stock_count),
            'category' => $product->category->name,
            'location' => 'GC Main Campus',
            'condition' => 'Good',
            'mainTag' => $product->course_code_tag ?: 'GEN101',
            'keep_images' => [$keep],
        ], ['Accept' => 'application/json'])->assertOk();

        $this->assertEquals(500.00, (float) $product->fresh()->price);

        // Discounted price on /products/{id} is now 20% off 500.00 = 400.00.
        $this->get('/products/'.$product->product_id)
            ->assertOk()
            ->assertSee('400.00')
            ->assertSee('500.00');
    }

    public function test_vendor_hub_price_update_persists_and_returns_updated_row(): void
    {
        $vendor = User::factory()->create(['user_type' => 'vendor', 'status' => 'active']);
        $created = $this->actingAs($vendor)->postJson('/vendor/products', [
            'name' => 'Campus Lanyard',
            'type' => 'Physical',
            'price' => 120.50,
            'category' => 'School Supplies',
            'description' => 'Green lanyard.',
        ])->assertCreated()->json('product');

        $updated = $this->actingAs($vendor)->postJson('/vendor/products/'.$created['id'], [
            'name' => 'Campus Lanyard',
            'type' => 'Physical',
            'price' => 175.25,
            'category' => 'School Supplies',
            'description' => 'Green lanyard.',
        ])->assertOk()->json('product');

        $this->assertEquals(175.25, (float) $updated['price']);
        $this->assertEquals(175.25, (float) Product::findOrFail($created['id'])->price);
    }

    public function test_marketplace_products_page_exposes_condition_code_and_separate_sidebar_filter_controls(): void
    {
        $response = $this->get('/products')->assertOk();

        $response->assertViewHas('products', function (array $products) {
            return count($products) > 0
                && collect($products)->every(fn ($p) => array_key_exists('condition_code', $p) && array_key_exists('location', $p));
        });

        $response->assertSee('toggleCondition(', false)
            ->assertSee('toggleLocation(', false)
            ->assertSee('clearFilters()', false)
            ->assertSee('No matching products');
    }
}
