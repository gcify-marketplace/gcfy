<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(LookupSeeder::class);

        // Demo accounts (one per role) used by the frontend team's dev tools and tests.
        // Their role comes from the demo email map in App\Models\User.
        $demoAccounts = [
            'buyer@test.com' => ['Buyer', 'User'],
            'seller@test.com' => ['Seller', 'User'],
            'vendor@test.com' => ['Vendor', 'User'],
            'admin@test.com' => ['Admin', 'User'],
            'developer@test.com' => ['Developer', 'User'],
        ];

        foreach ($demoAccounts as $email => [$first, $last]) {
            User::factory()->create([
                'first_name' => $first,
                'last_name' => $last,
                'email' => $email,
            ]);
        }

        User::factory()->create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test.user@gordoncollege.edu.ph',
            'campus_id' => 1,
            'department_id' => 1,
        ]);
    }
}
