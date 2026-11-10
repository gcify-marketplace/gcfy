<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

class ProductReviewTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    public function test_guest_sees_login_prompt_instead_of_the_review_form(): void
    {
        $response = $this->get('/products/1');

        $response->assertOk();
        $response->assertSee('Log in to write a review');
        $response->assertDontSee('Submit review');
    }

    public function test_logged_in_user_sees_the_review_form(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/products/1');

        $response->assertOk();
        $response->assertSee('Submit review');
        $response->assertSee('name="rating"', false);
        $response->assertDontSee('Log in to write a review');
    }
}
