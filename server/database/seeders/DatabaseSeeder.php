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
        // Demo accounts (one per role). Roles come from the demo email -> role map in App\Models\User.
        // The admin demo account was retired; admin behaviour is previewable via the developer switcher (?as=admin).
        $demoAccounts = [
            'buyer@test.com' => 'Buyer User',
            'seller@test.com' => 'Seller User',
            'vendor@test.com' => 'Vendor User',
            'admin@test.com' => 'Admin User',
            'developer@test.com' => 'Developer User',
        ];

        foreach ($demoAccounts as $email => $name) {
            User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password', 'email_verified_at' => now()],
            );
        }

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
