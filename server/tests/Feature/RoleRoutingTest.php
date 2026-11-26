<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsVendorDirectory;
use Tests\TestCase;

class RoleRoutingTest extends TestCase
{
    use RefreshDatabase, SeedsVendorDirectory;

    public function test_vendor_profile_redirects_to_own_storefront_owner_view(): void
    {
        $vendor = $this->vendorAccount();

        $response = $this->actingAs($vendor)->get('/profile');

        $response->assertRedirect(route('vendor.show', self::OWN_VENDOR, absolute: false));
    }

    public function test_vendor_sees_owner_view_on_own_storefront(): void
    {
        $vendor = $this->vendorAccount();

        $response = $this->actingAs($vendor)->get('/vendor/'.self::OWN_VENDOR);

        $response->assertOk();
        $response->assertSee('Edit Store');
    }

    public function test_vendor_sees_visitor_view_on_other_storefront(): void
    {
        $vendor = $this->vendorAccount();

        $response = $this->actingAs($vendor)->get('/vendor/'.self::OTHER_VENDOR);

        $response->assertOk();
        $response->assertDontSee('Edit Contact');
    }

    public function test_buyer_sees_visitor_view_on_vendor_one(): void
    {
        $buyer = User::factory()->create(['email' => 'buyer@test.com']);

        $response = $this->actingAs($buyer)->get('/vendor/'.self::OWN_VENDOR);

        $response->assertOk();
        $response->assertDontSee('Edit Store');
    }

    public function test_buyer_profile_is_the_generic_profile_page(): void
    {
        $buyer = User::factory()->create(['email' => 'buyer@test.com']);

        $response = $this->actingAs($buyer)->get('/profile');

        $response->assertOk();
    }

    public function test_buyer_ignores_as_vendor_override(): void
    {
        $buyer = User::factory()->create(['email' => 'buyer@test.com']);

        $response = $this->actingAs($buyer)->get('/vendor/'.self::OWN_VENDOR.'?as=vendor');

        $response->assertOk();
        $response->assertDontSee('Edit Store');
    }

    public function test_walker_keeps_role_across_pages(): void
    {
        $vendor = $this->vendorAccount();

        foreach (['/', '/products', '/vendor/'.self::OWN_VENDOR] as $page) {
            $response = $this->actingAs($vendor)->get($page);

            $response->assertOk();
            $response->assertSee('>Vendor</span>', false);
        }
    }

    public function test_developer_preview_as_vendor_gets_owner_view(): void
    {
        $developer = User::factory()->create(['email' => 'developer@test.com']);

        $response = $this->actingAs($developer)->get('/vendor/'.self::OWN_VENDOR.'?as=vendor');

        $response->assertOk();
        $response->assertSee('Edit Store');
    }

    public function test_developer_preview_as_vendor_profile_redirects_with_override(): void
    {
        $developer = User::factory()->create(['email' => 'developer@test.com']);

        $response = $this->actingAs($developer)->get('/profile?as=vendor');

        $response->assertRedirect(route('vendor.show', ['id' => 1, 'as' => 'vendor'], absolute: false));
    }

    public function test_developer_preview_as_buyer_gets_visitor_view(): void
    {
        $developer = User::factory()->create(['email' => 'developer@test.com']);

        $response = $this->actingAs($developer)->get('/vendor/'.self::OWN_VENDOR.'?as=buyer');

        $response->assertOk();
        $response->assertDontSee('Edit Store');
    }

    public function test_developer_account_sees_switcher_with_current_role_label(): void
    {
        $developer = User::factory()->create(['email' => 'developer@test.com']);

        $response = $this->actingAs($developer)->get('/');

        $response->assertOk();
        $response->assertSee('Dev Role Switcher');
        $response->assertSee('Current: Developer');
    }

    public function test_non_developer_accounts_do_not_see_switcher(): void
    {
        foreach (['buyer@test.com', 'seller@test.com', 'vendor@test.com'] as $email) {
            $user = User::firstWhere('email', $email) ?? User::factory()->create(['email' => $email]);

            $response = $this->actingAs($user)->get('/');

            $response->assertOk();
            $response->assertDontSee('Dev Role Switcher');
        }
    }
}
