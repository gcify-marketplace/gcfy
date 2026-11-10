<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavbarTest extends TestCase
{
    use RefreshDatabase;

    public function test_navbar_excludes_retired_scaffold_links(): void
    {
        $this->blade('<x-layout.header />')
            ->assertDontSee(route('catalog.index'), false)
            ->assertDontSee("What's New", false)
            ->assertDontSee('>Catalog<', false)
            ->assertSee('All Products', false);
    }

    public function test_authenticated_user_sees_mini_cart_toggle(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('aria-label="Cart"', false);
        $response->assertSee('aria-controls="mini-cart-panel"', false);
        $response->assertSee(':aria-expanded="open"', false);
        $response->assertSee('Open Full Cart', false);
        $response->assertSee('href="'.route('cart.index').'"', false);
    }

    public function test_guest_cart_icon_goes_to_login_with_redirect(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('aria-label="Cart"', false);
        $response->assertSee('login?redirect=', false);
        $response->assertDontSee('Open Full Cart');
    }

    public function test_profile_dropdown_shows_switch_to_seller_mode_in_buyer_mode(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Switch to Seller Mode');
        $response->assertSee('action="'.route('seller.mode', ['mode' => 'seller']).'"', false);
        $response->assertSee('name="_token"', false);
        $response->assertDontSee('Seller Hub');
    }

    public function test_profile_dropdown_shows_seller_dashboard_in_seller_mode(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'developer@test.com']));

        $response = $this->get('/?as=seller');

        $response->assertOk();
        $response->assertSee('Seller Hub');
        $response->assertSee('href="'.route('seller.dashboard').'"', false);
        $response->assertSee('Switch to Buyer Mode');
        $response->assertSee('action="'.route('seller.mode', ['mode' => 'buyer']).'"', false);
    }

    public function test_account_icon_uses_role_color_and_label(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'developer@test.com']));

        $roles = [
            'buyer' => ['Buyer', 'text-role-buyer'],
            'seller' => ['Seller', 'text-role-seller'],
            'vendor' => ['Vendor', 'text-role-vendor'],
            'admin' => ['Admin', 'text-role-admin'],
            'developer' => ['Developer', 'text-role-developer'],
        ];

        foreach ($roles as $role => [$label, $class]) {
            $response = $this->get('/?as='.$role);

            $response->assertOk();
            $response->assertSee('aria-label="Account menu"', false);
            $response->assertSee('uppercase tracking-widest text-white/70">'.$label.'</', false);
            $response->assertSee($class, false);
        }
    }

    public function test_non_developer_accounts_ignore_as_override(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'seller@test.com']));

        $response = $this->get('/?as=vendor');

        $response->assertOk();
        $response->assertSee('role-seller', false);
        $response->assertDontSee('role-vendor', false);
    }
}
