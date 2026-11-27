<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use App\Services\ChatService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Messaging polish: emoji round-trip (utf8mb4), text cleaning, length limit, local (Philippine) times and day labels.
class ChatPolishTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private function conversationId(User $buyer): int
    {
        return $this->actingAs($buyer)->postJson('/messages/start', ['store_id' => 2, 'product_id' => 2])
            ->assertOk()->json('conversation.id');
    }

    public function test_emoji_of_every_kind_are_saved_and_returned_unchanged(): void
    {
        $buyer = User::factory()->create();
        $id = $this->conversationId($buyer);

        // Plain, skin tone, ZWJ family, flag, keycap, heart with variation selector, plus Filipino text with ñ.
        $body = "Salamat po! 😀👍🏽👨‍👩‍👧🇵🇭1️⃣❤️ Señor, available pa?";
        $saved = $this->actingAs($buyer)->postJson("/messages/{$id}", ['body' => $body])
            ->assertCreated()->json('message');

        $this->assertSame($body, $saved['body']);
        $this->assertSame($body, Message::find($saved['id'])->body);

        $polled = $this->actingAs($buyer)->getJson("/messages/{$id}?after=0")->json('messages');
        $this->assertSame($body, end($polled)['body']);
    }

    public function test_an_emoji_only_message_and_the_like_button_work(): void
    {
        $buyer = User::factory()->create();
        $id = $this->conversationId($buyer);

        $this->actingAs($buyer)->postJson("/messages/{$id}", ['body' => '👍'])->assertCreated()->assertJsonPath('message.body', '👍');
    }

    public function test_line_breaks_are_kept_and_messy_text_is_cleaned(): void
    {
        $buyer = User::factory()->create();
        $id = $this->conversationId($buyer);

        $saved = $this->actingAs($buyer)->postJson("/messages/{$id}", ['body' => "Hi po\r\n\r\n\r\n\r\nPwede meet sa library?\u{0007}\n2 pcs"])
            ->assertCreated()->json('message.body');

        $this->assertSame("Hi po\n\nPwede meet sa library?\n2 pcs", $saved);
        $this->assertSame("a\n\nb", ChatService::clean("  a\r\n\n\n\nb  "));
    }

    public function test_empty_whitespace_or_invisible_only_messages_are_refused(): void
    {
        $buyer = User::factory()->create();
        $id = $this->conversationId($buyer);

        $this->actingAs($buyer)->postJson("/messages/{$id}", ['body' => '   '])->assertUnprocessable();
        $this->actingAs($buyer)->postJson("/messages/{$id}", ['body' => "\u{0001}\u{0002}"])->assertUnprocessable()
            ->assertJsonValidationErrors('body');
        $this->assertSame(0, Message::count());
    }

    public function test_the_1000_character_limit_counts_characters_not_bytes(): void
    {
        $buyer = User::factory()->create();
        $id = $this->conversationId($buyer);

        // 1000 emoji are 4000 bytes but 1000 characters: allowed (VARCHAR(1000) in utf8mb4).
        $this->actingAs($buyer)->postJson("/messages/{$id}", ['body' => str_repeat('😀', 1000)])->assertCreated();
        $this->actingAs($buyer)->postJson("/messages/{$id}", ['body' => str_repeat('a', 1001)])->assertUnprocessable();
    }

    public function test_times_and_day_labels_are_in_philippine_time(): void
    {
        $buyer = User::factory()->create();
        $id = $this->conversationId($buyer);

        // 2026-11-27 16:30 UTC is 2026-11-28 00:30 in Manila: the bubble says 12:30 AM and the divider says Today.
        Carbon::setTestNow(Carbon::parse('2026-11-28 02:00:00', 'Asia/Manila'));
        $message = Message::create(['conversation_id' => $id, 'sender_id' => $buyer->user_id, 'body' => 'Late night question', 'sent_at' => Carbon::parse('2026-11-27 16:30:00', 'UTC')]);

        $row = ChatService::message($message->fresh(), $buyer);
        $this->assertSame('12:30 AM', $row['time']);
        $this->assertSame('Today', $row['day']);

        $older = Message::create(['conversation_id' => $id, 'sender_id' => $buyer->user_id, 'body' => 'Old one', 'sent_at' => Carbon::parse('2026-10-05 03:00:00', 'UTC')]);
        $this->assertSame('Oct 5', ChatService::message($older->fresh(), $buyer)['day']);

        Carbon::setTestNow();
    }

    public function test_chat_pages_have_the_emoji_picker_and_no_dead_attach_buttons(): void
    {
        $buyer = User::factory()->create();
        $this->conversationId($buyer);

        $this->actingAs($buyer)->get('/messages')->assertOk()
            ->assertSee('Emoji picker', false)
            ->assertSee('Enter to send', false)
            ->assertDontSee('Attach a file', false)
            ->assertDontSee('not available yet', false);
    }
}
