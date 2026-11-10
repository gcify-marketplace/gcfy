<?php

namespace Database\Seeders;

use App\Models\Campus;
use App\Models\College;
use App\Models\Department;
use Illuminate\Database\Seeder;

// Lookup rows from the core draft's sample data (gcify_core_draft.sql, section 2).
// Parents first (colleges), then children (departments), or the FK check fails (error 1452).
class LookupSeeder extends Seeder
{
    public function run(): void
    {
        Campus::updateOrCreate(['campus_id' => 1], ['name' => 'Main']);
        Campus::updateOrCreate(['campus_id' => 2], ['name' => 'Annex']);

        College::updateOrCreate(['college_id' => 1], ['code' => 'CCS', 'name' => 'College of Computer Studies']);
        College::updateOrCreate(['college_id' => 2], ['code' => 'CBA', 'name' => 'College of Business and Accountancy']);

        Department::updateOrCreate(['department_id' => 1], ['college_id' => 1, 'name' => 'Information Technology']);
        Department::updateOrCreate(['department_id' => 2], ['college_id' => 2, 'name' => 'Accountancy']);
    }
}
