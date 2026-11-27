<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

class SellerContactBuyerTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    public function test_seller_can_contact_buyer_from_own_order_and_view_buyer_profile(): void
    {
        $seller = User::factory()->create(['user_type' => 'student', 'status' => 'active']);
        $buyer = User::factory()->create([
            'first_name' => 'Elijah',
            'last_name' => 'Opriasa',
            'user_type' => 'student',
            'status' => 'active',
        ]);

        $store = Store::create([
            'owner_user_id' => $seller->user_id,
            'store_name' => 'Seller Test Store',
            'status' => 'active',
        ]);

        $product = Product::create([
            'store_id' => $store->store_id,
            'category_id' => 1,
            'name' => 'Test Calculator',
            'price' => 500,
            'stock_count' => 5,
            'status' => 'active',
        ]);

        $order = Order::create([
            'order_number' => 'GC-2026-9999',
            'buyer_id' => $buyer->user_id,
            'store_id' => $store->store_id,
            'status' => 'pending_meetup',
            'payment_mode' => 'cash',
            'placed_at' => now(),
        ]);

        OrderItem::create([
            'order_id' => $order->order_id,
            'product_id' => $product->product_id,
            'quantity' => 1,
            'unit_price' => 500,
        ]);

        // Seller Orders page renders the /u/{buyer_id} profile link and contact-buyer action.
        $this->actingAs($seller)
            ->withSession(['mode' => 'seller'])
            ->get(route('seller.orders'))
            ->assertOk()
            ->assertSee(route('profile.show', $buyer->user_id), false)
            ->assertSee(route('orders.contact-buyer', $order->order_id), false)
            ->assertSee('View Buyer Profile')
            ->assertSee('Contact Buyer');

        // Public profile /u/{buyer_id} loads cleanly even when the buyer has no store.
        $this->actingAs($seller)
            ->get(route('profile.show', $buyer->user_id))
            ->assertOk()
            ->assertSee('Elijah Opriasa');

        // Clicking Contact Buyer creates a conversation and redirects to seller.messages?conversation={id}.
        $response = $this->actingAs($seller)
            ->withSession(['mode' => 'seller'])
            ->post(route('orders.contact-buyer', $order));

        $conversation = Conversation::where('buyer_id', $buyer->user_id)
            ->where('store_id', $store->store_id)
            ->first();

        $this->assertNotNull($conversation);
        $this->assertSame($product->product_id, $conversation->product_id);

        $response->assertRedirect(route('seller.messages', ['conversation' => $conversation->conversation_id]));

        // Opening the redirected inbox passes the conversation and pre-selects it.
        $this->actingAs($seller)
            ->withSession(['mode' => 'seller'])
            ->get(route('seller.messages', ['conversation' => $conversation->conversation_id]))
            ->assertOk()
            ->assertSee('Elijah Opriasa');
    }

    public function test_other_user_cannot_contact_buyer_using_someone_elses_order(): void
    {
        $owner = User::factory()->create(['user_type' => 'student', 'status' => 'active']);
        $stranger = User::factory()->create(['user_type' => 'student', 'status' => 'active']);
        $buyer = User::factory()->create(['user_type' => 'student', 'status' => 'active']);

        $store = Store::create([
            'owner_user_id' => $owner->user_id,
            'store_name' => 'Owner Store',
            'status' => 'active',
        ]);

        $order = Order::create([
            'order_number' => 'GC-2026-8888',
            'buyer_id' => $buyer->user_id,
            'store_id' => $store->store_id,
            'status' => 'to_pay',
            'payment_mode' => 'cash',
            'placed_at' => now(),
        ]);

        $this->actingAs($stranger)
            ->post(route('orders.contact-buyer', $order))
            ->assertForbidden();

        $this->assertDatabaseMissing('conversations', [
            'buyer_id' => $buyer->user_id,
            'store_id' => $store->store_id,
        ]);
    }
}
