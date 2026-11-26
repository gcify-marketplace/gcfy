<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\OrganizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

class OrgCustomizeTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    // Organization pages read the organizations tables (OrganizationRepository); stores 1 and 2 are org shops.
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(OrganizationSeeder::class);
    }

    private function actingAdmin()
    {
        return User::factory()->create(['email' => 'admin@test.com']);
    }

    public function test_guest_put_redirected_to_login(): void
    {
        $this->put('/organizations/ccssc')->assertRedirect(route('login'));
    }

    public function test_user_put_forbidden(): void
    {
        $user = User::factory()->create(['email' => 'buyer@test.com']);
        $this->actingAs($user)->put('/organizations/ccssc')->assertForbidden();
    }

    public function test_vendor_put_forbidden(): void
    {
        $user = User::factory()->create(['email' => 'vendor@test.com']);
        $this->actingAs($user)->put('/organizations/ccssc')->assertForbidden();
    }

    public function test_admin_put_valid_redirects_with_success(): void
    {
        $admin = $this->actingAdmin();
        $response = $this->actingAs($admin)->put('/organizations/ccssc', [
            'name' => 'Updated Name',
            'description' => 'Updated description',
            'adviser' => 'Adviser Name',
            'member_count' => 42,
        ]);
        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_developer_put_valid_redirects_with_success(): void
    {
        $dev = User::factory()->create(['email' => 'developer@test.com']);
        $response = $this->actingAs($dev)->put('/organizations/ccssc', [
            'name' => 'Dev Updated Name',
            'description' => 'Dev description',
            'adviser' => 'Dev Adviser',
            'member_count' => 7,
        ]);
        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_admin_put_php_file_renamed_to_jpg_fails_validation(): void
    {
        $admin = $this->actingAdmin();
        $file = UploadedFile::fake()->create('evil.jpg', 10, 'application/x-httpd-php');
        $response = $this->actingAs($admin)->put('/organizations/ccssc', [
            'name' => 'Bad Upload',
            'member_count' => 1,
            'cover' => $file,
        ]);
        $response->assertSessionHasErrors('cover');
    }

    public function test_vendor_page_html_does_not_contain_modal_markup(): void
    {
        $vendor = User::factory()->create(['email' => 'vendor@test.com']);
        $response = $this->actingAs($vendor)->get('/organizations/ccssc');
        $response->assertOk();
        $response->assertDontSee('CUSTOMIZE ORGANIZATION');
    }
}
