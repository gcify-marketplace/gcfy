<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_page_posts_to_checkout_store(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/checkout')
            ->assertOk()
            ->assertSee('action="'.route('checkout.store').'"', false)
            ->assertSee('PLACE TO ORDER');
    }

    public function test_verified_user_sees_the_checkout_page(): void
    {
        $user = User::factory()->create(); // factory users are verified by default

        $this->actingAs($user)->get('/checkout')->assertOk();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/checkout')->assertRedirect('/login');
    }

    public function test_unverified_user_is_redirected_to_verification_notice(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get('/checkout')->assertRedirect(route('verification.notice'));
    }

    public function test_store_stub_accepts_a_valid_submission(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/checkout', [
            'payment_mode' => 'gcash',
            'meetup_location' => 'Gordon College-Annex Building Entrance',
        ]);

        $response->assertRedirect(route('checkout.index'));
        $response->assertSessionHas('status', 'Order placement is not connected yet.');
    }

    public function test_store_stub_rejects_an_invalid_submission(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/checkout', [
            'payment_mode' => 'credit-card',
            'meetup_location' => '',
        ]);

        $response->assertSessionHasErrors(['payment_mode', 'meetup_location']);
    }
}
