<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsVendorDirectory;
use Tests\TestCase;

class VendorsDirectoryTest extends TestCase
{
    use RefreshDatabase, SeedsVendorDirectory;

    public function test_vendors_directory_loads_for_guests(): void
    {
        $response = $this->get('/vendors');

        $response->assertOk();
        $response->assertSee('All Vendors', false);
        $response->assertSee('Filter and Search');
        $response->assertSee('GC MarketPlace', false);
        $response->assertSee('Gadget Rescue', false);
        $response->assertSee('Digital Design Hub', false);
    }

    public function test_guest_sees_masked_phone_but_not_the_number(): void
    {
        $response = $this->get('/vendors');

        $response->assertOk();
        $response->assertSee('Log in to view contact');
        $response->assertDontSee('+63903944856', false);
    }

    public function test_logged_in_user_sees_phone_numbers(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'buyer@test.com']));

        $response = $this->get('/vendors');

        $response->assertOk();
        $response->assertSee('+63903944856', false);
    }

    public function test_every_directory_vendor_resolves(): void
    {
        foreach (range(self::OWN_VENDOR, self::OWN_VENDOR + 8) as $id) {
            $response = $this->get('/vendor/'.$id);

            $response->assertOk();
        }

        $response = $this->get('/vendor/999');

        $response->assertNotFound();
    }

    public function test_vendor_account_sees_your_store_badge(): void
    {
        $vendor = $this->vendorAccount();

        $response = $this->actingAs($vendor)->get('/vendors');

        $response->assertOk();
        $response->assertSee('data-owned-vendor="'.self::OWN_VENDOR.'"', false);
    }

    public function test_buyer_does_not_see_your_store_badge(): void
    {
        $buyer = User::factory()->create(['email' => 'buyer@test.com']);

        $response = $this->actingAs($buyer)->get('/vendors');

        $response->assertOk();
        $response->assertSee('data-owned-vendor=""', false);
    }

    public function test_developer_preview_as_vendor_sees_badge(): void
    {
        $developer = User::factory()->create(['email' => 'developer@test.com']);

        $response = $this->actingAs($developer)->get('/vendors?as=vendor');

        $response->assertOk();
        $response->assertSee('data-owned-vendor="'.self::OWN_VENDOR.'"', false);
    }

    public function test_navbar_vendors_parent_links_to_directory(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('href="'.route('vendors.index').'"', false);
    }
}
