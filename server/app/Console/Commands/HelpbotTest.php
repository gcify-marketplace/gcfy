<?php

namespace App\Console\Commands;

use App\Services\Support\HelpbotService;
use App\Services\Support\OpenRouterClient;
use Illuminate\Console\Command;

/**
 * Asks the GC Campus Helpbot one question and shows where the answer came from.
 *
 *   php artisan gcfy:helpbot-test "Pwede ba mag-GCash?"
 *
 * Never prints the API key; only whether it is set.
 */
class HelpbotTest extends Command
{
    protected $signature = 'gcfy:helpbot-test {question? : The question to ask}';

    protected $description = 'Ask the helpbot one question to check the OpenRouter settings in .env';

    public function handle(OpenRouterClient $ai): int
    {
        $this->line('API key set:  '.(filled(config('services.openrouter.key')) ? 'yes' : '<fg=red>no</> (OPENROUTER_API_KEY in .env)'));
        $this->line('Models:       '.implode(', ', config('services.openrouter.models')));
        $this->newLine();

        $start = microtime(true);
        $result = (new HelpbotService($ai))->reply($this->argument('question') ?? 'How do I pay for my order?');

        $this->line('Answer from:  '.$result['source'].sprintf(' (%.1fs)', microtime(true) - $start));
        $this->line('Reply:        '.$result['reply']);

        if ($ai->lastError !== null) {
            $this->newLine();
            $this->error('OpenRouter failed: '.$ai->lastError);
            $this->line('The helpbot still works with the FAQ answers. Common fixes:');
            $this->line(' - 401: wrong or expired key. Make a new one at https://openrouter.ai/keys');
            $this->line(' - 429: free limit reached (50 requests a day). Try again tomorrow.');
            $this->line(' - 404 / "No endpoints": allow free models in https://openrouter.ai/settings/privacy');
            $this->line(' - other 400: check the key settings at https://openrouter.ai/settings or create a new key');
            $this->line(' - SSL / cURL error 60: set curl.cainfo in php.ini (see docs/setup.md).');

            return self::FAILURE;
        }

        return $result['source'] === 'ai' ? self::SUCCESS : self::FAILURE;
    }
}
