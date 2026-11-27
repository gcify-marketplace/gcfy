<?php

namespace Tests\Feature\Auth;

use App\Http\Middleware\LogOutSuspendedUser;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);
    }

    public function test_redirect_sets_state_and_redirects_to_google(): void
    {
        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $location);

        parse_str((string) parse_url($location, PHP_URL_QUERY), $params);
        $this->assertSame('test-client-id', $params['client_id'] ?? null);
        $this->assertSame('code', $params['response_type'] ?? null);
        $this->assertSame('openid email profile', $params['scope'] ?? null);
        $this->assertSame('select_account', $params['prompt'] ?? null);
        $this->assertNotEmpty($params['state'] ?? null);
        $this->assertSame($params['state'], session('oauth_google_state'));
    }

    public function test_redirect_fails_gracefully_when_google_is_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_callback_rejects_missing_or_mismatched_state(): void
    {
        $this->withSession(['oauth_google_state' => 'expected-state'])
            ->get(route('auth.google.callback', ['code' => 'abc', 'state' => 'wrong-state']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->get(route('auth.google.callback', ['code' => 'abc']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_new_school_email_user_is_created_verified_active_and_logged_in(): void
    {
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-token'], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'email' => '202510111@GordonCollege.edu.ph',
                'email_verified' => true,
                'given_name' => 'Juan',
                'family_name' => 'Dela Cruz',
            ], 200),
        ]);

        $response = $this->withSession(['oauth_google_state' => 'valid-state'])
            ->get(route('auth.google.callback', ['code' => 'auth-code', 'state' => 'valid-state']));

        $response->assertRedirect(route('home', absolute: false));
        $this->assertAuthenticated();

        $user = User::where('email', '202510111@gordoncollege.edu.ph')->first();
        $this->assertNotNull($user);
        $this->assertSame('Juan', $user->first_name);
        $this->assertSame('Dela Cruz', $user->last_name);
        $this->assertSame('student', $user->user_type);
        $this->assertSame('active', $user->status);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_existing_unverified_student_is_verified_and_activated(): void
    {
        $user = User::factory()->unverified()->create([
            'email' => '202510222@gordoncollege.edu.ph',
            'user_type' => 'student',
            'status' => 'pending',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-token'], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'email' => '202510222@gordoncollege.edu.ph',
                'email_verified' => true,
                'given_name' => 'Maria',
                'family_name' => 'Santos',
            ], 200),
        ]);

        $response = $this->withSession(['oauth_google_state' => 'valid-state'])
            ->get(route('auth.google.callback', ['code' => 'auth-code', 'state' => 'valid-state']));

        $response->assertRedirect(route('home', absolute: false));
        $this->assertAuthenticatedAs($user);

        $user->refresh();
        $this->assertNotNull($user->email_verified_at);
        $this->assertSame('active', $user->status);
    }

    public function test_suspended_user_is_blocked(): void
    {
        $suspended = User::factory()->create([
            'email' => 'suspended@gordoncollege.edu.ph',
            'status' => 'suspended',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-token'], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'email' => $suspended->email,
                'email_verified' => true,
            ], 200),
        ]);

        $this->withSession(['oauth_google_state' => 'state-1'])
            ->get(route('auth.google.callback', ['code' => 'code-1', 'state' => 'state-1']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => LogOutSuspendedUser::MESSAGE]);
        $this->assertGuest();
    }

    public function test_closed_user_is_blocked(): void
    {
        $closed = User::factory()->create([
            'email' => 'closed@gordoncollege.edu.ph',
            'status' => 'closed',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-token'], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'email' => $closed->email,
                'email_verified' => true,
            ], 200),
        ]);

        $this->withSession(['oauth_google_state' => 'state-2'])
            ->get(route('auth.google.callback', ['code' => 'code-2', 'state' => 'state-2']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => AccountService::CLOSED_MESSAGE]);
        $this->assertGuest();
    }

    public function test_unregistered_personal_gmail_is_rejected_on_login_but_allowed_as_pending_vendor(): void
    {
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-token'], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'email' => 'campus.shop@gmail.com',
                'email_verified' => true,
                'name' => 'Campus Print',
            ], 200),
        ]);

        // Rejected when initiated from Login without user_type=vendor.
        $this->withSession(['oauth_google_state' => 'state-login'])
            ->get(route('auth.google.callback', ['code' => 'code-1', 'state' => 'state-login']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'campus.shop@gmail.com']);

        // Allowed when initiated from Register with user_type=vendor -> pending admin approval.
        $redirect = $this->get(route('auth.google.redirect', ['user_type' => 'vendor']));
        $redirect->assertRedirect();
        $state = (string) session('oauth_google_state');

        $callback = $this->get(route('auth.google.callback', ['code' => 'code-2', 'state' => $state]));
        $callback->assertRedirect(route('verification.done'));
        $this->assertAuthenticated();

        $vendor = User::where('email', 'campus.shop@gmail.com')->first();
        $this->assertNotNull($vendor);
        $this->assertSame('vendor', $vendor->user_type);
        $this->assertSame('pending', $vendor->status);
        $this->assertNotNull($vendor->email_verified_at);
    }

    public function test_intended_redirect_url_is_preserved_across_google_oauth(): void
    {
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-token'], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'email' => '202510333@gordoncollege.edu.ph',
                'email_verified' => true,
                'given_name' => 'Ana',
                'family_name' => 'Reyes',
            ], 200),
        ]);

        // Guest visits /login?redirect=/products/1, then clicks Continue with Google.
        $this->get('/login?redirect=/products/1')->assertOk();
        $this->get(route('auth.google.redirect'))->assertRedirect();
        $state = (string) session('oauth_google_state');

        $response = $this->get(route('auth.google.callback', ['code' => 'auth-code', 'state' => $state]));

        $response->assertRedirect(url('/products/1'));
        $this->assertAuthenticated();
    }

    public function test_dev_chooser_returns_404_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->get(route('auth.google.dev-chooser'))->assertNotFound();
        $this->withSession(['_token' => 'test-token'])
            ->post(route('auth.google.dev-complete'), [
                '_token' => 'test-token',
                'email' => '202510444@gordoncollege.edu.ph',
            ])->assertNotFound();
    }

    public function test_local_chooser_fallback_signs_in_creates_blocks_and_enforces_domain(): void
    {
        $this->app['env'] = 'local';
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        // Unconfigured in local redirects to the dev chooser.
        $this->get(route('auth.google.redirect'))
            ->assertRedirect(route('auth.google.dev-chooser'));

        $this->get(route('auth.google.dev-chooser'))
            ->assertOk()
            ->assertSee('Choose an account')
            ->assertSee('Local Demo Mode');

        // Custom @gordoncollege.edu.ph email creates active, verified student and logs in.
        $this->withSession(['_token' => 'test-token'])
            ->post(route('auth.google.dev-complete'), [
                '_token' => 'test-token',
                'email' => '202510888@gordoncollege.edu.ph',
                'first_name' => 'Carlo',
                'last_name' => 'Mendoza',
            ])->assertRedirect(route('home', absolute: false));

        $this->assertAuthenticated();
        $created = User::where('email', '202510888@gordoncollege.edu.ph')->first();
        $this->assertNotNull($created);
        $this->assertSame('active', $created->status);
        $this->assertNotNull($created->email_verified_at);

        auth()->logout();

        // Suspended user is blocked through the local chooser too.
        User::factory()->create([
            'email' => 'blocked.local@gordoncollege.edu.ph',
            'status' => 'suspended',
        ]);

        $this->withSession(['_token' => 'test-token'])
            ->post(route('auth.google.dev-complete'), [
                '_token' => 'test-token',
                'email' => 'blocked.local@gordoncollege.edu.ph',
            ])->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => LogOutSuspendedUser::MESSAGE]);
        $this->assertGuest();

        // Personal Gmail is rejected unless user_type=vendor was selected.
        $this->withSession(['_token' => 'test-token'])
            ->post(route('auth.google.dev-complete'), [
                '_token' => 'test-token',
                'email' => 'personal.demo@gmail.com',
                'first_name' => 'Demo',
                'last_name' => 'User',
            ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // Partner Vendor with personal Gmail creates a pending vendor and redirects to verification.done.
        $this->get(route('auth.google.redirect', ['user_type' => 'vendor']))
            ->assertRedirect(route('auth.google.dev-chooser'));

        $this->withSession(['_token' => 'test-token', 'oauth_google_user_type' => 'vendor'])
            ->post(route('auth.google.dev-complete'), [
                '_token' => 'test-token',
                'email' => 'vendor.demo@gmail.com',
                'first_name' => 'Campus',
                'last_name' => 'Prints',
            ])->assertRedirect(route('verification.done'));

        $this->assertAuthenticated();
        $vendor = User::where('email', 'vendor.demo@gmail.com')->first();
        $this->assertNotNull($vendor);
        $this->assertSame('vendor', $vendor->user_type);
        $this->assertSame('pending', $vendor->status);

        auth()->logout();

        // Partner Vendor Google sign-up with a @gordoncollege.edu.ph email is rejected.
        $this->withSession(['_token' => 'test-token', 'oauth_google_user_type' => 'vendor'])
            ->post(route('auth.google.dev-complete'), [
                '_token' => 'test-token',
                'email' => '202510777@gordoncollege.edu.ph',
                'first_name' => 'School',
                'last_name' => 'Vendor',
            ])->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'email' => 'Gordon College (@gordoncollege.edu.ph) accounts cannot register as a Partner Vendor. Please register as a Student or Faculty, or use a personal/business email.',
            ]);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => '202510777@gordoncollege.edu.ph']);
    }

    public function test_real_oauth_takes_over_in_local_when_keys_are_configured_and_matches_host(): void
    {
        $this->app['env'] = 'local';
        config([
            'services.google.client_id' => 'live-local-client-id',
            'services.google.client_secret' => 'live-local-secret',
            'services.google.redirect' => null,
        ]);

        $response = $this->get('http://127.0.0.1:8000/auth/google/redirect');
        $response->assertRedirect();

        $location = (string) $response->headers->get('Location');
        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $location);

        parse_str((string) parse_url($location, PHP_URL_QUERY), $params);
        $this->assertSame('http://127.0.0.1:8000/auth/google/callback', $params['redirect_uri'] ?? null);
    }
}
