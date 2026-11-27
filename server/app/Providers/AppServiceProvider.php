<?php

namespace App\Providers;

use App\View\Composers\RoleComposer;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // In production, generate https links only.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // MAIL_MAILER=brevo: e-mail over Brevo's HTTPS API (Railway blocks outbound SMTP on Trial/Hobby plans).
        Mail::extend('brevo', fn () => (new BrevoTransportFactory)->create(
            new Dsn('brevo+api', 'default', (string) config('services.brevo.key'))
        ));

        // On Windows PHP installs where php.ini has no curl.cainfo / openssl.cafile set, point Guzzle's
        // native 'verify' option at an installed root CA bundle (e.g. Git for Windows or XAMPP).
        if (PHP_OS_FAMILY === 'Windows' && (string) ini_get('curl.cainfo') === '' && (string) ini_get('openssl.cafile') === '') {
            $candidates = [
                'C:/Program Files/Git/mingw64/etc/ssl/certs/ca-bundle.crt',
                'C:/Program Files/Git/usr/ssl/certs/ca-bundle.crt',
                'C:/xampp/apache/bin/curl-ca-bundle.crt',
                'C:/xampp/php/extras/ssl/cacert.pem',
                'C:/php/extras/ssl/cacert.pem',
            ];

            foreach ($candidates as $bundle) {
                if (is_file($bundle)) {
                    Http::globalOptions(['verify' => $bundle]);
                    break;
                }
            }
        }

        // Single place to change organization management access rules.
        Gate::define('manage-organizations', function ($user) {
            return in_array($user->role ?? null, ['admin', 'developer'], true);
        });

        View::composer(['components.layout.header', 'components.layout.role-switcher'], RoleComposer::class);

        // The verification email (sent on registration and by "Resend"). $url is Laravel's signed link.
        VerifyEmail::toMailUsing(fn ($user, string $url) => (new MailMessage)
            ->subject('Verify your GCfy email address')
            ->greeting('Hi '.$user->first_name.'!')
            ->line('Thanks for joining GCfy, the Gordon College campus marketplace.')
            ->line('Click the button below to confirm this is your email address.')
            ->action('Verify Email Address', $url)
            ->line('This link expires in '.config('auth.verification.expire', 60).' minutes.')
            ->line('If you did not create a GCfy account, you can ignore this email.')
            ->salutation('— The GCfy Team'));
    }
}
