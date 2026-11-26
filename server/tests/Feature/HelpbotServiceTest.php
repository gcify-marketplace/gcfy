<?php

namespace Tests\Feature;

use App\Services\Support\AiChatClient;
use App\Services\Support\HelpbotService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

// GC Campus Helpbot: rules + FAQ first, then the AI (faked here), then the keyword fallback.
class HelpbotServiceTest extends TestCase
{
    private const FALLBACK = "I'm not sure about that one yet. Browse the Help Center for campus guides, or contact the support team for help with your account or order.";

    protected function setUp(): void
    {
        parent::setUp();
        // Fixed settings so the tests don't depend on .env. AI off unless a test turns it on.
        config([
            'services.ai.providers' => ['openrouter'],
            'services.ai.openrouter' => ['key' => null, 'url' => 'https://openrouter.ai/api/v1/chat/completions', 'models' => ['model-a:free', 'model-b:free'], 'reasoning_effort' => null],
            'services.ai.gemini' => ['key' => null, 'url' => 'https://generativelanguage.googleapis.com/v1beta/openai/chat/completions', 'models' => ['gemini-busy', 'gemini-ok'], 'reasoning_effort' => 'none'],
        ]);
        Http::preventStrayRequests();
    }

    private function bot(): HelpbotService
    {
        return app(HelpbotService::class);
    }

    private function aiAnswers(string $text): void
    {
        config(['services.ai.openrouter.key' => 'test-key']);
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
        config(['services.ai.openrouter.key' => 'secret-key']);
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
                && $request['model'] === 'model-a:free'
                && $request['models'] === ['model-a:free', 'model-b:free']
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
        config(['services.ai.openrouter.key' => 'test-key']);
        Http::fake(['openrouter.ai/*' => Http::response(['error' => ['message' => 'rate limited']], 429)]);

        $result = $this->bot()->reply('Is GCfy free for students?');

        $this->assertSame(config('support.faqs.1.answer'), $result['reply']);
    }

    public function test_gemini_style_api_gets_one_model_at_a_time_and_skips_busy_ones(): void
    {
        config(['services.ai.providers' => ['gemini'], 'services.ai.gemini.key' => 'gemini-key']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::sequence()
            ->push([['error' => ['code' => 503, 'message' => 'high demand']]], 503)
            ->push(['model' => 'gemini-ok', 'choices' => [['message' => ['content' => 'Pwede! Cash or GCash.']]]]),
        ]);

        $client = app(AiChatClient::class);
        $this->assertSame('Pwede! Cash or GCash.', $client->chat([['role' => 'user', 'content' => 'gcash?']]));
        $this->assertSame('gemini/gemini-ok', $client->lastModel);

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $r) => $r['model'] === 'gemini-busy' && ! isset($r['models']) && $r['reasoning_effort'] === 'none');
        Http::assertSent(fn (Request $r) => $r['model'] === 'gemini-ok');
    }

    public function test_a_wrong_key_does_not_try_every_model(): void
    {
        config(['services.ai.providers' => ['gemini'], 'services.ai.gemini.key' => 'bad']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([['error' => ['message' => 'API key not valid']]], 400)]);

        $client = app(AiChatClient::class);
        $this->assertNull($client->chat([['role' => 'user', 'content' => 'hi']]));
        $this->assertStringContainsString('API key not valid', $client->lastError);
        Http::assertSentCount(1);
    }

    public function test_when_openrouter_refuses_gemini_answers(): void
    {
        config([
            'services.ai.providers' => ['openrouter', 'gemini'],
            'services.ai.openrouter.key' => 'or-key',
            'services.ai.gemini.key' => 'gemini-key',
        ]);
        Http::fake([
            'openrouter.ai/*' => Http::response(['error' => ['message' => 'Request path cannot be relayed', 'code' => 400]], 400),
            'generativelanguage.googleapis.com/*' => Http::response(['choices' => [['message' => ['content' => 'From Gemini']]]]),
        ]);

        $client = app(AiChatClient::class);
        $this->assertSame('From Gemini', $client->chat([['role' => 'user', 'content' => 'hi']]));
        $this->assertSame('gemini/gemini-busy', $client->lastModel);
        $this->assertStringContainsString('openrouter/model-a:free: 400', $client->errors[0]);
        Http::assertSent(fn (Request $r) => str_contains($r->url(), 'openrouter.ai') && ! isset($r['reasoning_effort']));
        Http::assertSent(fn (Request $r) => str_contains($r->url(), 'googleapis') && $r['reasoning_effort'] === 'none');
    }

    public function test_a_provider_without_a_key_is_skipped(): void
    {
        config(['services.ai.providers' => ['openrouter', 'gemini'], 'services.ai.gemini.key' => 'gemini-key']);

        $this->assertSame(['gemini'], app(AiChatClient::class)->providers());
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
