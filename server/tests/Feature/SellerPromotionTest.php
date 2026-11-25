<?php

namespace Tests\Feature;

use App\Models\CampusSafeZone;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Seller Hub "Promotions" (promotions + promotion_products) and the promo price at checkout.
class SellerPromotionTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Finals Week Sale',
            'description' => 'Ten percent off everything.',
            'discount' => 10,
            'products' => 'All Categories',
            'starts_on' => now()->toDateString(),
            'ends_on' => now()->addDays(7)->toDateString(),
        ], $overrides);
    }

    public function test_seller_creates_a_promotion_for_all_their_products(): void
    {
        $owner = $this->storeOwner(2);

        $id = $this->actingAs($owner)->postJson('/seller/promotions', $this->payload())->assertCreated()->json('id');

        $promotion = Promotion::findOrFail($id);
        $this->assertSame(2, $promotion->store_id);
        $this->assertEqualsCanonicalizing(
            Product::where('store_id', 2)->where('status', 'active')->pluck('product_id')->all(),
            $promotion->products->pluck('product_id')->all(),
        );

        $this->actingAs($owner)->withSession(['mode' => 'seller'])->get('/seller/promotions')
            ->assertOk()->assertSee('Finals Week Sale')->assertSee('10 % Off')->assertDontSee('Hoodie Bundle Week');
    }

    public function test_status_comes_from_the_dates(): void
    {
        $owner = $this->storeOwner(2);
        $this->actingAs($owner)->postJson('/seller/promotions', $this->payload([
            'name' => 'Later Sale', 'starts_on' => now()->addDays(3)->toDateString(), 'ends_on' => now()->addDays(5)->toDateString(),
        ]))->assertCreated();

        $rows = $this->actingAs($owner)->withSession(['mode' => 'seller'])->get('/seller/promotions')->viewData('promotions');
        $this->assertSame('Scheduled', $rows[0]['status']);
    }

    public function test_validation_and_ownership(): void
    {
        $owner = $this->storeOwner(2);
        $this->actingAs($owner)->postJson('/seller/promotions', $this->payload(['discount' => 95]))->assertJsonValidationErrors('discount');
        $this->actingAs($owner)->postJson('/seller/promotions', $this->payload(['products' => 'Nonexistent']))->assertJsonValidationErrors('products');
        $this->actingAs($owner)->postJson('/seller/promotions', $this->payload(['ends_on' => now()->subDay()->toDateString()]))->assertJsonValidationErrors('ends_on');

        $id = $this->actingAs($owner)->postJson('/seller/promotions', $this->payload())->json('id');
        $this->actingAs($this->storeOwner(1))->patchJson("/seller/promotions/{$id}/deactivate")->assertNotFound();
        $this->actingAs($this->storeOwner(1))->putJson("/seller/promotions/{$id}", $this->payload())->assertNotFound();
    }

    public function test_edit_and_deactivate(): void
    {
        $owner = $this->storeOwner(2);
        $id = $this->actingAs($owner)->postJson('/seller/promotions', $this->payload())->json('id');

        $this->actingAs($owner)->putJson("/seller/promotions/{$id}", $this->payload(['name' => 'Renamed', 'discount' => 25]))->assertOk();
        $this->assertDatabaseHas('promotions', ['promotion_id' => $id, 'name' => 'Renamed', 'discount_percent' => 25]);

        $this->actingAs($owner)->patchJson("/seller/promotions/{$id}/deactivate")->assertOk();
        $this->assertTrue(Promotion::find($id)->ends_at->lte(now()));
    }

    public function test_running_promotion_lowers_cart_product_page_and_order_price(): void
    {
        $owner = $this->storeOwner(2);
        $this->actingAs($owner)->postJson('/seller/promotions', $this->payload(['discount' => 20]))->assertCreated();
        $product = Product::findOrFail(2);
        $expected = round((float) $product->price * 0.8, 2);

        $this->get('/products/2')->assertOk()->assertSee(number_format($expected, 2))->assertSee('-20%');

        $buyer = User::factory()->create();
        CartService::add($buyer, $product, 1);
        $this->assertSame($expected, CartService::items($buyer)[0]['price']);

        OrderService::placeFromCart($buyer, 'cash', CampusSafeZone::firstOrFail());
        $this->assertSame($expected, (float) OrderItem::where('product_id', 2)->latest('order_item_id')->first()->unit_price);
    }
}
