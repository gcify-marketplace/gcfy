<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// Local sample data. Every account's password is "password" (from UserFactory).
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(LookupSeeder::class);

        // Platform admin (is_admin = 1), for testing the admin pages.
        User::factory()->create([
            'first_name' => 'Platform',
            'last_name' => 'Admin',
            'email' => 'admin@gordoncollege.edu.ph',
            'user_type' => 'faculty',
            'is_admin' => 1,
            'campus_id' => 1,
        ]);

        // The core draft's sample users (gcify_core_draft.sql, section 2).
        $draftUsers = [
            ['Ana', 'Reyes', 'ana.reyes', 'student', 1, 1],
            ['Ben', 'Santos', 'ben.santos', 'student', 1, 1],
            ['Carla', 'Cruz', 'carla.cruz', 'vendor', 1, null],
            ['Dan', 'Lim', 'dan.lim', 'student', 1, 2],
        ];

        foreach ($draftUsers as [$first, $last, $handle, $type, $campus, $department]) {
            User::factory()->create([
                'first_name' => $first,
                'last_name' => $last,
                'email' => "{$handle}@gordoncollege.edu.ph",
                'user_type' => $type,
                'campus_id' => $campus,
                'department_id' => $department,
            ]);
        }

        // One of each other status, so the admin page shows every case.
        User::factory()->unverified()->create([
            'first_name' => 'Pia', 'last_name' => 'Garcia', 'email' => 'pia.garcia@gordoncollege.edu.ph',
            'status' => 'pending', 'campus_id' => 2, 'department_id' => 2,
        ]);
        User::factory()->create([
            'first_name' => 'Rico', 'last_name' => 'Tan', 'email' => 'rico.tan@gordoncollege.edu.ph',
            'status' => 'suspended', 'campus_id' => 1, 'department_id' => 1,
        ]);
    }
}
