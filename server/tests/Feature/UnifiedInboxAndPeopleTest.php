<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use App\Models\Review;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

/**
 * Unified inbox (/messages, tabs All / Buying / Selling) and person profiles (/people/{user}).
 * Messaging stays buyer <-> store (no free buyer-to-buyer DMs); people pages never show contact details.
 */
class UnifiedInboxAndPeopleTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private function member(array $attributes = []): User
    {
        return User::factory()->create(['user_type' => 'student', 'status' => 'active'] + $attributes);
    }

    private function storeFor(User $owner, string $name): Store
    {
        return Store::create(['owner_user_id' => $owner->user_id, 'store_name' => $name, 'status' => 'active']);
    }

    private function chat(User $buyer, Store $store, string $body): Conversation
    {
        $conversation = Conversation::create(['buyer_id' => $buyer->user_id, 'store_id' => $store->store_id]);
        Message::create(['conversation_id' => $conversation->conversation_id, 'sender_id' => $buyer->user_id, 'body' => $body, 'sent_at' => now()]);

        return $conversation;
    }

    private function order(User $buyer, Store $store, string $status = 'completed'): Order
    {
        return Order::create([
            'order_number' => 'GC-T-'.uniqid(),
            'buyer_id' => $buyer->user_id,
            'store_id' => $store->store_id,
            'status' => $status,
            'payment_mode' => 'cash',
            'placed_at' => now(),
        ]);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $person = $this->member();

        $this->get('/messages')->assertRedirect('/login');
        $this->get('/people/'.$person->user_id)->assertRedirect('/login');
    }

    public function test_a_student_who_buys_and_sells_sees_both_sides_in_one_inbox(): void
    {
        $student = $this->member(['first_name' => 'Mia', 'last_name' => 'Cruz']);
        $myStore = $this->storeFor($student, 'Mia Notes');

        $otherSeller = $this->member();
        $otherStore = $this->storeFor($otherSeller, 'Kuya Calculators');
        $customer = $this->member(['first_name' => 'Leo', 'last_name' => 'Tan']);

        $buying = $this->chat($student, $otherStore, 'Is the calculator still available?');
        $selling = $this->chat($customer, $myStore, 'Can I buy your notes?');
        // Someone else's chat must never appear.
        $this->chat($customer, $otherStore, 'Private question');

        $response = $this->actingAs($student)->get('/messages')->assertOk()
            ->assertSee('Buying')->assertSee('Selling');

        $rows = collect($response->viewData('conversations'))->keyBy('id');
        $this->assertCount(2, $rows);
        $this->assertSame('buying', $rows[$buying->conversation_id]['side']);
        $this->assertSame('Kuya Calculators', $rows[$buying->conversation_id]['name']);
        $this->assertSame('selling', $rows[$selling->conversation_id]['side']);
        $this->assertSame('Leo Tan', $rows[$selling->conversation_id]['name']);
        $this->assertSame(route('people.show', $customer->user_id), $rows[$selling->conversation_id]['profileUrl']);
        $this->assertSame(1, $response->viewData('buyingCount'));
        $this->assertSame(1, $response->viewData('sellingCount'));
    }

    public function test_a_buyer_without_a_store_sees_only_buying_and_no_tabs(): void
    {
        $buyer = $this->member();
        $store = $this->storeFor($this->member(), 'Campus Prints');
        $this->chat($buyer, $store, 'Hello!');

        $response = $this->actingAs($buyer)->get('/messages')->assertOk()->assertDontSee('aria-label="Show conversations"', false);

        $this->assertSame(['buying'], collect($response->viewData('conversations'))->pluck('side')->unique()->values()->all());
        $this->assertFalse($response->viewData('hasStore'));
    }

    public function test_hub_inboxes_link_to_the_unified_inbox(): void
    {
        $seller = $this->member();
        $this->storeFor($seller, 'Hub Store');

        $this->actingAs($seller)->withSession(['mode' => 'seller'])->get('/seller/messages')
            ->assertOk()->assertSee(route('messages.index'), false);
    }

    public function test_person_page_shows_trust_signals_but_never_contact_details(): void
    {
        $person = $this->member([
            'first_name' => 'Ana', 'last_name' => 'Reyes',
            'email' => 'ana.private@gordoncollege.edu.ph', 'phone' => '09171234567',
        ]);
        $personStore = $this->storeFor($person, 'Ana Bakes');
        $store = $this->storeFor($this->member(), 'Notebook Hub');
        $order = $this->order($person, $store);
        Review::create(['order_id' => $order->order_id, 'reviewer_id' => $person->user_id, 'store_id' => $store->store_id, 'rating' => 4, 'comment' => 'Fast meet-up, thanks!']);

        $this->actingAs($this->member())->get('/people/'.$person->user_id)->assertOk()
            ->assertSee('Ana Reyes')
            ->assertSee('Member since')
            ->assertSee('Fast meet-up, thanks!')
            ->assertSee('Notebook Hub')
            ->assertSee('Visit Ana Bakes')
            ->assertSee(route('profile.show', $personStore->store_id), false)
            ->assertViewHas('person', fn ($p) => $p['completed_orders'] === 1 && $p['reviews_count'] === 1)
            ->assertDontSee('ana.private@gordoncollege.edu.ph')
            ->assertDontSee('09171234567');
    }

    public function test_only_a_store_with_a_shared_order_or_chat_gets_a_message_button(): void
    {
        $buyer = $this->member();
        $sellerWithOrder = $this->member();
        $storeWithOrder = $this->storeFor($sellerWithOrder, 'Has Order');
        $order = $this->order($buyer, $storeWithOrder, 'pending_meetup');

        $sellerWithChat = $this->member();
        $storeWithChat = $this->storeFor($sellerWithChat, 'Has Chat');
        $conversation = $this->chat($buyer, $storeWithChat, 'Hi');

        $strangerSeller = $this->member();
        $this->storeFor($strangerSeller, 'Stranger Store');
        $plainBuyer = $this->member();

        $this->actingAs($sellerWithOrder)->get('/people/'.$buyer->user_id)
            ->assertViewHas('message', ['action' => route('orders.contact-buyer', $order->order_id)])
            ->assertSee(route('orders.contact-buyer', $order->order_id), false);

        $this->actingAs($sellerWithChat)->get('/people/'.$buyer->user_id)
            ->assertViewHas('message', ['url' => route('messages.index', ['conversation' => $conversation->conversation_id])]);

        // No shared order or chat -> no button (no cold messaging of buyers, and no buyer-to-buyer DMs).
        $this->actingAs($strangerSeller)->get('/people/'.$buyer->user_id)->assertViewHas('message', null);
        $this->actingAs($plainBuyer)->get('/people/'.$buyer->user_id)->assertViewHas('message', null);
    }

    public function test_store_and_person_ids_never_open_the_wrong_page(): void
    {
        // Make a user whose user_id is also an existing store_id: /people always shows the person.
        $store = $this->storeFor($this->member(), 'Collision Store');
        $person = User::find($store->store_id) ?? $this->member(['first_name' => 'Same', 'last_name' => 'Number']);
        if ($person->user_id !== $store->store_id) {
            $person->forceFill(['user_id' => $store->store_id])->save();
        }
        $this->assertSame($store->store_id, $person->user_id);

        $this->actingAs($this->member())->get('/people/'.$person->user_id)->assertOk()
            ->assertViewIs('profile.person')
            ->assertViewHas('person', fn ($p) => $p['id'] === $person->user_id);

        // /u/{store_id} is still the store page.
        $this->get('/u/'.$store->store_id)->assertOk()->assertViewIs('profile.show');

        // An old /u/{user_id} link with no store behind that number is sent to the person page.
        $loner = $this->member();
        $this->assertNull(Store::find($loner->user_id));
        $this->get('/u/'.$loner->user_id)->assertRedirect(route('people.show', $loner->user_id));
        $this->get('/u/999999')->assertNotFound();
    }

    public function test_closed_accounts_have_no_person_page(): void
    {
        $closed = $this->member();
        $closed->forceFill(['status' => 'closed'])->save(); // status is not mass-assignable

        $this->actingAs($this->member())->get('/people/'.$closed->user_id)->assertNotFound();
    }
}
