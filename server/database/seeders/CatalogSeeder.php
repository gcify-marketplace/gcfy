<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Store;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Database\Seeder;

// The mockup's sellers and products, now as real rows, so the pages look the same as before.
// Order matters (parents first): users -> stores -> vendor_profiles -> products -> product_images.
// store_id and product_id keep the mockup's numbers, so links like /products/1 still work.
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // [store_id, store name, owner first, owner last, email, user_type, department_id, vendor_type_id, description]
        $sellers = [
            [1, 'Daniel Nacionales', 'Daniel', 'Nacionales', 'daniel.nacionales@gordoncollege.edu.ph', 'student', 1, null, 'Computer Studies student selling quality gadgets and accessories.'],
            [2, 'EduStore Hub', 'EduStore', 'Hub', 'edustorehub@vendors.gcfy.test', 'vendor', null, 3, 'School supplies and calculators for every course.'],
            [3, 'Uniform Center', 'Uniform', 'Center', 'uniformcenter@vendors.gcfy.test', 'vendor', null, 3, 'Official uniforms, blazers and lab gowns, tailored on request.'],
            [4, 'Bookish Corner', 'Bookish', 'Corner', 'bookishcorner@vendors.gcfy.test', 'vendor', null, 3, 'New and second-hand textbooks for GC courses.'],
            [5, 'Gadget World', 'Gadget', 'World', 'gadgetworld@vendors.gcfy.test', 'vendor', null, 3, 'Everyday tech for students: mice, power banks and stands.'],
            [6, 'Campus Thrift', 'Campus', 'Thrift', 'campus.thrift@gordoncollege.edu.ph', 'student', 2, null, 'Pre-loved items from fellow students.'],
        ];

        foreach ($sellers as [$storeId, $storeName, $first, $last, $email, $type, $department, $vendorType, $description]) {
            $owner = User::factory()->create([
                'first_name' => $first,
                'last_name' => $last,
                'email' => $email,
                'user_type' => $type,
                'campus_id' => 1,
                'department_id' => $department,
            ]);

            Store::forceCreate([
                'store_id' => $storeId,
                'owner_user_id' => $owner->user_id,
                'store_name' => $storeName,
                'description' => $description,
                'default_meetup_zone_id' => 1,
            ]);

            if ($type === 'vendor') {
                VendorProfile::forceCreate([
                    'store_id' => $storeId,
                    'company_name' => $storeName,
                    'business_address' => 'Olongapo City',
                    'vendor_type_id' => $vendorType,
                ]);
            }
        }

        // [product_id, name, description, category name, price, item_condition, image path, stock, store_id, posted]
        $products = [
            [1, 'Buds 2 Pro TWS Bluetooth 5.4', 'Wireless Smart Earphone Touch Control Noise Reduction Wireless', 'Tech Items', 120, 'annotated_good', '/images/productList/product-card/buds.jpg', 10, 1, '2026-10-01'],
            [2, 'Premium Hardbound Notebook', 'A5 size, 160gsm ivory paper, perfect for journaling and sketching.', 'School Supplies', 45, 'like_new', '/images/productList/product-card/notebook.jpg', 10, 2, '2026-10-05'],
            [3, 'Official School Blazer', 'Tailored fit, breathable fabric, available in all standard sizes.', 'School Uniform', 850, 'annotated_good', '/images/productList/product-card/blazer.jpg', 10, 3, '2026-09-20'],
            [4, 'Advanced Organic Chemistry', 'Comprehensive textbook for undergraduate studies, 2024 edition.', 'School Books', 1200, 'annotated_good', '/images/productList/product-card/chemistry.jpg', 10, 4, '2026-10-10'],
            [5, 'Mechanical Pencil Set', 'Set of 3 professional pencils with replacement lead refills.', 'School Supplies', 25, 'brand_new', '/images/productList/product-card/pencil.jpg', 10, 2, '2026-10-12'],
            [6, 'Wireless Optical Mouse', 'Ergonomic design, 1600 DPI, compatible with Windows and MacOS.', 'Tech Items', 350, 'annotated_good', '/images/productList/product-card/mouse.jpg', 10, 5, '2026-09-15'],
            [7, 'White Laboratory Gown', 'High-quality cotton blend, knee-length, with two front pockets.', 'School Uniform', 450, 'brand_new', '/images/productList/product-card/gown.jpg', 10, 3, '2026-10-15'],
            [8, 'Calculus Early Transcendentals', 'Standard engineering textbook, includes online access code.', 'School Books', 1500, 'annotated_good', '/images/productList/product-card/calculus.jpg', 10, 4, '2026-08-01'],
            [9, 'Portable Power Bank 10k', 'Fast charging, dual USB ports, slim design for portability.', 'Tech Items', 600, 'brand_new', '/images/productList/product-card/powerbank.jpg', 10, 5, '2026-10-18'],
            [10, 'Scientific Calculator FX-991', 'Advanced functions for engineering and science students.', 'School Supplies', 1100, 'annotated_good', '/images/productList/product-card/calculator.jpg', 10, 2, '2026-10-19'],
            [11, 'Ergonomic Laptop Stand', 'Adjustable aluminum stand to prevent neck strain.', 'Tech Items', 750, 'brand_new', '/images/productList/product-card/stand.jpg', 10, 5, '2026-10-15'],
            [12, 'Architectural Drafting Set', 'Complete set including T-square, triangles, and compass.', 'School Supplies', 1800, 'annotated_good', '/images/productList/product-card/drafting.webp', 0, 2, '2026-10-10'],
        ];

        $categoryIds = [
            'Tech Items' => 1,
            'School Supplies' => 2,
            'School Uniform' => 3,
            'School Books' => 4,
        ];

        foreach ($products as [$id, $name, $description, $category, $price, $condition, $image, $stock, $storeId, $posted]) {
            Product::forceCreate([
                'product_id' => $id,
                'store_id' => $storeId,
                'category_id' => $categoryIds[$category],
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'stock_count' => $stock,
                'item_condition' => $condition,
                'meetup_zone_id' => 1,
                'posted_at' => $posted,
            ]);

            if ($image !== null) {
                ProductImage::create(['product_id' => $id, 'path' => $image, 'is_primary' => 1, 'sort_order' => 0]);
            }
        }
    }
}
