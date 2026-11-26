<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends one test email with the settings in .env and explains common errors.
 *
 *   php artisan gcfy:mail-test you@gordoncollege.edu.ph
 *
 * Never prints the password; only whether it is set.
 */
class MailTest extends Command
{
    protected $signature = 'gcfy:mail-test {to : The address to send the test email to}';

    protected $description = 'Send a test email to check the mail settings in .env';

    public function handle(): int
    {
        $mailer = config('mail.default');
        $smtp = config('mail.mailers.smtp');

        $this->line('Mailer:        '.$mailer);
        if ($mailer === 'smtp') {
            $this->line('Host / port:   '.$smtp['host'].' / '.$smtp['port']);
            $this->line('Username set:  '.(filled($smtp['username']) ? 'yes' : '<fg=red>no</>'));
            $this->line('Password set:  '.(filled($smtp['password']) ? 'yes' : '<fg=red>no</>'));
        }
        $this->line('From:          '.config('mail.from.address'));
        $this->newLine();

        if ($mailer === 'log') {
            $this->warn('MAIL_MAILER=log: nothing is really sent. The email will be written to storage/logs/laravel.log.');
        }

        try {
            Mail::raw(
                "This is a test email from GCfy.\n\nIf you can read this, email sending works and verification links will arrive.",
                fn ($message) => $message->to($this->argument('to'))->subject('GCfy test email')
            );
        } catch (Throwable $e) {
            $this->error('Sending failed: '.$e->getMessage());
            $this->newLine();
            $this->line(self::hint($e->getMessage()));

            return self::FAILURE;
        }

        $this->info('Sent. Check the inbox of '.$this->argument('to').' (and the Spam folder).');

        return self::SUCCESS;
    }

    /** Plain-language fix for the usual Gmail SMTP errors. */
    public static function hint(string $error): string
    {
        return match (true) {
            str_contains($error, '535') || str_contains($error, 'Username and Password not accepted') => 'Gmail refused the login. MAIL_PASSWORD must be a 16-letter App Password (not your normal Gmail password), and MAIL_USERNAME must be the full Gmail address. Then run: php artisan config:clear',
            str_contains($error, '530') || str_contains($error, 'Authentication Required') => 'MAIL_USERNAME / MAIL_PASSWORD are empty. Fill them in .env, then run: php artisan config:clear',
            str_contains($error, 'timed out') || str_contains($error, 'Connection could not be established') => 'Could not reach smtp.gmail.com:587. Check your internet, or try a different network (some school/public Wi-Fi blocks port 587).',
            str_contains($error, 'certificate') => 'SSL certificate problem. Check MAIL_PORT=587 and MAIL_SCHEME=null (or MAIL_PORT=465 with MAIL_SCHEME=smtps).',
            default => 'Check the MAIL_* lines in server/.env (steps at the top of the mail section in .env.example), then run: php artisan config:clear',
        };
    }
}
