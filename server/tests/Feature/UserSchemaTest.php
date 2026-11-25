<?php

namespace Tests\Feature;

use App\Models\Campus;
use App\Models\College;
use App\Models\Department;
use App\Models\User;
use Database\Seeders\LookupSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_lookup_seeder_inserts_the_draft_sample_rows(): void
    {
        $this->seed(LookupSeeder::class);

        $this->assertSame(['Main', 'Annex'], Campus::orderBy('campus_id')->pluck('name')->all());
        $this->assertSame('CCS', College::find(1)->code);
        $this->assertSame('College of Computer Studies', Department::find(1)->college->name);
        $this->assertCount(5, College::find(2)->departments);
    }

    public function test_user_belongs_to_campus_and_department(): void
    {
        $this->seed(LookupSeeder::class);

        $user = User::factory()->create(['campus_id' => 2, 'department_id' => 1]);

        $this->assertSame('Annex', $user->campus->name);
        $this->assertSame('BS Information Technology (BSIT)', $user->department->name);
        $this->assertTrue(Campus::find(2)->users->contains($user));
    }

    public function test_department_needs_an_existing_college(): void
    {
        // Same idea as MySQL error 1452: a child row can't point to a missing parent.
        $this->expectException(QueryException::class);

        Department::create(['college_id' => 99, 'name' => 'Ghost Department']);
    }

    public function test_name_is_first_and_last_name(): void
    {
        $user = User::factory()->create(['first_name' => 'Ana', 'last_name' => 'Reyes']);

        $this->assertSame('Ana Reyes', $user->name);
    }

    public function test_role_comes_from_is_admin_and_user_type(): void
    {
        $student = User::factory()->create(['user_type' => 'student']);
        $vendor = User::factory()->create(['user_type' => 'vendor']);
        $admin = User::factory()->create();
        $admin->is_admin = 1;
        $admin->save();

        $this->assertSame('buyer', $student->role);
        $this->assertSame('vendor', $vendor->role);
        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertTrue($admin->fresh()->isAdmin());
    }

    public function test_new_users_get_draft_defaults(): void
    {
        $this->post('/register', [
            'first_name' => 'Ben',
            'last_name' => 'Santos',
            'user_type' => 'student',
            'email' => 'ben.santos@gordoncollege.edu.ph',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'ben.santos@gordoncollege.edu.ph')->firstOrFail();

        $this->assertSame('Ben', $user->first_name);
        $this->assertSame('Santos', $user->last_name);
        $this->assertSame(0, $user->is_admin);
        $this->assertSame('pending', $user->status);
    }

    public function test_registration_rejects_an_unknown_user_type(): void
    {
        $response = $this->post('/register', [
            'first_name' => 'Ben',
            'last_name' => 'Santos',
            'user_type' => 'superuser',
            'email' => 'ben.santos@gordoncollege.edu.ph',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('user_type');
        $this->assertGuest();
    }

    public function test_registration_cannot_make_someone_an_admin(): void
    {
        $this->post('/register', [
            'first_name' => 'Sneaky',
            'last_name' => 'Student',
            'user_type' => 'student',
            'email' => 'sneaky@gordoncollege.edu.ph',
            'password' => 'password',
            'password_confirmation' => 'password',
            'is_admin' => 1,
            'status' => 'active',
        ]);

        $user = User::where('email', 'sneaky@gordoncollege.edu.ph')->firstOrFail();

        $this->assertSame(0, $user->is_admin);
        $this->assertSame('pending', $user->status);
    }
}
