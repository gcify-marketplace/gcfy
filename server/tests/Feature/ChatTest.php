<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Buyer <-> store chat: conversations, messages, read state and blocking (ChatService).
class ChatTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private function startChat(User $buyer, int $storeId = 2, ?int $productId = 2): array
    {
        return $this->actingAs($buyer)->postJson('/messages/start', ['store_id' => $storeId, 'product_id' => $productId])
            ->assertOk()->json('conversation');
    }

    public function test_buyer_starts_one_conversation_per_store_and_sends_a_message(): void
    {
        $buyer = User::factory()->create(['first_name' => 'Kyle', 'last_name' => 'Apan']);
        $row = $this->startChat($buyer);
        $again = $this->startChat($buyer, 2, null);

        $this->assertSame($row['id'], $again['id']);
        $this->assertSame(1, Conversation::count());

        $this->actingAs($buyer)->postJson("/messages/{$row['id']}", ['body' => 'Is the calculator still available?'])
            ->assertCreated()->assertJsonPath('message.from', 'me');

        $owner = $this->storeOwner(2);
        $this->assertDatabaseHas('notifications', ['user_id' => $owner->user_id, 'type' => 'message', 'title' => 'New message from Kyle Apan']);

        // The store sees it in the Seller Hub inbox, unread, from the buyer.
        $inbox = $this->actingAs($owner)->withSession(['mode' => 'seller'])->get('/seller/messages')->assertOk()
            ->assertSee('Kyle Apan')->assertDontSee('Maria Santos')->viewData('conversations');
        $this->assertTrue($inbox[0]['unread']);
        $this->assertSame('them', $inbox[0]['messages'][0]['from']);
    }

    public function test_reply_poll_and_read_state(): void
    {
        $buyer = User::factory()->create();
        $owner = $this->storeOwner(2);
        $id = $this->startChat($buyer)['id'];
        $first = $this->actingAs($buyer)->postJson("/messages/{$id}", ['body' => 'Hello'])->json('message.id');

        $this->actingAs($owner)->postJson("/messages/{$id}/read")->assertOk();
        $this->assertNotNull(Message::find($first)->read_at);

        $this->actingAs($owner)->postJson("/messages/{$id}", ['body' => 'Yes po, available pa.'])->assertCreated();

        // The buyer's open thread asks for messages after the last one it has.
        $new = $this->actingAs($buyer)->getJson("/messages/{$id}?after={$first}")->assertOk()->json('messages');
        $this->assertCount(1, $new);
        $this->assertSame('Yes po, available pa.', $new[0]['body']);
        $this->assertSame('them', $new[0]['from']);

        $this->actingAs($owner)->postJson("/messages/{$id}/unread")->assertOk();
        $this->assertNull(Message::find($first)->read_at);
    }

    public function test_outsiders_cannot_read_or_post(): void
    {
        $id = $this->startChat(User::factory()->create())['id'];
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->getJson("/messages/{$id}")->assertNotFound();
        $this->actingAs($stranger)->postJson("/messages/{$id}", ['body' => 'hi'])->assertNotFound();
        $this->actingAs($stranger)->postJson("/messages/{$id}/block")->assertNotFound();

        $this->app['auth']->forgetGuards();
        $this->postJson("/messages/{$id}", ['body' => 'hi'])->assertUnauthorized();
    }

    public function test_owner_cannot_message_own_store(): void
    {
        $this->actingAs($this->storeOwner(2))->postJson('/messages/start', ['store_id' => 2])->assertUnprocessable();
    }

    public function test_block_stops_messages_both_ways_and_hides_the_conversation(): void
    {
        $buyer = User::factory()->create(['first_name' => 'Rude', 'last_name' => 'Buyer']);
        $owner = $this->storeOwner(2);
        $id = $this->startChat($buyer)['id'];
        $this->actingAs($buyer)->postJson("/messages/{$id}", ['body' => 'hello'])->assertCreated();

        $this->actingAs($owner)->postJson("/messages/{$id}/block")->assertOk();
        $this->assertDatabaseHas('user_blocks', ['blocker_id' => $owner->user_id, 'blocked_id' => $buyer->user_id]);

        $this->actingAs($buyer)->postJson("/messages/{$id}", ['body' => 'hello?'])->assertUnprocessable();
        $this->actingAs($owner)->postJson("/messages/{$id}", ['body' => 'bye'])->assertUnprocessable();
        $this->assertSame([], $this->actingAs($owner)->withSession(['mode' => 'seller'])->get('/seller/messages')->viewData('conversations'));
    }

    public function test_buyer_dock_lists_the_buyers_conversations(): void
    {
        $buyer = User::factory()->create();
        $id = $this->startChat($buyer)['id'];
        $this->actingAs($buyer)->postJson("/messages/{$id}", ['body' => 'Dock message test'])->assertCreated();

        $this->actingAs($buyer)->get('/')->assertOk()
            ->assertSee('Dock message test')
            ->assertDontSee('Samantha Manalac');
    }
}
