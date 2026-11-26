<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    // Was: "renders static placeholder data". The cart now comes from carts + cart_items,
    // so this fills a real cart with the same kinds of lines and checks the same labels.
    // ("Delivery available" is gone: delivery is not in the core design yet.)
    public function test_cart_page_renders_the_buyers_real_cart(): void
    {
        $buyer = User::factory()->create();
        Product::find(10)->update(['stock_count' => 2]);   // EduStore Hub, low stock
        Product::find(6)->update(['stock_count' => 1]);    // Gadget World, sold out below

        CartService::add($buyer, Product::find(1));          // Daniel Nacionales
        CartService::add($buyer, Product::find(10));
        CartService::add($buyer, Product::find(6));
        Product::find(6)->update(['stock_count' => 0]);    // now unavailable

        $response = $this->actingAs($buyer)->get('/cart');

        $response->assertOk();
        $response->assertSee('Shopping Cart');
        $response->assertSee('Daniel Nacionales');
        $response->assertSee('EduStore Hub');
        $response->assertSee('No longer available');
        $response->assertSee('Only 2 left');
        $response->assertSee('GCFY10');
        $response->assertSee('Check Out', false);
    }

    public function test_guest_cart_is_empty(): void
    {
        $this->get('/cart')->assertOk()->assertSee('Your cart is empty');
    }

    public function test_cart_page_can_preview_the_empty_state(): void
    {
        $this->app['env'] = 'local';

        $response = $this->get('/cart?preview=empty');

        $response->assertOk();
        $response->assertSee('Your cart is empty');
        $response->assertSee('Browse Products');
    }

    public function test_product_page_hides_add_to_cart_for_the_owner(): void
    {
        $owner = $this->storeOwner(1);

        $response = $this->actingAs($owner)
            ->withSession(['mode' => 'seller'])
            ->get('/products/1');

        $response->assertOk();
        $response->assertDontSee('Add to Cart');
        $response->assertSee('Edit listing');
    }

    public function test_product_page_shows_add_to_cart_for_buyers(): void
    {
        $buyer = User::factory()->create();

        $response = $this->actingAs($buyer)->get('/products/1');

        $response->assertOk();
        $response->assertSee('Add to Cart');
        $response->assertSee('cart-added', false);
    }

    public function test_product_page_shows_login_links_for_guests(): void
    {
        $response = $this->get('/products/1');

        $response->assertOk();
        $response->assertSee('Add to Cart');
        $response->assertSee('login?redirect=', false);
    }

    public function test_sold_out_product_shows_disabled_add_to_cart(): void
    {
        $viewer = User::factory()->create(['user_id' => 999]);

        $response = $this->actingAs($viewer)->get('/products/12');

        $response->assertOk();
        $response->assertSee('aria-disabled="true"', false);
        $response->assertSee('>Sold<', false);
    }
}
