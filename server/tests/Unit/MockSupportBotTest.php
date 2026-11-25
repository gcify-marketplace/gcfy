<?php

namespace Tests\Unit;

use App\Support\Mock\MockSupportBot;
use Tests\TestCase;

class MockSupportBotTest extends TestCase
{
    public function test_faq_question_returns_the_config_answer(): void
    {
        $result = MockSupportBot::replyTo('How do I verify my student account?');

        $this->assertSame(config('support.faqs.0.answer'), $result['reply']);
        $this->assertFalse($result['handoff']);
        $this->assertSame([], $result['actions']);
    }

    public function test_keyword_message_returns_a_faq_answer(): void
    {
        $result = MockSupportBot::replyTo('Is GCfy free for students?');

        $this->assertSame(config('support.faqs.1.answer'), $result['reply']);
        $this->assertFalse($result['handoff']);
    }

    public function test_out_of_scope_message_hands_off_to_contact(): void
    {
        $result = MockSupportBot::replyTo('I want a REFUND for my order!');

        $this->assertTrue($result['handoff']);
        $this->assertSame(MockSupportBot::payload()['outOfScopeReply'], $result['reply']);
        $this->assertSame('/support/contact', $result['actions'][0]['href']);
        $this->assertSame('Contact Us', $result['actions'][0]['label']);
    }

    public function test_unknown_message_returns_fallback_with_help_actions(): void
    {
        $result = MockSupportBot::replyTo('Where is the cafeteria?');

        $this->assertTrue($result['handoff']);
        $this->assertSame(MockSupportBot::payload()['fallbackReply'], $result['reply']);
        $this->assertCount(2, $result['actions']);
        $this->assertSame('/support/contact', $result['actions'][0]['href']);
        $this->assertSame('/support/help-center', $result['actions'][1]['href']);
    }

    public function test_empty_message_returns_fallback(): void
    {
        $result = MockSupportBot::replyTo('   ');

        $this->assertTrue($result['handoff']);
        $this->assertSame(MockSupportBot::payload()['fallbackReply'], $result['reply']);
    }

    public function test_quick_replies_are_the_config_faq_questions(): void
    {
        $this->assertSame(
            array_column(config('support.faqs'), 'question'),
            MockSupportBot::payload()['quickReplies']
        );
    }

    public function test_every_config_faq_has_keywords(): void
    {
        foreach (MockSupportBot::payload()['faqs'] as $faq) {
            $this->assertNotEmpty($faq['keywords'], "Missing keywords for: {$faq['question']}");
        }
    }

    public function test_article_or_topic_query_returns_related_article_links(): void
    {
        $result = MockSupportBot::replyTo('Where can I meet a seller on campus?');

        $this->assertSame(MockSupportBot::payload()['relatedReply'], $result['reply']);
        $this->assertFalse($result['handoff']);
        $this->assertNotEmpty($result['actions']);
        $this->assertLessThanOrEqual(2, count($result['actions']));
        $this->assertContains(
            '/support/help-center#safe-campus-meetups',
            array_column($result['actions'], 'href')
        );
    }

    public function test_placeholder_topics_are_answerable(): void
    {
        $payload = MockSupportBot::payload();

        foreach (['accounts', 'orders', 'meetups'] as $topic) {
            $result = MockSupportBot::replyTo($topic);

            $this->assertNotSame($payload['fallbackReply'], $result['reply'], $topic);
            $this->assertNotSame($payload['outOfScopeReply'], $result['reply'], $topic);
            $this->assertNotEmpty($result['reply'], $topic);
        }
    }

    public function test_related_reply_is_used_only_without_a_direct_faq_answer(): void
    {
        $faq = MockSupportBot::replyTo('Is GCfy free to use?');
        $this->assertSame(config('support.faqs.1.answer'), $faq['reply']);
        $this->assertSame([], $faq['actions']);

        $related = MockSupportBot::replyTo('vendor shop guidelines');
        $this->assertSame(MockSupportBot::payload()['relatedReply'], $related['reply']);
        $this->assertNotEmpty($related['actions']);
    }
}
