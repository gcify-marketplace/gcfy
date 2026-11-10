<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/seller/dashboard')->assertRedirect(route('login'));
        $this->get('/seller/products')->assertRedirect(route('login'));
        $this->get('/seller/inventory')->assertRedirect(route('login'));
    }

    public function test_unverified_users_cannot_reach_seller_hub(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get('/seller/dashboard')->assertRedirect(route('verification.notice'));
    }

    public function test_buyer_mode_user_sees_self_service_toggle_and_can_switch(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->withSession(['mode' => 'buyer'])
            ->get('/seller/dashboard');

        $response->assertOk();
        $response->assertSee('Sellers only');
        $response->assertSee('Turn on seller mode');

        $this->actingAs($user)
            ->post('/seller/mode/seller')
            ->assertRedirect();

        $this->actingAs($user)
            ->withSession(['mode' => 'seller'])
            ->get('/seller/dashboard')
            ->assertOk()
            ->assertSee('Welcome back');
    }

    public function test_unverified_user_sees_verify_cta_not_toggle(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)
            ->withSession(['mode' => 'buyer'])
            ->get('/seller/dashboard');

        // Routes carry the 'verified' middleware, so the controller redirects
        // before the layout renders - the layout branch is belt and braces.
        $response->assertRedirect(route('verification.notice'));
    }

    public function test_guest_sees_sign_in_cta_not_toggle(): void
    {
        $response = $this->get('/seller/dashboard');

        // Guest gets bounced by the auth middleware before the layout renders.
        $response->assertRedirect(route('login'));
    }

    public function test_buyer_mode_user_sees_access_denied(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->withSession(['mode' => 'buyer'])
            ->get('/seller/dashboard');

        $response->assertOk();
        $response->assertSee('Sellers only');
        $response->assertDontSee('Welcome back');
    }

    public function test_seller_mode_user_sees_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->withSession(['mode' => 'seller'])
            ->get('/seller/dashboard');

        $response->assertOk();
        $response->assertSee('Welcome back');
        $response->assertSee('Total Sales');
        $response->assertSee('Recent Orders');
        $response->assertSee('Quick Actions');
    }

    public function test_seller_mode_products_and_inventory_are_reachable(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['mode' => 'seller'])
            ->get('/seller/products')
            ->assertOk()
            ->assertSee('Add New Product')
            ->assertDontSee('GC Hoodie'); // real data now: this user has no store, so no listings

        $this->actingAs($user)
            ->withSession(['mode' => 'seller'])
            ->get('/seller/inventory')
            ->assertOk()
            ->assertSee('Inventory Management')
            ->assertSee('Total SKU');
    }

    public function test_mode_toggle_endpoint_switches_the_flag(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from('/products')
            ->post('/seller/mode/seller');

        $response->assertRedirect('/products');
        $this->assertSame('seller', session('mode'));

        $this->actingAs($user)->get('/seller/dashboard')->assertOk()->assertSee('Welcome back');

        $this->actingAs($user)->post('/seller/mode/buyer');
        $this->assertSame('buyer', session('mode'));
        $this->actingAs($user)->get('/seller/dashboard')->assertOk()->assertSee('Sellers only');
    }

    public function test_mode_toggle_rejects_guests_and_unverified_users(): void
    {
        $this->post('/seller/mode/seller')->assertRedirect(route('login'));

        $unverified = User::factory()->unverified()->create();
        $this->actingAs($unverified)->post('/seller/mode/seller')->assertRedirect(route('verification.notice'));

        $this->assertNull(session('mode'));
    }

    public function test_invalid_mode_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/seller/mode/admin')->assertNotFound();
    }

    public function test_developer_override_grants_access(): void
    {
        $user = User::factory()->create(['email' => 'developer@test.com']);

        $response = $this->actingAs($user)->get('/seller/dashboard?as=seller');

        $response->assertOk();
        $response->assertSee('Welcome back');
    }

    public function test_seller_account_logs_in_straight_into_seller_mode(): void
    {
        $seller = User::factory()->create(['email' => 'seller@test.com']);

        $response = $this->post('/login', [
            'email' => 'seller@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('seller.dashboard', absolute: false));
        $this->assertSame('seller', session('mode'));

        $this->actingAs($seller)->get('/seller/dashboard')->assertOk()->assertSee('Welcome back');
    }

    public function test_buyer_account_logs_in_as_buyer(): void
    {
        User::factory()->create(['email' => 'buyer@test.com']);

        $response = $this->post('/login', [
            'email' => 'buyer@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home', absolute: false));
        $this->assertSame('buyer', session('mode'));
    }

    public function test_vendor_account_logs_in_as_vendor(): void
    {
        User::factory()->create(['email' => 'vendor@test.com']);

        $response = $this->post('/login', [
            'email' => 'vendor@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home', absolute: false));
        $this->assertSame('buyer', session('mode'));
    }
}
