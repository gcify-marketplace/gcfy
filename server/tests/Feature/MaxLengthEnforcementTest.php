<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MaxLengthEnforcementTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_accepts_20_character_names_and_rejects_21_characters(): void
    {
        Notification::fake();

        $tooLong = $this->from('/register')->post('/register', [
            'first_name' => str_repeat('A', 21),
            'last_name' => str_repeat('B', 21),
            'user_type' => 'student',
            'email' => 'longname@gordoncollege.edu.ph',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $tooLong->assertRedirect('/register')
            ->assertSessionHasErrors([
                'first_name' => 'First name must not exceed 20 characters.',
                'last_name' => 'Last name must not exceed 20 characters.',
            ]);
        $this->assertGuest();

        $valid = $this->post('/register', [
            'first_name' => str_repeat('A', 20),
            'last_name' => str_repeat('B', 20),
            'user_type' => 'student',
            'email' => 'exact20@gordoncollege.edu.ph',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $valid->assertSessionHasNoErrors()
            ->assertRedirect(route('verification.notice', absolute: false));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'exact20@gordoncollege.edu.ph',
            'first_name' => str_repeat('A', 20),
            'last_name' => str_repeat('B', 20),
        ]);
    }

    public function test_profile_update_accepts_20_character_fields_and_rejects_21_characters(): void
    {
        $user = User::factory()->create();

        $tooLong = $this->actingAs($user)
            ->from('/profile')
            ->patch('/profile', [
                'first_name' => str_repeat('F', 21),
                'last_name' => str_repeat('L', 21),
                'username' => str_repeat('u', 21),
                'bio' => str_repeat('b', 21),
            ]);

        $tooLong->assertRedirect('/profile')
            ->assertSessionHasErrors([
                'first_name' => 'First name must not exceed 20 characters.',
                'last_name' => 'Last name must not exceed 20 characters.',
                'username' => 'Username must not exceed 20 characters.',
                'bio' => 'Bio must not exceed 20 characters.',
            ]);

        $valid = $this->actingAs($user)
            ->patch('/profile', [
                'first_name' => str_repeat('F', 20),
                'last_name' => str_repeat('L', 20),
                'username' => str_repeat('u', 20),
                'bio' => str_repeat('b', 20),
            ]);

        $valid->assertSessionHasNoErrors()
            ->assertRedirect('/profile?tab=settings');

        $user->refresh();
        $this->assertSame(str_repeat('F', 20), $user->first_name);
        $this->assertSame(str_repeat('L', 20), $user->last_name);
        $this->assertSame(str_repeat('u', 20), $user->username);
        $this->assertSame(str_repeat('b', 20), $user->bio);
    }

    public function test_products_search_query_is_clamped_to_20_characters(): void
    {
        $longQuery = '12345678901234567890EXTRA_CHARS';

        $response = $this->get('/products?q='.urlencode($longQuery));

        $response->assertOk()
            ->assertViewHas('search', '12345678901234567890');
    }
}
