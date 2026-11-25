<?php

namespace Tests\Feature;

use App\Services\Support\HelpbotService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

// GC Campus Helpbot: rules + FAQ first, then the AI (OpenRouter, faked here), then the keyword fallback.
class HelpbotServiceTest extends TestCase
{
    private const FALLBACK = "I'm not sure about that one yet. Browse the Help Center for campus guides, or contact the support team for help with your account or order.";

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.openrouter.key' => null]); // AI off unless a test turns it on
        Http::preventStrayRequests();
    }

    private function bot(): HelpbotService
    {
        return app(HelpbotService::class);
    }

    private function aiAnswers(string $text): void
    {
        config(['services.openrouter.key' => 'test-key']);
        Http::fake(['openrouter.ai/*' => Http::response(['choices' => [['message' => ['content' => $text]]]])]);
    }

    // ---- without the AI (no key): same behaviour as the old mock ----

    public function test_faq_question_returns_the_config_answer(): void
    {
        $result = $this->bot()->reply('How do I verify my student account?');

        $this->assertSame(config('support.faqs.0.answer'), $result['reply']);
        $this->assertFalse($result['handoff']);
        $this->assertSame([], $result['actions']);
    }

    public function test_keyword_message_returns_a_faq_answer(): void
    {
        $result = $this->bot()->reply('Is GCfy free for students?');

        $this->assertSame(config('support.faqs.1.answer'), $result['reply']);
        $this->assertFalse($result['handoff']);
    }

    public function test_out_of_scope_message_hands_off_to_contact(): void
    {
        $result = $this->bot()->reply('I want a REFUND for my order!');

        $this->assertTrue($result['handoff']);
        $this->assertSame('/support/contact', $result['actions'][0]['href']);
        $this->assertSame('Contact Us', $result['actions'][0]['label']);
    }

    public function test_unknown_message_returns_fallback_with_help_actions(): void
    {
        $result = $this->bot()->reply('Where is the cafeteria?');

        $this->assertTrue($result['handoff']);
        $this->assertSame(self::FALLBACK, $result['reply']);
        $this->assertSame(['/support/contact', '/support/help-center'], array_column($result['actions'], 'href'));
    }

    public function test_empty_message_returns_fallback(): void
    {
        $this->assertSame(self::FALLBACK, $this->bot()->reply('   ')['reply']);
    }

    public function test_article_query_returns_related_article_links(): void
    {
        $result = $this->bot()->reply('Where can I meet a seller on campus?');

        $this->assertFalse($result['handoff']);
        $this->assertLessThanOrEqual(2, count($result['actions']));
        $this->assertContains('/support/help-center#safe-campus-meetups', array_column($result['actions'], 'href'));
    }

    public function test_placeholder_topics_are_answerable(): void
    {
        foreach (['accounts', 'orders', 'meetups'] as $topic) {
            $this->assertNotSame(self::FALLBACK, $this->bot()->reply($topic)['reply'], $topic);
        }
    }

    public function test_payload_has_the_faq_chips_and_a_relative_endpoint_but_no_key(): void
    {
        config(['services.openrouter.key' => 'secret-key']);
        $payload = $this->bot()->payload();

        $this->assertSame(array_column(config('support.faqs'), 'question'), $payload['quickReplies']);
        $this->assertSame('/support/helpbot', $payload['endpoint']);
        $this->assertStringNotContainsString('secret-key', json_encode($payload));
    }

    // ---- with the AI ----

    public function test_free_text_goes_to_the_ai_with_the_marketplace_facts(): void
    {
        $this->aiAnswers('You can pay with **cash** at the meet-up or with GCash.');

        $result = $this->bot()->reply('pwede ba mag gcash?', [
            ['role' => 'user', 'content' => 'hello'],
            ['role' => 'assistant', 'content' => 'Hi!'],
        ]);

        $this->assertSame('ai', $result['source']);
        $this->assertSame('You can pay with cash at the meet-up or with GCash.', $result['reply'], 'markdown is stripped');
        $this->assertFalse($result['handoff']);

        Http::assertSent(function (Request $request) {
            $messages = $request['messages'];

            return $request->hasHeader('Authorization', 'Bearer test-key')
                && $request['model'] === config('services.openrouter.models')[0]
                && $request['models'] === config('services.openrouter.models')
                && $messages[0]['role'] === 'system'
                && str_contains($messages[0]['content'], 'Gordon College')
                && str_contains($messages[0]['content'], 'GCash')
                && $messages[1]['content'] === 'hello'
                && end($messages)['content'] === 'pwede ba mag gcash?';
        });
    }

    public function test_ai_handoff_token_becomes_a_contact_action(): void
    {
        $this->aiAnswers('Please message the support team about your account. [HANDOFF]');

        $result = $this->bot()->reply('my account looks wrong');

        $this->assertTrue($result['handoff']);
        $this->assertSame('Please message the support team about your account.', $result['reply']);
        $this->assertSame('/support/contact', $result['actions'][0]['href']);
    }

    public function test_faq_and_safety_answers_never_call_the_ai(): void
    {
        $this->aiAnswers('should not be used');

        $this->bot()->reply('How do I verify my student account?');
        $this->bot()->reply('I think this seller is a scammer');

        Http::assertNothingSent();
    }

    public function test_ai_failure_falls_back_to_the_keyword_answers(): void
    {
        config(['services.openrouter.key' => 'test-key']);
        Http::fake(['openrouter.ai/*' => Http::response(['error' => ['message' => 'rate limited']], 429)]);

        $result = $this->bot()->reply('Is GCfy free for students?');

        $this->assertSame(config('support.faqs.1.answer'), $result['reply']);
    }

    // ---- the endpoint ----

    public function test_endpoint_answers_and_keeps_the_conversation_in_the_session(): void
    {
        $this->aiAnswers('Sure! Add it to your cart and check out.');

        $this->postJson('/support/helpbot', ['message' => 'How do I buy?', 'conversation_id' => 'c1'])
            ->assertOk()
            ->assertJson(['reply' => 'Sure! Add it to your cart and check out.', 'handoff' => false])
            ->assertJsonStructure(['reply', 'actions', 'handoff']);

        $this->assertSame('c1', session('helpbot.id'));
        $this->assertCount(2, session('helpbot.turns'));

        // Same conversation: the earlier turn is sent as context.
        $this->postJson('/support/helpbot', ['message' => 'And then?', 'conversation_id' => 'c1'])->assertOk();
        Http::assertSent(fn (Request $r) => count($r['messages']) === 4);

        // "Start over" = new id = no history.
        $this->postJson('/support/helpbot', ['message' => 'Hello', 'conversation_id' => 'c2'])->assertOk();
        Http::assertSent(fn (Request $r) => count($r['messages']) === 2 && $r['messages'][1]['content'] === 'Hello');
    }

    public function test_endpoint_validates_the_message(): void
    {
        $this->postJson('/support/helpbot', ['message' => ''])->assertUnprocessable();
        $this->postJson('/support/helpbot', ['message' => str_repeat('a', HelpbotService::MAX_LENGTH + 1)])->assertUnprocessable();
    }

    public function test_endpoint_is_rate_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/support/helpbot', ['message' => 'free?'])->assertOk();
        }

        $this->postJson('/support/helpbot', ['message' => 'free?'])->assertStatus(429);
    }
}
