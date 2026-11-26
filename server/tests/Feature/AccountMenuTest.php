<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsVendorDirectory;
use Tests\TestCase;

class AccountMenuTest extends TestCase
{
    use RefreshDatabase, SeedsVendorDirectory;

    public function test_vendor_account_menu_has_no_profile_item_and_no_duplicate_destinations(): void
    {
        $this->actingAs($this->vendorAccount());

        $html = (string) $this->blade('<x-layout.header />');

        $this->assertStringNotContainsString('>Profile<', $html);
        $this->assertStringNotContainsString('aria-label="Profile"', $html);
        $this->assertStringNotContainsString('href="'.route('profile.edit').'"', $html);
        $this->assertSame(1, substr_count($html, 'href="'.route('vendor.show', self::OWN_VENDOR).'"'));
        $this->assertSame(1, substr_count($html, 'href="'.route('vendor.store-settings').'"'));
    }

    public function test_vendor_bottom_bar_account_links_directly_to_storefront(): void
    {
        $this->actingAs($this->vendorAccount());

        $html = (string) $this->blade('<x-layout.bottom-bar />');

        $this->assertStringContainsString('href="'.route('vendor.show', self::OWN_VENDOR).'"', $html);
        $this->assertStringNotContainsString('href="'.route('profile.edit').'"', $html);

        $this->get(route('vendor.show', self::OWN_VENDOR))->assertOk();
    }

    public function test_seller_account_menus_keep_profile_and_do_not_use_vendor_links(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'seller@test.com']));

        $header = (string) $this->blade('<x-layout.header />');
        $bottomBar = (string) $this->blade('<x-layout.bottom-bar />');

        $this->assertStringContainsString('>Profile<', $header);
        $this->assertStringContainsString('aria-label="Profile"', $header);
        $this->assertStringContainsString('href="'.route('seller.dashboard').'"', $header);
        $this->assertStringNotContainsString(route('vendor.store-settings'), $header);
        $this->assertStringContainsString('href="'.route('profile.edit').'"', $bottomBar);
    }
}
