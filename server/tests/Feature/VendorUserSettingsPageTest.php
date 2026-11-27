<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorUserSettingsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_vendor_user_settings_page(): void
    {
        $this->get('/vendor/user-settings')->assertRedirect(route('login'));
    }

    public function test_verified_users_can_see_the_vendor_user_settings_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/vendor/user-settings');

        $response->assertOk();
        $response->assertSee('User Account Settings');
        $response->assertSee('Manage personal profile, security, and notifications.');
        $response->assertSee('Account Profile');
        $response->assertSee('Full Name');
        $response->assertSee('Account Email');
        $response->assertSee('Security & Password');
        $response->assertSee('webadmin@gordoncollege.edu.ph');
        $response->assertSee('Gordon College MIS office (3rd floor, Rm. 302)');
        $response->assertDontSee('Current Password');
        $response->assertDontSee('New Password');
        $response->assertDontSee('Confirm New Password');
        $response->assertSee('Notification Preferences');
        $response->assertSee('Email notifications for new customer orders');
        $response->assertSee('Email alert when stock level falls below low threshold');
        $response->assertSee('Save Account Settings');
        $response->assertSee('text-brand', false);
        $response->assertSee('_token', false);
        $response->assertSee('saveAccount', false);
        $response->assertSee('validEmail', false);
    }
}
