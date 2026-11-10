<?php

namespace Tests\Feature;

use App\Models\CampusSafeZone;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\ReviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Reviews and Ratings: only a buyer with a completed order for the product may review it,
// once per order; the average and breakdown come from the reviews table.
class ProductReviewTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    /** A buyer who bought product 1 (store 1) and whose meet-up is completed. */
    private function buyerWithCompletedOrder(): User
    {
        $buyer = User::factory()->create(['first_name' => 'Ana', 'last_name' => 'Reyes']);
        CartService::add($buyer, Product::find(1), 1);
        $order = OrderService::placeFromCart($buyer, 'cash', CampusSafeZone::find(1))->first();
        $order->update(['status' => 'completed', 'completed_at' => now()]);

        return $buyer;
    }

    public function test_guest_sees_login_prompt_instead_of_the_review_form(): void
    {
        $this->get('/products/1')
            ->assertOk()
            ->assertSee('Log in to write a review')
            ->assertDontSee('Submit review');
    }

    public function test_user_without_a_completed_order_is_told_reviews_are_for_buyers(): void
    {
        $this->actingAs(User::factory()->create())->get('/products/1')
            ->assertOk()
            ->assertSee('Reviews are for buyers')
            ->assertDontSee('Submit review');
    }

    public function test_buyer_with_a_completed_order_sees_the_form(): void
    {
        $this->actingAs($this->buyerWithCompletedOrder())->get('/products/1')
            ->assertOk()
            ->assertSee('Submit review')
            ->assertSee('name="rating"', false)
            ->assertDontSee('Log in to write a review');
    }

    public function test_buyer_submits_a_review_and_it_shows_with_the_new_average(): void
    {
        $buyer = $this->buyerWithCompletedOrder();

        $this->actingAs($buyer)->post('/products/1/reviews', ['rating' => 4, 'comment' => 'Works great, met on time.'])
            ->assertRedirect(route('products.show', 1).'#reviews')
            ->assertSessionHas('review', 'saved');

        $review = Review::where('reviewer_id', $buyer->user_id)->firstOrFail();
        $this->assertSame(1, $review->product_id);
        $this->assertSame(Product::find(1)->store_id, $review->store_id);

        $this->actingAs($buyer)->get('/products/1')
            ->assertSee('Works great, met on time.')
            ->assertSee('Ana Reyes')
            ->assertSee('You already reviewed this product')
            ->assertDontSee('Submit review');

        $summary = ReviewService::summary(Product::find(1));
        $this->assertSame(1, $summary['count']);
        $this->assertSame(1, $summary['breakdown'][4]);
    }

    public function test_one_review_per_order(): void
    {
        $buyer = $this->buyerWithCompletedOrder();
        $this->actingAs($buyer)->post('/products/1/reviews', ['rating' => 5]);

        $this->actingAs($buyer)->post('/products/1/reviews', ['rating' => 1])->assertForbidden();
        $this->assertSame(1, Review::where('reviewer_id', $buyer->user_id)->count());
    }

    public function test_cannot_review_without_a_completed_order(): void
    {
        $buyer = User::factory()->create();
        CartService::add($buyer, Product::find(1), 1);
        OrderService::placeFromCart($buyer, 'cash', CampusSafeZone::find(1)); // still to_pay

        $this->actingAs($buyer)->post('/products/1/reviews', ['rating' => 5])->assertForbidden();
        $this->assertSame(0, Review::count());
    }

    public function test_rating_is_required_and_between_1_and_5(): void
    {
        $buyer = $this->buyerWithCompletedOrder();

        $this->actingAs($buyer)->post('/products/1/reviews', ['comment' => 'no stars'])->assertSessionHasErrors('rating');
        $this->actingAs($buyer)->post('/products/1/reviews', ['rating' => 6])->assertSessionHasErrors('rating');
        $this->assertSame(0, Review::count());
    }

    public function test_seller_sees_the_own_listing_message(): void
    {
        $owner = User::find(Product::find(1)->store->owner_user_id);

        $this->actingAs($owner)->get('/products/1')->assertSee('This is your own listing')->assertDontSee('Submit review');
    }

    public function test_the_summary_shows_zero_when_there_are_no_reviews(): void
    {
        $this->assertSame(0, Order::count());
        $summary = ReviewService::summary(Product::find(1));

        $this->assertSame(0, $summary['count']);
        $this->assertEquals(0, $summary['average']);
    }
}
