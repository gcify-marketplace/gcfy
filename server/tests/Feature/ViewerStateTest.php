<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Mock\MockProducts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

class ViewerStateTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    public function test_guest_sees_guest_cta(): void
    {
        $response = $this->get('/products/1');

        $response->assertOk();
        $response->assertSee('Log in to message the seller');
    }

    public function test_logged_in_non_seller_does_not_see_owner_cta(): void
    {
        User::factory()->create(); // some other user (product 1's owner, user 1, is seeded)
        $buyer = User::factory()->create(); // a buyer

        $response = $this->actingAs($buyer)->get('/products/1');

        $response->assertOk();
        $response->assertDontSee('Mark as sold');
    }

    public function test_owner_in_seller_mode_sees_owner_cta(): void
    {
        $ownerId = MockProducts::find(1)['seller_id'];
        $owner = User::find($ownerId);

        $response = $this->actingAs($owner)
            ->withSession(['mode' => 'seller'])
            ->get('/products/1');

        $response->assertOk();
        $response->assertSee('Mark as sold');
    }

    public function test_owner_in_buyer_mode_does_not_see_owner_cta(): void
    {
        $ownerId = MockProducts::find(1)['seller_id'];
        $owner = User::find($ownerId);

        $response = $this->actingAs($owner)
            ->withSession(['mode' => 'buyer'])
            ->get('/products/1');

        $response->assertOk();
        $response->assertDontSee('Mark as sold');
    }

    public function test_production_guard_ignores_as_override(): void
    {
        $this->app['env'] = 'production';

        $response = $this->get('/products/1?as=owner');

        $response->assertOk();
        $response->assertDontSee('Mark as sold');
    }

    public function test_unknown_product_returns_404(): void
    {
        $response = $this->get('/products/99999');

        $response->assertNotFound();
    }

    public function test_cart_checkout_profile_routes(): void
    {
        $this->get('/cart')->assertOk();
        $this->get('/checkout')->assertRedirect('/login');
        $this->get('/profile')->assertRedirect('/login');
    }
}
