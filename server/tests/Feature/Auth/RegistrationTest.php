<?php

namespace Tests\Feature\Auth;

use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'user_type' => 'student',
            'email' => 'test@gordoncollege.edu.ph',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('verification.notice', absolute: false));

        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Verify your email')
            ->assertSee('test@gordoncollege.edu.ph')
            ->assertSee('Resend Verification Email');
    }

    public function test_new_users_land_on_verify_email_even_when_smtp_fails(): void
    {
        Event::listen(Registered::class, fn () => throw new \RuntimeException('SMTP timeout'));

        $response = $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'Vendor',
            'user_type' => 'vendor',
            'email' => 'vendor.test@gmail.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('verification.notice'))
            ->assertSessionHas('status', 'verification-send-failed');

        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Verify your email')
            ->assertSee('vendor.test@gmail.com')
            ->assertSee("couldn't send the email", false)
            ->assertSee('Resend Verification Email');
    }
}
