<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorOrdersPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_vendor_orders_page(): void
    {
        $this->get('/vendor/orders')->assertRedirect(route('login'));
    }

    public function test_verified_users_can_see_the_vendor_orders_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/vendor/orders');

        $response->assertOk();
        $response->assertSee('Customer Orders');
        $response->assertSee('Total Orders');
        $response->assertSee('Pending Orders');
        $response->assertSee('Total Order Revenue');
        $response->assertSee('View details');
        $response->assertSee('Status timeline');
        $response->assertSee('Clear filters');
        // Real data (App\Support\VendorHub): this user has no store yet, so the mock rows are gone. VendorHubTest covers real rows.
        $response->assertDontSee('ORD-9482');
        $response->assertSee('pendingCount: 0', false);
    }

    public function test_the_orders_page_preselects_filters_from_the_query_string(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/vendor/orders?status=pending&fulfillment=unfulfilled')
            ->assertOk()
            ->assertSee("status: 'pending'", false)
            ->assertSee("fulfillment: 'unfulfilled'", false);

        $this->actingAs($user)
            ->get('/vendor/orders?status=bogus')
            ->assertOk()
            ->assertSee("status: 'all'", false)
            ->assertDontSee("status: 'bogus'", false);
    }
}
