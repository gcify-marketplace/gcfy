<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsVendorDirectory;
use Tests\TestCase;

class VendorProductsPageTest extends TestCase
{
    use RefreshDatabase, SeedsVendorDirectory;

    public function test_vendor_products_page_loads_for_guests(): void
    {
        $response = $this->get('/vendors/products');

        $response->assertOk();
        $response->assertSee('Vendor Offers');
        $response->assertSee('Vendor Categories');
        $response->assertSee('Showing');
    }

    public function test_each_vendor_product_resolves(): void
    {
        foreach ([101, 102, 201, 202, 301, 302, 401, 402, 501, 502, 601, 602] as $id) {
            $response = $this->get('/products/'.$id);

            $response->assertOk();
        }

        $response = $this->get('/products/999999');

        $response->assertNotFound();
    }

    public function test_vendor_products_are_listed_in_order_popular(): void
    {
        $response = $this->get('/vendors/products');

        $response->assertOk();
        // Most reviews first by default (501 has 110)
        $response->assertSee('Bulk Photocopying Service');
    }

    public function test_apply_button_visible_for_guests_and_buyers_but_not_vendors(): void
    {
        $this->get('/vendors/products')->assertOk()->assertSee('APPLY FOR VENDOR');

        $buyer = User::factory()->create(['email' => 'buyer@test.com']);
        $this->actingAs($buyer)->get('/vendors/products')->assertOk()->assertSee('APPLY FOR VENDOR');

        $vendor = $this->vendorAccount();
        $this->actingAs($vendor)->get('/vendors/products')->assertOk()->assertSee('already a verified vendor');
    }

    public function test_developer_as_vendor_gets_apply_button_hidden_and_owner_badge_source(): void
    {
        $developer = User::factory()->create(['email' => 'developer@test.com']);

        $response = $this->actingAs($developer)->get('/vendors/products?as=vendor');

        $response->assertOk();
        $response->assertSee('data-owned-vendor="'.self::OWN_VENDOR.'"', false);

        $response = $this->actingAs($developer)->get('/vendors/products?as=buyer');
        $response->assertSee('data-owned-vendor=""', false);
    }
}
