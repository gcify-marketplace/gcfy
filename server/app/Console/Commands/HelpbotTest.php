<?php

namespace App\Console\Commands;

use App\Services\Support\AiChatClient;
use App\Services\Support\HelpbotService;
use Illuminate\Console\Command;

/**
 * Asks the GC Campus Helpbot one question and shows which provider / model answered.
 *
 *   php artisan gcfy:helpbot-test "Pwede ba mag-GCash?"
 *   php artisan gcfy:helpbot-test "hello" --only=openrouter     (test one provider)
 *
 * Never prints API keys; only whether they are set.
 */
class HelpbotTest extends Command
{
    protected $signature = 'gcfy:helpbot-test {question? : The question to ask} {--only= : Test only this provider (gemini, openrouter)}';

    protected $description = 'Ask the helpbot one question to check the AI settings in .env';

    public function handle(AiChatClient $ai): int
    {
        if ($only = $this->option('only')) {
            config(['services.ai.providers' => [$only]]);
        }

        $this->line('Providers (in order): '.implode(' -> ', config('services.ai.providers')));
        foreach (config('services.ai.providers') as $name) {
            $cfg = config("services.ai.$name");
            if (! is_array($cfg) || ! isset($cfg['url'])) {
                $this->line("  <fg=red>$name: unknown provider</>");

                continue;
            }
            $this->line(sprintf('  %-11s key %s | %s | %s', $name, filled($cfg['key']) ? 'set' : '<fg=red>MISSING</>',
                parse_url((string) $cfg['url'], PHP_URL_HOST), implode(', ', $cfg['models'])));
        }
        $this->newLine();

        $start = microtime(true);
        $result = (new HelpbotService($ai))->reply($this->argument('question') ?? 'How do I pay for my order?');

        $this->line('Answer from:  '.$result['source'].sprintf(' (%.1fs)', microtime(true) - $start));
        if ($ai->lastModel !== null) {
            $this->line('Model used:   '.$ai->lastModel);
        }
        $this->line('Reply:        '.$result['reply']);

        if ($ai->errors !== []) {
            $this->newLine();
            foreach ($ai->errors as $error) {
                $this->warn(($result['source'] === 'ai' ? 'Skipped: ' : 'Failed: ').$error);
            }

            if ($result['source'] !== 'ai') {
                $this->line('The helpbot still works with the FAQ answers. Common fixes:');
                $this->line(' - 400 / 401 / 403: wrong key, or a key for another provider.');
                $this->line(' - 404: model retired. Change *_MODELS in .env.');
                $this->line(' - 429: free limit reached. Wait (Gemini resets daily at midnight Pacific time).');
                $this->line(' - 503 / timeout: model busy. Keep a second model or provider in .env.');
            }
        }

        return $result['source'] === 'ai' ? self::SUCCESS : self::FAILURE;
    }
}
