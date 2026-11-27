<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\LogOutSuspendedUser;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class GoogleAuthController extends Controller
{
    private const AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';

    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const USERINFO_URL = 'https://openidconnect.googleapis.com/v1/userinfo';

    private const SCHOOL_DOMAIN = '@gordoncollege.edu.ph';

    /**
     * Redirect the guest to Google's OAuth 2.0 authorization screen,
     * or to the local-only dev account chooser when unconfigured in APP_ENV=local.
     */
    public function redirect(Request $request): RedirectResponse
    {
        // Preserve optional same-site ?redirect=... if passed directly to the Google redirect link.
        $to = (string) $request->query('redirect', '');
        $parts = parse_url($to);
        if ($to !== '' && $parts !== false && ! str_contains($to, '\\')) {
            $host = $parts['host'] ?? null;
            $path = ($parts['path'] ?? '/').(isset($parts['query']) ? '?'.$parts['query'] : '');
            if (($host === null && str_starts_with($to, '/') && ! str_starts_with($to, '//')) || $host === $request->getHost()) {
                $request->session()->put('url.intended', url($path));
            }
        }

        $requestedType = (string) $request->query('user_type', '');
        if (in_array($requestedType, ['student', 'faculty', 'vendor'], true)) {
            $request->session()->put('oauth_google_user_type', $requestedType);
        } else {
            $request->session()->forget('oauth_google_user_type');
        }

        $clientId = (string) config('services.google.client_id');
        $clientSecret = (string) config('services.google.client_secret');

        if ($clientId === '' || $clientSecret === '') {
            if (app()->environment('local')) {
                return redirect()->route('auth.google.dev-chooser');
            }

            return redirect()->route('login')->withErrors([
                'email' => 'Google Sign-In is not configured yet. Please sign in with your email and password.',
            ]);
        }

        $state = Str::random(40);
        $request->session()->put('oauth_google_state', $state);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect()->away(self::AUTH_URL.'?'.$query);
    }

    /**
     * Handle the OAuth 2.0 callback from Google.
     */
    public function callback(Request $request): RedirectResponse
    {
        $expectedState = (string) $request->session()->pull('oauth_google_state', '');
        $requestedType = (string) $request->session()->pull('oauth_google_user_type', '');
        $receivedState = (string) $request->query('state', '');

        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google Sign-In was cancelled or denied. Please try again.',
            ]);
        }

        if ($expectedState === '' || $receivedState === '' || ! hash_equals($expectedState, $receivedState)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your Google Sign-In session expired or could not be verified. Please try again.',
            ]);
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Google did not return an authorization code. Please try again.',
            ]);
        }

        $clientId = (string) config('services.google.client_id');
        $clientSecret = (string) config('services.google.client_secret');

        if ($clientId === '' || $clientSecret === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Google Sign-In is not configured yet. Please sign in with your email and password.',
            ]);
        }

        try {
            $tokenResponse = Http::asForm()
                ->timeout(15)
                ->post(self::TOKEN_URL, [
                    'code' => $code,
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'redirect_uri' => $this->redirectUri(),
                    'grant_type' => 'authorization_code',
                ]);
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('login')->withErrors([
                'email' => 'Could not connect to Google. Please try again in a moment.',
            ]);
        }

        $accessToken = (string) $tokenResponse->json('access_token', '');
        if (! $tokenResponse->successful() || $accessToken === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Google authentication failed. Please try signing in again.',
            ]);
        }

        try {
            $profileResponse = Http::withToken($accessToken)
                ->timeout(15)
                ->get(self::USERINFO_URL);
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('login')->withErrors([
                'email' => 'Could not fetch your Google profile. Please try again.',
            ]);
        }

        $profile = $profileResponse->json();
        if (! $profileResponse->successful() || ! is_array($profile)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Unable to read your Google account profile. Please try again.',
            ]);
        }

        return $this->completeSignIn($request, $profile, $requestedType);
    }

    /**
     * Local-only Google Account Chooser page (strictly blocked outside APP_ENV=local).
     */
    public function devChooser(Request $request): View
    {
        abort_unless(app()->environment('local'), 404);

        $accounts = User::where('email', 'like', '%'.self::SCHOOL_DOMAIN)
            ->where('status', 'active')
            ->orderByDesc('is_admin')
            ->orderBy('user_id')
            ->limit(6)
            ->get();

        return view('auth.google-chooser', [
            'accounts' => $accounts,
            'requestedType' => (string) $request->session()->get('oauth_google_user_type', ''),
        ]);
    }

    /**
     * Complete sign-in from the local-only Google Account Chooser using the same pipeline.
     */
    public function devComplete(Request $request): RedirectResponse
    {
        abort_unless(app()->environment('local'), 404);

        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:190'],
            'first_name' => ['nullable', 'string', 'max:20'],
            'last_name' => ['nullable', 'string', 'max:20'],
        ], [
            'first_name.max' => 'First name must not exceed 20 characters.',
            'last_name.max' => 'Last name must not exceed 20 characters.',
        ]);

        $requestedType = (string) $request->session()->pull('oauth_google_user_type', '');

        return $this->completeSignIn($request, [
            'email' => $data['email'],
            'email_verified' => true,
            'given_name' => $data['first_name'] ?? '',
            'family_name' => $data['last_name'] ?? '',
        ], $requestedType);
    }

    /**
     * Use GOOGLE_REDIRECT_URI if explicitly configured, otherwise match the current host/port.
     */
    private function redirectUri(): string
    {
        $configured = trim((string) config('services.google.redirect'));

        return $configured !== '' ? $configured : route('auth.google.callback');
    }

    /**
     * Shared sign-in / registration pipeline used by both live Google OAuth and the local chooser.
     *
     * @param  array<string, mixed>  $profile
     */
    private function completeSignIn(Request $request, array $profile, string $requestedType): RedirectResponse
    {
        $rawEmail = trim((string) ($profile['email'] ?? ''));
        $emailVerified = (bool) ($profile['email_verified'] ?? false);

        if ($rawEmail === '' || ! $emailVerified) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your Google account must have a verified email address to sign in.',
            ]);
        }

        $email = Str::lower($rawEmail);
        $isSchoolEmail = str_ends_with($email, self::SCHOOL_DOMAIN);

        $user = User::where('email', $email)->first();

        if ($user !== null) {
            if (in_array($user->status, ['suspended', 'closed'], true)) {
                $redirect = redirect()->route('login')->withErrors([
                    'email' => $user->status === 'closed'
                        ? AccountService::CLOSED_MESSAGE
                        : LogOutSuspendedUser::MESSAGE,
                ]);

                if ($user->status === 'suspended') {
                    $redirect->with('account_suspended', true)->with('suspended_email', $user->email);
                }

                return $redirect;
            }

            $dirty = false;
            if ($user->email_verified_at === null) {
                $user->email_verified_at = now();
                $dirty = true;
            }
            if ($user->status === 'pending' && $user->user_type !== 'vendor') {
                $user->status = 'active';
                $dirty = true;
            }
            if ($dirty) {
                $user->save();
            }
            $user->syncStudentIdFromEmail();
        } else {
            if ($isSchoolEmail && $requestedType === 'vendor') {
                return redirect()->route('register')->withErrors([
                    'email' => 'Gordon College (@gordoncollege.edu.ph) accounts cannot register as a Partner Vendor. Please register as a Student or Faculty, or use a personal/business email.',
                ]);
            }

            if (! $isSchoolEmail && $requestedType !== 'vendor') {
                return redirect()->route('login')->withErrors([
                    'email' => 'Please sign in with your @gordoncollege.edu.ph Google account, or register as a Partner Vendor.',
                ]);
            }

            [$firstName, $lastName] = $this->extractNames($profile, $email);

            $userType = $isSchoolEmail
                ? ($requestedType === 'faculty' ? 'faculty' : 'student')
                : 'vendor';

            $user = User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'user_type' => $userType,
                'password' => Hash::make(Str::random(40)),
            ]);

            $user->email_verified_at = now();
            $user->status = $userType === 'vendor' ? 'pending' : 'active';
            $user->save();
            $user->syncStudentIdFromEmail();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        $role = $user->role ?? 'buyer';
        $request->session()->put('mode', $role === 'seller' ? 'seller' : 'buyer');

        if ($user->user_type === 'vendor' && $user->status === 'pending') {
            return redirect()->route('verification.done');
        }

        $landing = $role === 'seller' ? 'seller.dashboard' : 'home';

        return redirect()->intended(route($landing, absolute: false));
    }

    /**
     * Extract non-empty first and last names so NOT NULL columns never fail.
     *
     * @param  array<string, mixed>  $profile
     * @return array{0: string, 1: string}
     */
    private function extractNames(array $profile, string $email): array
    {
        $first = trim((string) ($profile['given_name'] ?? ''));
        $last = trim((string) ($profile['family_name'] ?? ''));

        if ($first === '' || $last === '') {
            $full = trim((string) ($profile['name'] ?? ''));
            if ($full !== '') {
                $parts = preg_split('/\s+/', $full, 2) ?: [];
                $first = $first !== '' ? $first : ($parts[0] ?? '');
                $last = $last !== '' ? $last : ($parts[1] ?? '');
            }
        }

        $fallback = Str::before($email, '@') ?: 'GCfy';
        $first = Str::limit($first !== '' ? $first : $fallback, 20, '');
        $last = Str::limit($last !== '' ? $last : $first, 20, '');

        return [$first, $last];
    }
}
