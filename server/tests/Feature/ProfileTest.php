<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create([
            'first_name' => 'Original',
            'last_name' => 'Name',
        ]);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'email' => 'test@gordoncollege.edu.ph',
                'username' => 'orig_user',
                'bio' => 'Hello GCfy',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile?tab=settings');

        $user->refresh();

        $this->assertSame('Original Name', $user->name);
        $this->assertSame('test@gordoncollege.edu.ph', $user->email);
        $this->assertSame('orig_user', $user->username);
        $this->assertSame('Hello GCfy', $user->bio);
        $this->assertNull($user->email_verified_at);
    }

    public function test_first_name_and_last_name_cannot_be_changed_via_profile_update(): void
    {
        $user = User::factory()->create([
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
        ]);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'first_name' => 'Tampered',
                'last_name' => 'Name',
                'username' => 'juan_dc',
                'phone' => '0917 123 4567',
                'bio' => 'Campus seller',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile?tab=settings');

        $user->refresh();

        $this->assertSame('Juan', $user->first_name);
        $this->assertSame('Dela Cruz', $user->last_name);
        $this->assertSame('juan_dc', $user->username);
        $this->assertSame('0917 123 4567', $user->phone);
        $this->assertSame('Campus seller', $user->bio);
    }

    public function test_profile_email_cannot_be_changed_to_a_non_school_address(): void
    {
        $user = User::factory()->create();
        $originalEmail = $user->email;

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->patch('/profile', [
                'first_name' => 'Test',
                'last_name' => 'User',
                'email' => 'someone@gmail.com',
            ]);

        $response
            ->assertSessionHasErrors('email')
            ->assertRedirect('/profile');

        $this->assertSame($originalEmail, $user->refresh()->email);
    }

    public function test_users_table_uses_user_id_as_primary_key(): void
    {
        $user = User::factory()->create();

        $this->assertSame('user_id', $user->getKeyName());
        $this->assertNotNull($user->user_id);
        $this->assertTrue(User::find($user->user_id)->is($user));
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'first_name' => 'Test',
                'last_name' => 'User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile?tab=settings');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
