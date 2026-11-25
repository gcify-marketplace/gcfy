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

        $url = config('services.openrouter.url');
        $models = config('services.openrouter.models');

        $body = [
            'model' => $models[0],
            'messages' => $messages,
            'max_tokens' => 400,
            'temperature' => 0.3,
        ];

        // OpenRouter only: try the other models in order when the first is busy or rate-limited.
        // Other OpenAI-compatible APIs (Groq, Gemini, ...) take the single "model" above.
        if (str_contains($url, 'openrouter.ai') && count($models) > 1) {
            $body['models'] = $models;
        }

        try {
            $response = Http::withToken(config('services.openrouter.key'))
                // Optional attribution headers (names from the OpenRouter quickstart, 2026-11).
                ->withHeaders(['HTTP-Referer' => config('app.url'), 'X-OpenRouter-Title' => 'GC Marketplace Helpbot'])
                ->timeout(config('services.openrouter.timeout'))
                ->acceptJson()
                ->post($url, $body);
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
