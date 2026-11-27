<?php

namespace App\Providers;

use App\View\Composers\RoleComposer;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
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
