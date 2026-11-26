<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolEmailRegistrationTest extends TestCase
{
    use RefreshDatabase;

    // Helper: build the form data for a registration request.
    private function data(string $email): array
    {
        return [
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'user_type' => 'student',
            'email' => $email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ];
    }

    public function test_gmail_address_cannot_register(): void
    {
        $response = $this->post('/register', $this->data('juan@gmail.com'));

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_school_address_can_register(): void
    {
        $response = $this->post('/register', $this->data('juan@gordoncollege.edu.ph'));

        $response->assertSessionHasNoErrors();
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'juan@gordoncollege.edu.ph']);
    }

    public function test_school_email_is_lowercased(): void
    {
        $this->post('/register', $this->data('Juan@GordonCollege.edu.ph'));

        $this->assertDatabaseHas('users', ['email' => 'juan@gordoncollege.edu.ph']);
    }

    public function test_new_user_must_verify_email(): void
    {
        $this->post('/register', $this->data('juan@gordoncollege.edu.ph'));

        $this->assertFalse(User::first()->hasVerifiedEmail());
        $this->get('/dashboard')->assertRedirect('/verify-email');
    }
}
