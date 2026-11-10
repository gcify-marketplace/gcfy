<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorPayoutsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_vendor_payouts_page(): void
    {
        $this->get('/vendor/payouts')->assertRedirect(route('login'));
    }

    public function test_verified_users_can_see_the_vendor_payouts_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/vendor/payouts');

        $response->assertOk();
        $response->assertSee('Payouts & Earnings');
        $response->assertSee('Manage bank account connections and payout requests.');
        $response->assertSee('Available Balance');
        $response->assertSee('Pending Payouts');
        $response->assertSee('Total Earnings');
        $response->assertSee('Payout Account');
        $response->assertSee('₱48,750.00');
        $response->assertSee('8842');
        $response->assertSee('Payout History');
        $response->assertSee('Transaction Date');
        $response->assertSee('PO-2048');
        $response->assertSee('Showing 1–5 of 24 payouts');
        $response->assertSee('Request Payout');
        $response->assertSee('Confirm Payout');
        $response->assertSee('request-payout-title');
        $response->assertSee('availableLabel', false);
        $response->assertSee('minPayout', false);
        $response->assertSee('statusTone', false);
    }
}
