<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorPromotionsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_vendor_promotions_page(): void
    {
        $this->get('/vendor/promotions')->assertRedirect(route('login'));
    }

    public function test_verified_users_can_see_the_vendor_promotions_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/vendor/promotions');

        $response->assertOk();
        $response->assertSee('Promotions');
        $response->assertSee('Create New Promotion');
        $response->assertSee('Total Promo Usage');
        $response->assertSee('Total Discount Value Granted');
        $response->assertSee('Active Promotions');
        $response->assertSee('No active promotions yet');
        // Real data (vouchers): this user has no store codes, so the mock AUTUMN20 / FREESHIP rows are gone.
        $response->assertDontSee('FREESHIP');
        $response->assertSee('promotion-modal-title');
        $response->assertSee('Ongoing (no end date)');
        $response->assertSee('open-deactivate-promotion');
        $response->assertSee('₱0.00');
        $response->assertSee('totalUsage', false);
        $response->assertSee('totalDiscount', false);
    }
}
