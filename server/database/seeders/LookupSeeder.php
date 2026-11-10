<?php

namespace Database\Seeders;

use App\Models\Campus;
use App\Models\CampusSafeZone;
use App\Models\Category;
use App\Models\College;
use App\Models\Department;
use App\Models\VendorType;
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

        VendorType::updateOrCreate(['vendor_type_id' => 1], ['name' => 'Printing']);
        VendorType::updateOrCreate(['vendor_type_id' => 2], ['name' => 'Food']);
        VendorType::updateOrCreate(['vendor_type_id' => 3], ['name' => 'Retail']);

        // Category names match the ones the frontend already shows.
        Category::updateOrCreate(['category_id' => 1], ['name' => 'Tech Items', 'kind' => 'merchandise']);
        Category::updateOrCreate(['category_id' => 2], ['name' => 'School Supplies', 'kind' => 'essential']);
        Category::updateOrCreate(['category_id' => 3], ['name' => 'School Uniform', 'kind' => 'merchandise']);
        Category::updateOrCreate(['category_id' => 4], ['name' => 'School Books', 'kind' => 'merchandise']);
        // Offered by the listing form (e.g. printing, layout, tutoring).
        Category::updateOrCreate(['category_id' => 5], ['name' => 'Digital Services', 'kind' => 'service']);

        CampusSafeZone::updateOrCreate(['safe_zone_id' => 1], ['campus_id' => 1, 'name' => 'Library Lobby']);
        CampusSafeZone::updateOrCreate(['safe_zone_id' => 2], ['campus_id' => 1, 'name' => 'Student Center']);
        CampusSafeZone::updateOrCreate(['safe_zone_id' => 3], ['campus_id' => 2, 'name' => 'Annex Guard House']);
    }
}
