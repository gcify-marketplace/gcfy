<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class StudentIdAutoExtractTest extends TestCase
{
    use RefreshDatabase;

    public function test_standard_registration_extracts_student_id_from_numeric_school_email(): void
    {
        Notification::fake();

        $this->post('/register', [
            'first_name' => 'Ana',
            'last_name' => 'Reyes',
            'user_type' => 'student',
            'email' => '202310123@gordoncollege.edu.ph',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        $user = User::where('email', '202310123@gordoncollege.edu.ph')->firstOrFail();
        $this->assertSame('202310123', $user->student_id_number);
    }

    public function test_non_numeric_school_and_vendor_emails_leave_student_id_null(): void
    {
        Notification::fake();

        $this->post('/register', [
            'first_name' => 'Prof',
            'last_name' => 'Santos',
            'user_type' => 'faculty',
            'email' => 'faculty.name@gordoncollege.edu.ph',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        auth()->logout();

        $this->post('/register', [
            'first_name' => 'Campus',
            'last_name' => 'Prints',
            'user_type' => 'vendor',
            'email' => 'campusprints@gmail.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        $this->assertNull(User::where('email', 'faculty.name@gordoncollege.edu.ph')->firstOrFail()->student_id_number);
        $this->assertNull(User::where('email', 'campusprints@gmail.com')->firstOrFail()->student_id_number);
    }

    public function test_standard_login_backfills_missing_student_id_from_school_email(): void
    {
        $user = User::factory()->create([
            'email' => '202410555@gordoncollege.edu.ph',
            'student_id_number' => null,
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasNoErrors();

        $this->assertSame('202410555', $user->fresh()->student_id_number);
    }

    public function test_google_oauth_signup_and_login_populate_student_id(): void
    {
        $this->app['env'] = 'local';
        config(['services.google.client_id' => '', 'services.google.client_secret' => '']);

        $this->withSession(['_token' => 'test-token'])
            ->post(route('auth.google.dev-complete'), [
                '_token' => 'test-token',
                'email' => '202510888@gordoncollege.edu.ph',
                'first_name' => 'Carlo',
                'last_name' => 'Mendoza',
            ])->assertRedirect(route('home', absolute: false));

        $created = User::where('email', '202510888@gordoncollege.edu.ph')->firstOrFail();
        $this->assertSame('202510888', $created->student_id_number);

        auth()->logout();

        // Existing user with null student_id_number gets backfilled on Google sign-in.
        $existing = User::factory()->create([
            'email' => '202510999@gordoncollege.edu.ph',
            'student_id_number' => null,
        ]);

        $this->withSession(['_token' => 'test-token'])
            ->post(route('auth.google.dev-complete'), [
                '_token' => 'test-token',
                'email' => $existing->email,
            ])->assertRedirect(route('home', absolute: false));

        $this->assertSame('202510999', $existing->fresh()->student_id_number);
    }

    public function test_profile_update_cannot_overwrite_student_id_number(): void
    {
        $user = User::factory()->create([
            'email' => '202310123@gordoncollege.edu.ph',
            'student_id_number' => '202310123',
        ]);

        $this->actingAs($user)
            ->patch('/profile', [
                'student_id_number' => '999999999',
                'bio' => 'BSCS student',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile?tab=settings');

        $fresh = $user->fresh();
        $this->assertSame('202310123', $fresh->student_id_number);
        $this->assertSame('BSCS student', $fresh->bio);

        $this->actingAs($fresh)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Automatically fetched from your Gordon College email and cannot be changed.');
    }
}
