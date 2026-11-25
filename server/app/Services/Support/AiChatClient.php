<?php

namespace App\Services\Support;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * The helpbot's AI call, for any OpenAI-compatible chat API (config services.ai):
 * Google Gemini today; OpenRouter or Groq work by changing AI_URL / AI_MODELS in .env.
 *
 * Only the conversation text is sent, never the user's name, email or id. Returns null on any
 * failure so HelpbotService falls back to the FAQ / keyword answers.
 */
class AiChatClient
{
    /** "model: status message" of the last failed attempt (shown by gcfy:helpbot-test). */
    public ?string $lastError = null;

    /** The model that answered last (shown by gcfy:helpbot-test). */
    public ?string $lastModel = null;

    /** Worth trying the next model: rate-limited, retired / unknown, or overloaded. */
    private const TRY_NEXT = [404, 408, 429, 500, 502, 503, 504];

    public function enabled(): bool
    {
        return filled(config('services.ai.key')) && config('services.ai.models') !== [];
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function chat(array $messages): ?string
    {
        if (! $this->enabled()) {
            return null;
        }

        $url = config('services.ai.url');
        $models = config('services.ai.models');
        $this->lastError = null;
        $this->lastModel = null;

        // OpenRouter does the fallback itself when given the whole list; other APIs take one model,
        // so we try them one by one.
        $attempts = str_contains($url, 'openrouter.ai') ? [$models] : array_map(fn ($m) => [$m], $models);

        foreach ($attempts as $list) {
            $body = [
                'model' => $list[0],
                'messages' => $messages,
                'max_tokens' => 800,
                'temperature' => 0.3,
            ];
            if (count($list) > 1) {
                $body['models'] = $list;
            }
            if (filled(config('services.ai.reasoning_effort'))) {
                $body['reasoning_effort'] = config('services.ai.reasoning_effort');
            }

            try {
                $response = Http::withToken(config('services.ai.key'))
                    // Optional attribution headers (OpenRouter); other APIs ignore them.
                    ->withHeaders(['HTTP-Referer' => config('app.url'), 'X-OpenRouter-Title' => 'GC Marketplace Helpbot'])
                    ->timeout(config('services.ai.timeout'))
                    ->acceptJson()
                    ->post($url, $body);
            } catch (Throwable $e) {
                // Timeout or connection problem: try the next model.
                $this->lastError = $list[0].': connection '.$e->getMessage();
                logger()->warning('Helpbot: AI request failed', ['model' => $list[0], 'error' => 'connection']);

                continue;
            }

            if ($response->successful()) {
                $text = $response->json('choices.0.message.content');
                if (is_string($text) && trim($text) !== '') {
                    $this->lastModel = (string) ($response->json('model') ?? $list[0]);

                    return trim($text);
                }
                $this->lastError = $list[0].': empty answer';

                continue;
            }

            // Google wraps errors in a list; OpenRouter / OpenAI don't. Never log the user's text.
            $message = (string) ($response->json('error.message') ?? $response->json('0.error.message') ?? '');
            $this->lastError = $list[0].': '.$response->status().' '.mb_substr($message, 0, 200);
            logger()->warning('Helpbot: AI request failed', ['model' => $list[0], 'status' => $response->status()]);

            if (! in_array($response->status(), self::TRY_NEXT, true)) {
                return null; // e.g. 400 / 401 / 403: a settings problem, the next model won't help
            }
        }

        return null;
    }
}
