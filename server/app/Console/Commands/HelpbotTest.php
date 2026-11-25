<?php

namespace App\Console\Commands;

use App\Services\Support\AiChatClient;
use App\Services\Support\HelpbotService;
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

    protected $description = 'Ask the helpbot one question to check the AI settings (AI_*) in .env';

    public function handle(AiChatClient $ai): int
    {
        $this->line('API key set:  '.(filled(config('services.ai.key')) ? 'yes' : '<fg=red>no</> (AI_API_KEY in .env)'));
        $this->line('API:          '.parse_url((string) config('services.ai.url'), PHP_URL_HOST));
        $this->line('Models:       '.implode(', ', config('services.ai.models')));
        $this->newLine();

        $start = microtime(true);
        $result = (new HelpbotService($ai))->reply($this->argument('question') ?? 'How do I pay for my order?');

        $this->line('Answer from:  '.$result['source'].sprintf(' (%.1fs)', microtime(true) - $start));
        if ($ai->lastModel !== null) {
            $this->line('Model used:   '.$ai->lastModel);
        }
        $this->line('Reply:        '.$result['reply']);

        if ($ai->lastError !== null) {
            $this->newLine();
            // When a later model answered, this is only the model that was skipped.
            $this->warn(($result['source'] === 'ai' ? 'Skipped: ' : 'AI failed: ').$ai->lastError);

            if ($result['source'] !== 'ai') {
                $this->line('The helpbot still works with the FAQ answers. Common fixes:');
                $this->line(' - 400 / 401 / 403: wrong key, or a key for another API than AI_URL.');
                $this->line(' - 404: the model is retired. Pick a current one for AI_MODELS (Gemini: https://aistudio.google.com).');
                $this->line(' - 429: free limit reached. Wait a minute (or until tomorrow for a daily limit).');
                $this->line(' - 503 / timeout: the model is busy. Add a second model to AI_MODELS.');
                $this->line(' - SSL / cURL error 60: set curl.cainfo in php.ini (see docs/setup.md).');
            }
        }

        return $result['source'] === 'ai' ? self::SUCCESS : self::FAILURE;
    }
}
