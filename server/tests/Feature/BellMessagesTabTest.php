<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Store;
use App\Models\User;
use App\Models\UserBlock;
use App\Services\ChatService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Header bell with two tabs like Shopee: Notifications | Messages (ChatService::recent feeds the Messages tab).
class BellMessagesTabTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private function say(Conversation $c, User $from, string $body, bool $read = false): void
    {
        Message::create(['conversation_id' => $c->conversation_id, 'sender_id' => $from->user_id, 'body' => $body, 'sent_at' => now(), 'read_at' => $read ? now() : null]);
    }

    public function test_messages_tab_lists_buying_and_selling_chats_with_unread_count(): void
    {
        $me = User::factory()->create();
        $myStore = Store::create(['owner_user_id' => $me->user_id, 'store_name' => 'My Notes', 'status' => 'active']);
        $otherOwner = User::factory()->create();
        $otherStore = Store::create(['owner_user_id' => $otherOwner->user_id, 'store_name' => 'Calc Corner', 'status' => 'active']);
        $customer = User::factory()->create(['first_name' => 'Leo', 'last_name' => 'Tan']);

        $buying = Conversation::create(['buyer_id' => $me->user_id, 'store_id' => $otherStore->store_id]);
        $this->say($buying, $me, 'Still available?');
        $this->say($buying, $otherOwner, 'Yes po!');            // unread for me

        $selling = Conversation::create(['buyer_id' => $customer->user_id, 'store_id' => $myStore->store_id]);
        $this->say($selling, $customer, 'Can I buy?', true);     // already read
        $this->say($selling, $me, "Sure, see you at the library\nat 3 PM");

        Conversation::create(['buyer_id' => $customer->user_id, 'store_id' => $otherStore->store_id]); // not mine
        Conversation::create(['buyer_id' => User::factory()->create()->user_id, 'store_id' => $myStore->store_id]); // empty: hidden

        $recent = ChatService::recent($me);
        $rows = collect($recent['rows'])->keyBy('id');

        $this->assertSame(1, $recent['unread']);
        $this->assertCount(2, $rows);
        $this->assertSame('buying', $rows[$buying->conversation_id]['side']);
        $this->assertSame('Calc Corner', $rows[$buying->conversation_id]['name']);
        $this->assertSame('Yes po!', $rows[$buying->conversation_id]['preview']);
        $this->assertTrue($rows[$buying->conversation_id]['unread']);
        $this->assertSame('selling', $rows[$selling->conversation_id]['side']);
        $this->assertSame('Leo Tan', $rows[$selling->conversation_id]['name']);
        $this->assertStringStartsWith('You: Sure', $rows[$selling->conversation_id]['preview']);
        $this->assertFalse($rows[$selling->conversation_id]['unread']);
        $this->assertSame(route('messages.index', ['conversation' => $selling->conversation_id]), $rows[$selling->conversation_id]['href']);
    }

    public function test_blocked_people_are_left_out(): void
    {
        $me = User::factory()->create();
        $owner = User::factory()->create();
        $store = Store::create(['owner_user_id' => $owner->user_id, 'store_name' => 'Blocked Shop', 'status' => 'active']);
        $c = Conversation::create(['buyer_id' => $me->user_id, 'store_id' => $store->store_id]);
        $this->say($c, $owner, 'Hi');
        UserBlock::create(['blocker_id' => $me->user_id, 'blocked_id' => $owner->user_id]);

        $this->assertSame(['rows' => [], 'unread' => 0], ChatService::recent($me));
    }

    public function test_the_bell_has_both_tabs_and_the_profile_messages_tab_is_gone(): void
    {
        $me = User::factory()->create();

        $this->actingAs($me)->get('/products')->assertOk()
            ->assertSee('aria-label="Notifications and messages"', false)
            ->assertSee('See all messages')
            ->assertSee(route('messages.index'), false);

        // Profile no longer has its own Messages tab; old links go to the inbox.
        $this->actingAs($me)->get('/profile?tab=messages')->assertRedirect(route('messages.index'));
        $this->actingAs($me)->get('/profile')->assertOk()->assertDontSee('Store Conversations');
    }
}
