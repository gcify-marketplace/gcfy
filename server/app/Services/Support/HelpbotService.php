<?php

namespace App\Services\Support;

/**
 * GC Campus Helpbot (was app/Support/Mock/MockSupportBot.php).
 *
 * Order of answering, cheapest and safest first:
 *   1. Safety / account / money words -> fixed hand-off to Contact Us (no AI).
 *   2. A FAQ question clicked or typed exactly -> the FAQ answer (no AI).
 *   3. Anything else -> the AI model (AiChatClient: Google Gemini now), with the GC Marketplace facts below.
 *   4. AI off or failing -> the old keyword matcher (FAQ / Help Center links / hand-off).
 *
 * FAQ questions and answers come from config('support.faqs'); articles from config('support.articles').
 */
class HelpbotService
{
    public const MAX_LENGTH = 300;

    /** Earlier turns kept per conversation (user + bot messages). */
    private const HISTORY_LIMIT = 6;

    private const HANDOFF_TOKEN = '[HANDOFF]';

    private const FAQ_KEYWORDS = [
        'How do I verify my student account?' => [
            'verify', 'verification', 'student account', 'gordon email', 'school email',
            'confirm my account', 'activate my account', 'verification link',
        ],
        'Is GCfy free to use?' => [
            'free', 'fee', 'fees', 'cost', 'charge', 'bayad', 'magkano',
        ],
        'Who can use the marketplace?' => [
            'who can use', 'who can join', 'who is allowed', 'eligible', 'student',
            'faculty', 'staff', 'exclusive', 'join the marketplace', 'sign up',
        ],
    ];

    // Checked first so disputes and safety issues always reach a person, never the AI.
    private const OUT_OF_SCOPE_KEYWORDS = [
        'legal', 'lawyer', 'lawsuit', 'refund', 'chargeback',
        'scam', 'scammer', 'fraud', 'hacked', 'hack', 'unauthorized', 'stolen',
        'police', 'emergency', 'harassment', 'threat', 'abuse', 'report a user',
        'delete my account', 'suspend my account', 'ban my account',
    ];

    private const OUT_OF_SCOPE_REPLY = "I can't help with account-specific, payment, or safety issues here. Please contact the support team so a person can review it.";

    private const FALLBACK_REPLY = "I'm not sure about that one yet. Browse the Help Center for campus guides, or contact the support team for help with your account or order.";

    private const RELATED_REPLY = 'I found a couple of campus guides that may help. Tap one to read more.';

    private const SEARCH_BOOSTS = [
        'safe-campus-meetups' => ['meetup', 'meetups', 'meet up', 'pickup', 'pickups', 'handoff', 'order', 'orders', 'buying', 'purchase', 'campus'],
        'account-security' => ['account', 'accounts', 'security', 'secure', 'password', 'personal data'],
        'seller-payouts' => ['seller', 'sellers', 'payout', 'payouts', 'vendor', 'vendors', 'fees', 'pricing'],
        'meetup-fallthrough' => ['no show', 'no-show', 'falls through', 'did not show', 'missing seller'],
    ];

    private const TOPIC_ARTICLES = [
        'campus-meetup-pickups' => ['safe-campus-meetups', 'meetup-fallthrough'],
        'student-verification' => ['account-security'],
        'safety-fraud-escalation' => ['account-security'],
        'vendor-shop-guidelines' => ['seller-payouts'],
    ];

    public function __construct(private AiChatClient $ai) {}

    /** What the widget needs on page load (no matching rules: the server answers now). */
    public function payload(): array
    {
        return [
            'greeting' => 'Hi there! Welcome to GC MarketPlace Support. How can I help with your campus order or seller account today?',
            'quickReplies' => array_column(config('support.faqs', []), 'question'),
            'endpoint' => route('support.helpbot', [], false),
            'maxLength' => self::MAX_LENGTH,
            'actions' => self::actions(),
        ];
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $history  earlier turns, oldest first
     * @return array{reply: string, actions: array<int, array{label: string, href: string}>, handoff: bool, source: string}
     */
    public function reply(string $message, array $history = []): array
    {
        $normalized = self::normalize($message);

        if ($normalized === '') {
            return self::fallback();
        }

        foreach (self::OUT_OF_SCOPE_KEYWORDS as $keyword) {
            if (str_contains($normalized, $keyword)) {
                return ['reply' => self::OUT_OF_SCOPE_REPLY, 'actions' => [self::actions()['contact']], 'handoff' => true, 'source' => 'rule'];
            }
        }

        foreach (config('support.faqs', []) as $faq) {
            if (mb_strtolower(trim($faq['question'])) === mb_strtolower(trim($message))) {
                return ['reply' => $faq['answer'], 'actions' => [], 'handoff' => false, 'source' => 'faq'];
            }
        }

        $aiText = $this->ai->chat(array_merge(
            [['role' => 'system', 'content' => self::systemPrompt()]],
            array_slice($history, -self::HISTORY_LIMIT),
            [['role' => 'user', 'content' => $message]],
        ));

        if ($aiText !== null) {
            $handoff = str_contains($aiText, self::HANDOFF_TOKEN);
            $reply = self::plainText(str_replace(self::HANDOFF_TOKEN, '', $aiText));

            if ($reply !== '') {
                return [
                    'reply' => $reply,
                    'actions' => $handoff ? [self::actions()['contact']] : self::relatedMatches($normalized),
                    'handoff' => $handoff,
                    'source' => 'ai',
                ];
            }
        }

        return $this->keywordReply($normalized);
    }

    /** The old mock matcher, used when the AI is off or fails. */
    private function keywordReply(string $normalized): array
    {
        $best = null;
        $bestScore = 0;

        foreach (config('support.faqs', []) as $faq) {
            $score = 0;
            foreach (self::FAQ_KEYWORDS[$faq['question']] ?? [] as $keyword) {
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
            return ['reply' => $best['answer'], 'actions' => [], 'handoff' => false, 'source' => 'faq'];
        }

        $related = self::relatedMatches($normalized);
        if ($related !== []) {
            return ['reply' => self::RELATED_REPLY, 'actions' => $related, 'handoff' => false, 'source' => 'articles'];
        }

        return self::fallback();
    }

    /** What the model knows about GC Marketplace. Keep it in line with how the backend really works. */
    private static function systemPrompt(): string
    {
        $faqs = collect(config('support.faqs', []))
            ->map(fn (array $f) => "Q: {$f['question']}\nA: {$f['answer']}")
            ->implode("\n");

        $articles = collect(config('support.articles', []))
            ->map(fn (array $a) => "- {$a['title']}: {$a['excerpt']}")
            ->implode("\n");

        return <<<PROMPT
You are GC Campus Helpbot, the support assistant of GC Marketplace (also called GCfy), the campus
marketplace of Gordon College in Olongapo City, Philippines.

Facts you can rely on:
- Students and faculty register with their Gordon College email (@gordoncollege.edu.ph). Outside sellers
  register as "Partner Vendor" with any email, and an admin must approve them before their shop opens.
- Every account must click the verification link sent by email (it expires after 60 minutes; it can be resent).
- Buying: add items to the cart, then check out. One order is made per store.
- Payment is either cash (paid in person at the meet-up) or GCash. GC Marketplace does not hold the money.
- Hand-offs happen face to face at a campus safe zone, or an off-campus spot both sides agree on.
- Order status: To Pay -> Pending Meet-up -> Completed, or Cancelled. A buyer can cancel while it is To Pay.
  Buyers see their orders in Profile > My Purchases.
- Selling: switch to Seller Mode from the profile menu, then add a listing. The Seller Hub has the dashboard,
  products, inventory, orders, reviews and payout pages.
- Reviews: only after a completed order, one review per order. Sellers can reply.
- Browsing and listing are free.
- Safety: meet in public campus spots, inspect the item before paying, never share your password or codes.
- Help: Help Center (/support/help-center) and Contact Us (/support/contact).

FAQ:
{$faqs}

Help Center articles:
{$articles}

Rules:
- Only answer questions about GC Marketplace, buying, selling and campus meet-ups. Politely decline anything else.
- Keep answers short: at most 4 sentences, plain text, no markdown, no lists with symbols.
- Reply in the user's language (English, Filipino or Taglish).
- Never invent prices, fees, dates, people or policies that are not in the facts above. If unsure, say so.
- You cannot see anyone's account, orders or messages. Never ask for passwords, codes or personal data.
- For account problems, disputes, refunds, scams or safety issues, tell the user to use Contact Us and add the
  text [HANDOFF] at the very end of your answer.
PROMPT;
    }

    /** Remove markdown the widget would show as raw symbols (it renders plain text with x-text). */
    private static function plainText(string $text): string
    {
        $text = preg_replace('/\*\*(.+?)\*\*|__(.+?)__/s', '$1$2', $text) ?? $text;
        $text = preg_replace('/^\s{0,3}#{1,6}\s*/m', '', $text) ?? $text;
        $text = preg_replace('/^\s*[-*]\s+/m', '', $text) ?? $text;

        return trim(mb_substr($text, 0, 1200));
    }

    private static function relatedArticles(): array
    {
        $topicTerms = [];
        foreach (config('support.topics', []) as $topic) {
            foreach (self::TOPIC_ARTICLES[$topic['slug']] ?? [] as $slug) {
                $topicTerms[$slug] = array_merge(
                    $topicTerms[$slug] ?? [],
                    self::terms($topic['title'].' '.($topic['description'] ?? ''))
                );
            }
        }

        $entries = [];
        foreach (config('support.articles', []) as $article) {
            $slug = $article['slug'];
            $entries[] = [
                'label' => $article['title'],
                'href' => route('support.help-center', [], false).'#'.$slug,
                'terms' => array_values(array_unique(array_merge(
                    self::terms(($article['title'] ?? '').' '.($article['excerpt'] ?? '').' '.($article['category'] ?? '')),
                    $topicTerms[$slug] ?? [],
                    self::SEARCH_BOOSTS[$slug] ?? []
                ))),
            ];
        }

        return $entries;
    }

    private static function relatedMatches(string $normalized): array
    {
        $matches = [];
        foreach (self::relatedArticles() as $entry) {
            $score = 0;
            foreach ($entry['terms'] as $term) {
                if (str_contains($normalized, $term)) {
                    $score++;
                }
            }
            if ($score > 0) {
                $matches[] = ['score' => $score, 'entry' => $entry];
            }
        }

        usort($matches, fn (array $a, array $b): int => $b['score'] <=> $a['score']);

        return array_map(
            fn (array $m): array => ['label' => $m['entry']['label'], 'href' => $m['entry']['href']],
            array_slice($matches, 0, 2)
        );
    }

    private static function terms(string $text): array
    {
        $stop = [
            'the', 'and', 'for', 'how', 'what', 'your', 'with', 'that', 'from',
            'where', 'when', 'why', 'does', 'have', 'has', 'are', 'any', 'some',
            'this', 'there', 'here', 'about', 'please', 'looking', 'items', 'tips',
        ];

        return array_values(array_filter(
            preg_split('/\s+/', self::normalize($text)) ?: [],
            fn (string $word): bool => mb_strlen($word) > 2 && ! in_array($word, $stop, true)
        ));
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
        return ['reply' => self::FALLBACK_REPLY, 'actions' => array_values(self::actions()), 'handoff' => true, 'source' => 'fallback'];
    }

    private static function normalize(string $message): string
    {
        $message = mb_strtolower($message);
        $message = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $message) ?? '';

        return trim(preg_replace('/\s+/', ' ', $message) ?? '');
    }
}
