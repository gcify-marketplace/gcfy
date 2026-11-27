<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Runs on every web request. If an admin suspends someone who is already logged in,
 * their next click logs them out (the login form already refuses suspended accounts).
 */
class LogOutSuspendedUser
{
    public const MESSAGE = 'This account has been suspended. Please contact the GCfy admin.';

    public function handle(Request $request, Closure $next): Response
    {
        if (in_array($request->user()?->status, ['suspended', 'closed'], true)) {
            $isSuspended = $request->user()->status === 'suspended';
            $email = $request->user()->email;

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $redirect = redirect()->route('login')->withErrors(['email' => self::MESSAGE]);

            if ($isSuspended) {
                $redirect->with('account_suspended', true)->with('suspended_email', $email);
            }

            return $redirect;
        }

        return $next($request);
    }
}
