<?php

namespace App\Providers;

use App\View\Composers\RoleComposer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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

        // Single place to change organization management access rules.
        Gate::define('manage-organizations', function ($user) {
            return in_array($user->role ?? null, ['admin', 'developer'], true);
        });

        View::composer(['components.layout.header', 'components.layout.role-switcher'], RoleComposer::class);
    }
}
