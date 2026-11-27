<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\VendorProfile;
use App\Services\ChatService;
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

        // Seller Orders page renders the /people/{buyer_id} profile link and contact-buyer action.
        $this->actingAs($seller)
            ->withSession(['mode' => 'seller'])
            ->get(route('seller.orders'))
            ->assertOk()
            ->assertSee(route('people.show', $buyer->user_id), false)
            ->assertSee(route('orders.contact-buyer', $order->order_id), false)
            ->assertSee('View Buyer Profile')
            ->assertSee('Contact Buyer');

        // Person profile /people/{buyer_id} loads cleanly even when the buyer has no store.
        $this->actingAs($seller)
            ->get(route('people.show', $buyer->user_id))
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

    public function test_chat_messages_generate_conversation_aware_notification_links_for_buyers_sellers_and_vendors(): void
    {
        $buyer = User::factory()->create(['user_type' => 'student', 'status' => 'active']);
        $seller = User::factory()->create(['user_type' => 'student', 'status' => 'active']);
        $vendor = User::factory()->create(['user_type' => 'vendor', 'status' => 'active']);

        $sellerStore = Store::create([
            'owner_user_id' => $seller->user_id,
            'store_name' => 'Student Tech Shop',
            'status' => 'active',
        ]);

        $vendorStore = Store::create([
            'owner_user_id' => $vendor->user_id,
            'store_name' => 'Partner Print Shop',
            'status' => 'active',
        ]);
        VendorProfile::create([
            'store_id' => $vendorStore->store_id,
            'company_name' => 'Partner Print Shop',
            'business_address' => 'Gordon College Campus',
        ]);

        $sellerConvo = ChatService::start($buyer, $sellerStore);
        $vendorConvo = ChatService::start($buyer, $vendorStore);

        // Buyer -> Seller: seller notification links directly to /seller/messages?conversation={id}.
        ChatService::send($buyer, $sellerConvo, 'Is this still available?');
        $sellerNote = Notification::where('user_id', $seller->user_id)->latest('notification_id')->first();
        $this->assertNotNull($sellerNote);
        $this->assertSame(route('seller.messages', ['conversation' => $sellerConvo->conversation_id]), $sellerNote->link_url);

        // Seller -> Buyer: buyer notification includes ?open_chat={id}.
        ChatService::send($seller, $sellerConvo, 'Yes, still available!');
        $buyerSellerNote = Notification::where('user_id', $buyer->user_id)->latest('notification_id')->first();
        $this->assertNotNull($buyerSellerNote);
        $this->assertSame(route('profile.show', ['id' => $sellerStore->store_id, 'open_chat' => $sellerConvo->conversation_id]), $buyerSellerNote->link_url);

        // Buyer -> Vendor: vendor notification links directly to /vendor/messages?conversation={id}.
        ChatService::send($buyer, $vendorConvo, 'Can I pick up at 2pm?');
        $vendorNote = Notification::where('user_id', $vendor->user_id)->latest('notification_id')->first();
        $this->assertNotNull($vendorNote);
        $this->assertSame(route('vendor.messages', ['conversation' => $vendorConvo->conversation_id]), $vendorNote->link_url);

        // Vendor -> Buyer: buyer notification links to /vendor/{store_id}?open_chat={id}.
        ChatService::send($vendor, $vendorConvo, 'Sure, see you at 2pm!');
        $buyerVendorNote = Notification::where('user_id', $buyer->user_id)->latest('notification_id')->first();
        $this->assertNotNull($buyerVendorNote);
        $this->assertSame(route('vendor.show', ['id' => $vendorStore->store_id, 'open_chat' => $vendorConvo->conversation_id]), $buyerVendorNote->link_url);

        // Both /seller/messages?conversation={id} and /vendor/messages?conversation={id} render with initialConversationId.
        $this->actingAs($seller)
            ->withSession(['mode' => 'seller'])
            ->get(route('seller.messages', ['conversation' => $sellerConvo->conversation_id]))
            ->assertOk()
            ->assertSee('initialConversationId: '.$sellerConvo->conversation_id, false);

        $this->actingAs($vendor)
            ->get(route('vendor.messages', ['conversation' => $vendorConvo->conversation_id]))
            ->assertOk()
            ->assertSee('initialConversationId: '.$vendorConvo->conversation_id, false);
    }
}
