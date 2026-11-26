<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// The marketplace pages read from the products / stores tables, not from mock arrays.
class ProductCatalogTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    public function test_product_list_comes_from_the_database(): void
    {
        Product::forceCreate([
            'store_id' => 6, 'category_id' => 2, 'name' => 'Brand New DB Listing', 'price' => 99, 'stock_count' => 3,
        ]);

        $this->get('/products')
            ->assertOk()
            ->assertSee('Buds 2 Pro TWS Bluetooth 5.4')
            ->assertSee('Brand New DB Listing');
    }

    public function test_archived_products_are_hidden(): void
    {
        Product::find(1)->update(['status' => 'archived']);

        $this->get('/products')->assertDontSee('Buds 2 Pro TWS Bluetooth 5.4');
    }

    public function test_product_page_shows_store_and_college_from_the_database(): void
    {
        $this->get('/products/1')
            ->assertOk()
            ->assertSee('Buds 2 Pro TWS Bluetooth 5.4')
            ->assertSee('Daniel Nacionales')
            ->assertSee('College of Computer Studies');
    }

    public function test_price_change_shows_on_the_product_page(): void
    {
        Product::find(1)->update(['price' => 135.50]);

        $this->get('/products/1')->assertSee('135.50');
    }

    public function test_sold_count_and_rating_come_from_completed_orders_and_reviews(): void
    {
        $buyer = User::factory()->create();

        foreach (['completed' => 3, 'pending_meetup' => 5] as $status => $qty) {
            $order = Order::create([
                'order_number' => 'T-'.$status, 'buyer_id' => $buyer->user_id, 'store_id' => 1, 'status' => $status,
            ]);
            OrderItem::create(['order_id' => $order->order_id, 'product_id' => 1, 'quantity' => $qty, 'unit_price' => 120]);

            if ($status === 'completed') {
                Review::create([
                    'order_id' => $order->order_id, 'reviewer_id' => $buyer->user_id, 'store_id' => 1, 'product_id' => 1, 'rating' => 4,
                ]);
            }
        }

        // Only the completed order counts as sold (3, not 8).
        $this->get('/products/1')->assertSee('3 Sold')->assertSee('1 Ratings')->assertDontSee('8 Sold');
    }

    public function test_unknown_product_is_404(): void
    {
        $this->get('/products/9999')->assertNotFound();
    }

    public function test_seller_profile_lists_that_store_s_products(): void
    {
        $this->get('/u/4')
            ->assertOk()
            ->assertSee('Bookish Corner')
            ->assertSee('Calculus Early Transcendentals')
            ->assertDontSee('Buds 2 Pro TWS Bluetooth 5.4');
    }
}
