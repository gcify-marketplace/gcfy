<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): View
    {
        // ?redirect=/products/12: a guest who pressed "Log in" on a page comes back to it afterwards.
        // Only same-site paths are kept (no open redirect to another website).
        $to = (string) $request->query('redirect', '');
        $parts = parse_url($to);
        if ($parts !== false && ! str_contains($to, '\\')) {
            $host = $parts['host'] ?? null;
            $path = ($parts['path'] ?? '/').(isset($parts['query']) ? '?'.$parts['query'] : '');
            if (($host === null && str_starts_with($to, '/') && ! str_starts_with($to, '//')) || $host === $request->getHost()) {
                $request->session()->put('url.intended', url($path));
            }
        }

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();
        $user?->syncStudentIdFromEmail();

        // Not verified yet: finish verification first (the page can resend the link).
        // intended(): if they opened the email link while logged out, it brings them back to that link.
        if (! $user->hasVerifiedEmail()) {
            return redirect()->intended(route('verification.notice', absolute: false));
        }

        $role = $user?->role ?? 'buyer';
        $request->session()->put('mode', $role === 'seller' ? 'seller' : 'buyer');

        $landing = $role === 'seller' ? 'seller.dashboard' : 'home';

        return redirect()->intended(route($landing, absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
