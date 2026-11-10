<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureVendorApproved;
use App\Http\Middleware\LogOutSuspendedUser;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Railway sits behind a proxy. Trust it so Laravel sees https and the real client IP.
        $middleware->trustProxies(at: '*');

        // Every web page: log out a user who was suspended while logged in.
        $middleware->web(append: [LogOutSuspendedUser::class]);

        // Short names for our own middleware, used in route files.
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'vendor.approved' => EnsureVendorApproved::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
