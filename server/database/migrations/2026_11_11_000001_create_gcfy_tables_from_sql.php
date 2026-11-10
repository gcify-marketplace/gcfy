<?php

use App\Support\GcfySchema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The gcfy database comes from Jarell's hand-written SQL script: database/schema/gcfy.sql
 * (39 tables, 61 foreign keys, ON UPDATE CASCADE ON DELETE RESTRICT).
 *
 * This migration runs that file's sections 0 + 1 (DROP TABLE + CREATE TABLE) exactly as written.
 * To change a table: edit gcfy.sql (Jarell), then everyone runs  php artisan migrate:fresh --seed
 *
 * MySQL / MariaDB only (the tests use the gcfy_test database, see phpunit.xml).
 */
return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();
        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            throw new RuntimeException("The gcfy tables come from a MySQL script (database/schema/gcfy.sql); DB_CONNECTION is '{$driver}'. Use MySQL/MariaDB (XAMPP).");
        }

        foreach (GcfySchema::statements() as $statement) {
            DB::statement($statement);
        }
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        foreach (GcfySchema::drops() as $drop) {
            DB::statement($drop);
        }
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    }
};
