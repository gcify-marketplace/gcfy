<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_self_service_password_update_route_is_disabled(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->put('/password', [
                'current_password' => 'password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response->assertNotFound();
        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    public function test_profile_security_section_shows_mis_password_reset_instructions(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('webadmin@gordoncollege.edu.ph')
            ->assertSee('Gordon College MIS office (3rd floor, Rm. 302)')
            ->assertDontSee('Change Password');
    }
}
