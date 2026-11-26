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
            ['Ana', 'Reyes', 'ana.reyes@gordoncollege.edu.ph', 'student', 1, 1],
            ['Ben', 'Santos', 'ben.santos@gordoncollege.edu.ph', 'student', 1, 1],
            ['Carla', 'Cruz', 'carla.cruz@gordoncollege.edu.ph', 'vendor', 1, null],
            ['Dan', 'Lim', 'dan.lim@gordoncollege.edu.ph', 'student', 1, 2],
        ];

        foreach ($draftUsers as [$first, $last, $email, $type, $campus, $department]) {
            User::factory()->create([
                'first_name' => $first,
                'last_name' => $last,
                'email' => $email,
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

        // Outside vendor with a non-school email, waiting for admin approval.
        User::factory()->create([
            'first_name' => 'Rizal', 'last_name' => 'Print', 'email' => 'rizalprint.demo@gmail.com',
            'user_type' => 'vendor', 'status' => 'pending',
        ]);

        // The mockup's sellers, stores and products (after the users they depend on).
        $this->call(CatalogSeeder::class);

        // Partner vendors for the vendor directory and their products (stores 7+, products 101+).
        $this->call(VendorDirectorySeeder::class);

        // Running promotions (the landing page Flash Deals).
        $this->call(PromotionSeeder::class);

        // Promo codes: GCFY10 (platform) and GCMARKET20 (vendor store 7).
        $this->call(VoucherSeeder::class);

        // Sample bell notifications for buyer@test.com.
        $this->call(NotificationSeeder::class);

        // Sample orders (every status), reviews and ledger rows.
        $this->call(OrderSeeder::class);

        // Student organizations, campus events, and college services.
        $this->call(OrganizationSeeder::class);
    }
}
