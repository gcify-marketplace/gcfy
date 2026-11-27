<?php

namespace App\Console\Commands;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Deployment helper (Railway pre-deploy): loads the demo data only into an EMPTY database,
 * so redeploying never duplicates or overwrites real data.
 */
class SeedIfEmpty extends Command
{
    protected $signature = 'gcfy:seed-if-empty';

    protected $description = 'Run the database seeders only when the users table is empty (safe on every deploy)';

    public function handle(): int
    {
        if (DB::table('users')->exists()) {
            $this->info('Users already exist: seeding skipped.');

            return self::SUCCESS;
        }

        $this->call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);
        $this->info('Demo data loaded.');

        return self::SUCCESS;
    }
}
