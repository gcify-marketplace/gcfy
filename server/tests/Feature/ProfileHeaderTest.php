<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Profile header: banner color (user_preferences.banner_color) and photo (users.profile_photo_path).
class ProfileHeaderTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    public function test_banner_color_is_saved_and_shown(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/profile/update-banner', ['banner_color' => '#0B5D34'])->assertOk();
        $this->assertDatabaseHas('user_preferences', ['user_id' => $user->user_id, 'banner_color' => '#0B5D34']);

        $this->actingAs($user)->postJson('/profile/update-banner', ['banner_color' => '#123456'])->assertOk();
        $this->assertDatabaseCount('user_preferences', 1);

        $this->actingAs($user)->get('/profile')->assertSee('background-color: #123456', false);
        $this->actingAs($user)->postJson('/profile/update-banner', ['banner_color' => 'red; x'])->assertUnprocessable();
    }

    public function test_avatar_is_stored_and_old_one_removed(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/profile/update-avatar', ['avatar' => UploadedFile::fake()->image('me.png')], ['Accept' => 'application/json'])->assertOk();
        $first = $user->fresh()->profile_photo_path;
        Storage::disk('public')->assertExists($first);

        $this->actingAs($user)->post('/profile/update-avatar', ['avatar' => UploadedFile::fake()->image('me2.jpg')], ['Accept' => 'application/json'])->assertOk();
        Storage::disk('public')->assertMissing($first);
        $this->assertNotSame($first, $user->fresh()->profile_photo_path);

        $this->actingAs($user)->get('/profile')->assertSee('storage/'.$user->fresh()->profile_photo_path, false);
    }

    public function test_avatar_must_be_an_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create())
            ->post('/profile/update-avatar', ['avatar' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')], ['Accept' => 'application/json'])
            ->assertUnprocessable();
    }

    public function test_seller_profile_shows_owner_photo_and_banner(): void
    {
        Storage::fake('public');
        $owner = $this->storeOwner(1);
        $this->actingAs($owner)->postJson('/profile/update-banner', ['banner_color' => '#ABCDEF']);
        $this->actingAs($owner)->post('/profile/update-avatar', ['avatar' => UploadedFile::fake()->image('a.png')], ['Accept' => 'application/json']);

        $this->get('/u/1')->assertOk()->assertSee('background-color: #ABCDEF', false)->assertSee('storage/avatars/', false);
    }
}
