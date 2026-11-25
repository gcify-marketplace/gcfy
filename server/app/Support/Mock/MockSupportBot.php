<?php

// MOCK: remove when the backend provides a real support bot endpoint.
// TODO(backend): serve payload()/replyTo() from a real support bot endpoint; keep the contract in docs/data-contract.md.

namespace App\Support\Mock;

class MockSupportBot
{
    // Conversation copy and keyword matching live here until the backend owns them.
    // FAQ questions/answers come from config('support.faqs') — do not duplicate them.
    private const FAQ_KEYWORDS = [
        'How do I verify my student account?' => [
            'verify', 'verification', 'student account', 'gordon email', 'school email',
            'confirm my account', 'activate my account', 'verification link',
        ],
        'Is GCfy free to use?' => [
            'free', 'fee', 'fees', 'cost', 'price', 'charge', 'bayad', 'magkano',
        ],
        'Who can use the marketplace?' => [
            'who can use', 'who can join', 'who is allowed', 'eligible', 'student',
            'faculty', 'staff', 'exclusive', 'join the marketplace', 'sign up',
        ],
    ];

    // Checked before FAQs so account, money, and safety issues always hand off.
    private const OUT_OF_SCOPE_KEYWORDS = [
        'legal', 'lawyer', 'lawsuit', 'refund', 'chargeback', 'payment', 'payout',
        'scam', 'scammer', 'fraud', 'hacked', 'hack', 'unauthorized', 'stolen',
        'police', 'emergency', 'harassment', 'threat', 'abuse', 'report a user',
        'delete my account', 'suspend my account', 'ban my account',
    ];

    private const OUT_OF_SCOPE_REPLY = "I can't help with account-specific, payment, or safety issues here. Please contact the support team so a person can review it.";

    private const FALLBACK_REPLY = "I'm not sure about that one yet. Browse the Help Center for campus guides, or contact the support team for help with your account or order.";

    /**
     * Everything the widget needs to run the mock conversation in the browser.
     */
    public static function payload(): array
    {
        return [
            'greeting' => 'Hi there! Welcome to GC MarketPlace Support. How can I help with your campus order or seller account today?',
            'quickReplies' => array_column(self::faqs(), 'question'),
            'faqs' => self::faqs(),
            'outOfScopeKeywords' => self::OUT_OF_SCOPE_KEYWORDS,
            'outOfScopeReply' => self::OUT_OF_SCOPE_REPLY,
            'fallbackReply' => self::FALLBACK_REPLY,
            'typingDelayMs' => 700,
            'actions' => self::actions(),
        ];
    }

    /**
     * Match a free-text message to a FAQ answer or a safe handoff.
     *
     * @return array{reply: string, actions: array<int, array{label: string, href: string}>, handoff: bool}
     */
    public static function replyTo(string $message): array
    {
        $normalized = self::normalize($message);

        if ($normalized === '') {
            return self::fallback();
        }

        foreach (self::OUT_OF_SCOPE_KEYWORDS as $keyword) {
            if (str_contains($normalized, $keyword)) {
                return [
                    'reply' => self::OUT_OF_SCOPE_REPLY,
                    'actions' => [self::actions()['contact']],
                    'handoff' => true,
                ];
            }
        }

        $faqs = self::faqs();

        foreach ($faqs as $faq) {
            if (mb_strtolower(trim($faq['question'])) === mb_strtolower(trim($message))) {
                return ['reply' => $faq['answer'], 'actions' => [], 'handoff' => false];
            }
        }

        $best = null;
        $bestScore = 0;

        foreach ($faqs as $faq) {
            $score = 0;

            foreach ($faq['keywords'] as $keyword) {
                if (str_contains($normalized, $keyword)) {
                    $score++;
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $faq;
            }
        }

        if ($best !== null) {
            return ['reply' => $best['answer'], 'actions' => [], 'handoff' => false];
        }

        return self::fallback();
    }

    private static function faqs(): array
    {
        return array_map(function (array $faq): array {
            $faq['keywords'] = self::FAQ_KEYWORDS[$faq['question']] ?? [];

            return $faq;
        }, config('support.faqs', []));
    }

    private static function actions(): array
    {
        return [
            'contact' => ['label' => 'Contact Us', 'href' => route('support.contact', [], false)],
            'helpCenter' => ['label' => 'Browse Help Center', 'href' => route('support.help-center', [], false)],
        ];
    }

    private static function fallback(): array
    {
        return [
            'reply' => self::FALLBACK_REPLY,
            'actions' => array_values(self::actions()),
            'handoff' => true,
        ];
    }

    private static function normalize(string $message): string
    {
        $message = mb_strtolower($message);
        $message = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $message) ?? '';

        return trim(preg_replace('/\s+/', ' ', $message) ?? '');
    }
}
