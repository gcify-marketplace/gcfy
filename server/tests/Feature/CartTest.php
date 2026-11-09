<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_page_renders_static_placeholder_data(): void
    {
        $response = $this->get('/cart');

        $response->assertOk();
        $response->assertSee('Shopping Cart');
        $response->assertSee('Daniel Nacionales');
        $response->assertSee('EduStore Hub');
        $response->assertSee('No longer available');
        $response->assertSee('Only 2 left');
        $response->assertSee('Delivery available');
        $response->assertSee('GCFY10');
        $response->assertSee('Check Out', false);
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
        $owner = User::factory()->create(['user_id' => 1]);

        $response = $this->actingAs($owner)
            ->withSession(['mode' => 'seller'])
            ->get('/products/1');

        $response->assertOk();
        $response->assertDontSee('Add to Cart');
        $response->assertSee('Edit listing');
    }

    public function test_product_page_shows_add_to_cart_for_buyers(): void
    {
        User::factory()->create(['user_id' => 1]);
        $buyer = User::factory()->create(['user_id' => 2]);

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
