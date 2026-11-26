<?php

namespace Database\Seeders;

use App\Models\Campus;
use App\Models\CampusSafeZone;
use App\Models\Category;
use App\Models\College;
use App\Models\Department;
use App\Models\VendorType;
use Illuminate\Database\Seeder;

// Lookup rows from the core draft's sample data (database/schema/gcfy.sql, section 2).
// Parents first (colleges), then children (departments), or the FK check fails (error 1452).
class LookupSeeder extends Seeder
{
    public function run(): void
    {
        Campus::updateOrCreate(['campus_id' => 1], ['name' => 'Main']);
        Campus::updateOrCreate(['campus_id' => 2], ['name' => 'Annex']);

        // 8 Colleges & Academic Units
        College::updateOrCreate(['college_id' => 1], [
            'code' => 'CCS',
            'name' => 'College of Computer Studies',
            'description' => 'Center of excellence in computing, information technology, and multimedia education.',
        ]);
        College::updateOrCreate(['college_id' => 2], [
            'code' => 'CBA',
            'name' => 'College of Business and Accountancy',
            'description' => 'Center of excellence in business management, accountancy, and customs administration.',
        ]);
        College::updateOrCreate(['college_id' => 3], [
            'code' => 'CAHS',
            'name' => 'College of Allied Health Studies',
            'description' => 'Center of excellence in nursing, midwifery, and allied health sciences.',
        ]);
        College::updateOrCreate(['college_id' => 4], [
            'code' => 'CEAS',
            'name' => 'College of Education, Arts, and Sciences',
            'description' => 'Center of excellence in teacher education, communication, arts, mathematics, and natural sciences.',
        ]);
        College::updateOrCreate(['college_id' => 5], [
            'code' => 'CHTM',
            'name' => 'College of Hospitality and Tourism Management',
            'description' => 'Center of excellence in hospitality operations, culinary arts, and tourism management.',
        ]);
        College::updateOrCreate(['college_id' => 6], [
            'code' => 'IGS',
            'name' => 'Institute of Graduate Studies',
            'description' => 'Advanced academic, management, and research graduate programs.',
        ]);
        College::updateOrCreate(['college_id' => 7], [
            'code' => 'NSTP',
            'name' => 'National Service Training Program',
            'description' => 'Civic welfare, literacy training, and community engagement for students.',
        ]);
        College::updateOrCreate(['college_id' => 8], [
            'code' => 'ODL-VTE',
            'name' => 'Open and Distance Learning / Vocational and Technical Education',
            'description' => 'Flexible distance learning and technical-vocational skills development.',
        ]);

        // 28 Academic Departments & Degree Programs
        // College of Computer Studies (CCS - 1)
        Department::updateOrCreate(['department_id' => 1], ['college_id' => 1, 'name' => 'BS Information Technology (BSIT)']);
        Department::updateOrCreate(['department_id' => 3], ['college_id' => 1, 'name' => 'BS Computer Science (BSCS)']);
        Department::updateOrCreate(['department_id' => 4], ['college_id' => 1, 'name' => 'BS Entertainment and Multimedia Computing (BSEMC)']);

        // College of Business and Accountancy (CBA - 2)
        Department::updateOrCreate(['department_id' => 2], ['college_id' => 2, 'name' => 'BS Accountancy']);
        Department::updateOrCreate(['department_id' => 5], ['college_id' => 2, 'name' => 'BS Customs Administration']);
        Department::updateOrCreate(['department_id' => 6], ['college_id' => 2, 'name' => 'BSBA – Financial Management']);
        Department::updateOrCreate(['department_id' => 7], ['college_id' => 2, 'name' => 'BSBA – Human Resource Management']);
        Department::updateOrCreate(['department_id' => 8], ['college_id' => 2, 'name' => 'BSBA – Marketing Management']);

        // College of Allied Health Studies (CAHS - 3)
        Department::updateOrCreate(['department_id' => 9], ['college_id' => 3, 'name' => 'BS Nursing']);
        Department::updateOrCreate(['department_id' => 10], ['college_id' => 3, 'name' => 'BS Midwifery']);

        // College of Education, Arts, and Sciences (CEAS - 4)
        Department::updateOrCreate(['department_id' => 11], ['college_id' => 4, 'name' => 'BA Communication']);
        Department::updateOrCreate(['department_id' => 12], ['college_id' => 4, 'name' => 'Bachelor of Culture and Arts Education']);
        Department::updateOrCreate(['department_id' => 13], ['college_id' => 4, 'name' => 'Bachelor of Early Childhood Education']);
        Department::updateOrCreate(['department_id' => 14], ['college_id' => 4, 'name' => 'Bachelor of Elementary Education']);
        Department::updateOrCreate(['department_id' => 15], ['college_id' => 4, 'name' => 'Bachelor of Physical Education']);
        Department::updateOrCreate(['department_id' => 16], ['college_id' => 4, 'name' => 'BSEd – English']);
        Department::updateOrCreate(['department_id' => 17], ['college_id' => 4, 'name' => 'BSEd – Filipino']);
        Department::updateOrCreate(['department_id' => 18], ['college_id' => 4, 'name' => 'BSEd – Mathematics']);
        Department::updateOrCreate(['department_id' => 19], ['college_id' => 4, 'name' => 'BSEd – Science']);
        Department::updateOrCreate(['department_id' => 20], ['college_id' => 4, 'name' => 'BSEd – Social Studies']);

        // College of Hospitality and Tourism Management (CHTM - 5)
        Department::updateOrCreate(['department_id' => 21], ['college_id' => 5, 'name' => 'BS Hospitality Management (BSHM)']);
        Department::updateOrCreate(['department_id' => 22], ['college_id' => 5, 'name' => 'BS Tourism Management (BSTM)']);

        // Institute of Graduate Studies (IGS - 6)
        Department::updateOrCreate(['department_id' => 23], ['college_id' => 6, 'name' => 'MA Education']);
        Department::updateOrCreate(['department_id' => 24], ['college_id' => 6, 'name' => 'MA Nursing']);
        Department::updateOrCreate(['department_id' => 25], ['college_id' => 6, 'name' => 'Master in Business Management']);
        Department::updateOrCreate(['department_id' => 26], ['college_id' => 6, 'name' => 'Master in Public Administration']);

        // Other Academic Units
        Department::updateOrCreate(['department_id' => 27], ['college_id' => 7, 'name' => 'National Service Training Program (NSTP)']);
        Department::updateOrCreate(['department_id' => 28], ['college_id' => 8, 'name' => 'Open and Distance Learning / Vocational and Technical Education']);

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
