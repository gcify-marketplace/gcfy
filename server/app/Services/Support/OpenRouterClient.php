<?php

namespace App\Services\Support;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Talks to OpenRouter's chat API (OpenAI-compatible). Only the conversation text is sent:
 * never the user's name, email or id. Returns null on any failure so the caller can fall back.
 */
class OpenRouterClient
{
    /** "status message" of the last failed call (for gcfy:helpbot-test). */
    public ?string $lastError = null;

    public function enabled(): bool
    {
        return filled(config('services.openrouter.key')) && config('services.openrouter.models') !== [];
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function chat(array $messages): ?string
    {
        if (! $this->enabled()) {
            return null;
        }

        try {
            $response = Http::withToken(config('services.openrouter.key'))
                ->withHeaders(['X-Title' => 'GC Marketplace Helpbot'])
                ->timeout(config('services.openrouter.timeout'))
                ->acceptJson()
                ->post(config('services.openrouter.url'), [
                    // OpenRouter tries these in order when one is busy or rate-limited.
                    'models' => config('services.openrouter.models'),
                    'messages' => $messages,
                    'max_tokens' => 400,
                    'temperature' => 0.3,
                ]);
        } catch (Throwable $e) {
            report($e);
            $this->lastError = 'connection: '.$e->getMessage();

            return null;
        }

        if (! $response->successful()) {
            // OpenRouter's own error text helps debugging; the user's message is never logged.
            $this->lastError = $response->status().' '.(string) $response->json('error.message', '');
            logger()->warning('Helpbot: OpenRouter request failed', ['status' => $response->status(), 'error' => $response->json('error.message')]);

            return null;
        }

        $text = $response->json('choices.0.message.content');

        return is_string($text) && trim($text) !== '' ? trim($text) : null;
    }
}
