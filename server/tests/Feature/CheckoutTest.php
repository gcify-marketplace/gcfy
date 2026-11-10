<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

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

    // Was: the store stub accepted the form and said "not connected yet". Now it places real orders.
    public function test_valid_submission_places_the_order(): void
    {
        $user = User::factory()->create(['phone' => '09171234567', 'campus_id' => 1]);
        CartService::add($user, Product::find(2));

        $response = $this->actingAs($user)->post('/checkout', [
            'payment_mode' => 'gcash',
            'meetup_location' => 'Library Lobby',
        ]);

        $response->assertRedirect(route('checkout.index'));
        $response->assertSessionHas('status', fn ($s) => str_starts_with($s, 'Order placed!'));
        $this->assertSame(1, Order::count());
    }

    public function test_invalid_submission_is_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/checkout', [
            'payment_mode' => 'credit-card',
            'meetup_location' => '',
        ]);

        $response->assertSessionHasErrors(['payment_mode', 'meetup_location']);
    }
}
