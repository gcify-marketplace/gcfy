<?php

namespace App\Services\Support;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * The helpbot's AI call, for OpenAI-compatible chat APIs (config services.ai).
 *
 * Providers in AI_PROVIDERS are tried in order (e.g. OpenRouter, then Gemini), and inside a provider
 * its models in order, until one answers. So when one free tier is used up, the next one answers.
 *
 * Only the conversation text is sent, never the user's name, email or id. Returns null when every
 * attempt fails, so HelpbotService falls back to the FAQ / keyword answers.
 */
class AiChatClient
{
    /** Every failed attempt, "provider/model: status message" (shown by gcfy:helpbot-test). */
    public array $errors = [];

    /** Last failed attempt (kept for the test command and older callers). */
    public ?string $lastError = null;

    /** "provider/model" that answered last. */
    public ?string $lastModel = null;

    /** Worth trying the next model: rate-limited, retired / unknown, or overloaded. */
    private const TRY_NEXT_MODEL = [404, 408, 429, 500, 502, 503, 504];

    /** Providers that are listed in AI_PROVIDERS and have a key. */
    public function providers(): array
    {
        return collect(config('services.ai.providers', []))
            ->filter(fn (string $name) => filled(config("services.ai.$name.key")) && config("services.ai.$name.models") !== [])
            ->values()
            ->all();
    }

    public function enabled(): bool
    {
        return $this->providers() !== [];
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function chat(array $messages): ?string
    {
        $this->errors = [];
        $this->lastError = null;
        $this->lastModel = null;

        foreach ($this->providers() as $provider) {
            $text = $this->askProvider($provider, $messages);
            if ($text !== null) {
                return $text;
            }
        }

        return null;
    }

    private function askProvider(string $provider, array $messages): ?string
    {
        $cfg = config("services.ai.$provider");
        $models = $cfg['models'];

        // OpenRouter takes the whole list in one request and does the fallback itself;
        // other APIs take one model per request, so we try them one by one.
        $attempts = str_contains($cfg['url'], 'openrouter.ai') ? [$models] : array_map(fn ($m) => [$m], $models);

        foreach ($attempts as $list) {
            $body = ['model' => $list[0], 'messages' => $messages, 'max_tokens' => 800, 'temperature' => 0.3];
            if (count($list) > 1) {
                $body['models'] = $list;
            }
            if (filled($cfg['reasoning_effort'] ?? null)) {
                $body['reasoning_effort'] = $cfg['reasoning_effort'];
            }

            try {
                $response = Http::withToken($cfg['key'])
                    // Optional attribution headers (OpenRouter); other APIs ignore them.
                    ->withHeaders(['HTTP-Referer' => config('app.url'), 'X-OpenRouter-Title' => 'GC Marketplace Helpbot'])
                    ->timeout(config('services.ai.timeout'))
                    ->acceptJson()
                    ->post($cfg['url'], $body);
            } catch (Throwable $e) {
                $this->fail($provider, $list[0], 'connection '.$e->getMessage());

                continue; // timeout or connection problem: try the next model
            }

            if ($response->successful()) {
                $text = $response->json('choices.0.message.content');
                if (is_string($text) && trim($text) !== '') {
                    $this->lastModel = $provider.'/'.($response->json('model') ?? $list[0]);

                    return trim($text);
                }
                $this->fail($provider, $list[0], 'empty answer');

                continue;
            }

            // Google wraps errors in a list; OpenRouter / OpenAI don't. Never log the user's text.
            $message = (string) ($response->json('error.message') ?? $response->json('0.error.message') ?? '');
            $this->fail($provider, $list[0], $response->status().' '.mb_substr($message, 0, 200));

            if (! in_array($response->status(), self::TRY_NEXT_MODEL, true)) {
                return null; // 400 / 401 / 403: this provider's settings or account; go to the next provider
            }
        }

        return null;
    }

    private function fail(string $provider, string $model, string $reason): void
    {
        $this->lastError = "$provider/$model: $reason";
        $this->errors[] = $this->lastError;
        logger()->warning('Helpbot: AI request failed', ['provider' => $provider, 'model' => $model, 'reason' => mb_substr($reason, 0, 80)]);
    }
}
