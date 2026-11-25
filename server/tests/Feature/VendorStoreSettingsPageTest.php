<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorStoreSettingsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_vendor_store_settings_page(): void
    {
        $this->get('/vendor/store-settings')->assertRedirect(route('login'));
    }

    public function test_verified_users_can_see_the_vendor_store_settings_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/vendor/store-settings');

        $response->assertOk();
        $response->assertSee('Store Settings');
        $response->assertSee('Customize store profile, branding, and social links.');
        $response->assertSee('Store Branding');
        $response->assertSee('Banner Image');
        $response->assertSee('Click to upload banner image');
        $response->assertSee('Store Logo');
        $response->assertSee('Upload New Logo');
        $response->assertSee('Store Name');
        $response->assertSee('Contact Email');
        $response->assertSee('Store Description');
        $response->assertSee('Social Links & Business Details');
        $response->assertSee('Instagram Profile');
        $response->assertSee('Facebook Page');
        $response->assertSee('Business Information');
        $response->assertSee('Company / Vendor Name');
        $response->assertSee('Business Address');
        $response->assertSee('Contact Person');
        $response->assertSee('Second Contact');
        $response->assertSee('Vendor Type'); // vendor_profiles.vendor_type_id (no legal company-type column)
        $response->assertSee('Meet-up Campus');
        $response->assertSee('Connected E-wallet');
        $response->assertSee('Connect New E-wallet');
        $response->assertSee('Discard Changes');
        $response->assertSee('Save Changes');
        $response->assertSee('bannerPreview', false);
        $response->assertSee('handleInput', false);
        $response->assertSee('fileError', false);
        $response->assertSee('open-remove-wallet', false);
    }
}
