<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorReviewsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_vendor_reviews_page(): void
    {
        $this->get('/vendor/reviews')->assertRedirect(route('login'));
    }

    public function test_verified_users_can_see_the_vendor_reviews_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/vendor/reviews');

        $response->assertOk();
        $response->assertSee('Customer Reviews');
        $response->assertSee('Monitor feedback and engage with customers.');
        $response->assertSee('Average Store Rating');
        $response->assertSee('Total Reviews');
        $response->assertSee('Filter Ratings');
        $response->assertSee('All Ratings');
        // Real data (App\Support\VendorHub): this user has no store yet, so the mock rows are gone. VendorHubTest covers real rows.
        $response->assertDontSee('Jessica Taylor');
        $response->assertSee('Rated 0 out of 5');
        $response->assertSee('No reviews match this filter');
        $response->assertSee('Edit reply');
        $response->assertSee('Reply to Review');
        $response->assertSee('visibleReviews', false);
        $response->assertSee('sendReply', false);
        $response->assertSee('startReply', false);
    }
}
