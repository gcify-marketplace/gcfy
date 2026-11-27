<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Agreed rule: students/faculty need the school email and become active after verifying it.
// Outside vendors may use any email but stay pending until an admin approves them.
class VendorRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function data(string $type, string $email): array
    {
        return [
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'user_type' => $type,
            'email' => $email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ];
    }

    public function test_vendor_can_register_with_any_email_and_starts_pending(): void
    {
        $this->post('/register', $this->data('vendor', 'rizalprint@gmail.com'))
            ->assertSessionHasNoErrors();

        $user = User::where('email', 'rizalprint@gmail.com')->firstOrFail();
        $this->assertSame('vendor', $user->user_type);
        $this->assertSame('pending', $user->status);
    }

    public function test_school_email_cannot_register_as_partner_vendor(): void
    {
        foreach (['202510123@gordoncollege.edu.ph', '202510999@GORDONCOLLEGE.EDU.PH'] as $email) {
            $this->from('/register')
                ->post('/register', $this->data('vendor', $email))
                ->assertRedirect('/register')
                ->assertSessionHasErrors([
                    'email' => 'Gordon College (@gordoncollege.edu.ph) accounts cannot register as a Partner Vendor. Please register as a Student or Faculty, or use a personal/business email.',
                ]);
        }

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_student_and_faculty_still_need_the_school_email(): void
    {
        foreach (['student', 'faculty'] as $type) {
            $this->post('/register', $this->data($type, "juan.{$type}@gmail.com"))
                ->assertSessionHasErrors('email');
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_verifying_email_does_not_activate_a_vendor(): void
    {
        $vendor = User::factory()->unverified()->create(['user_type' => 'vendor', 'status' => 'pending']);

        event(new Verified($vendor));

        $this->assertSame('pending', $vendor->fresh()->status);
    }

    public function test_verifying_email_activates_a_student(): void
    {
        $student = User::factory()->unverified()->create(['user_type' => 'student', 'status' => 'pending']);

        event(new Verified($student));

        $this->assertSame('active', $student->fresh()->status);
    }
}
