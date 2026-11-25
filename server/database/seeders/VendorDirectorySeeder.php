<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Store;
use App\Models\StoreContact;
use App\Models\StoreImage;
use App\Models\User;
use App\Models\VendorProfile;
use App\Models\VendorType;
use App\Services\ListingService;
use Illuminate\Database\Seeder;

// The vendor directory's partner vendors as real rows (was app/Support/Mock/MockVendors.php).
// Data: database/seeders/data/vendor_directory.php. Stores get ids 7+ (after CatalogSeeder's 6),
// products keep their old ids (101, 102, ...) so existing links still work.
class VendorDirectorySeeder extends Seeder
{
    private const FIRST_STORE_ID = 7;

    /** Frontend category label => categories.name */
    private const CATEGORY = [
        'Digital Services' => 'Digital Services',
        'School Uniform' => 'School Uniform',
        'Tech Products' => 'Tech Items',
        'School Supplies' => 'School Supplies',
        'School Books' => 'School Books',
    ];

    /** Mock meet-up place => campus_safe_zones.safe_zone_id (1 = Main campus, 3 = Annex). */
    private const ZONE = [
        'Gordon College Main Campus' => 1,
        'Gordon College Annex Building Entrance' => 3,
    ];

    public function run(): void
    {
        $data = require database_path('seeders/data/vendor_directory.php');
        $storeIdFor = [];

        foreach ($data['vendors'] as $i => $v) {
            $storeId = self::FIRST_STORE_ID + $i;
            $storeIdFor[$v['mock_id']] = $storeId;
            $contacts = $v['contacts'];

            // The first directory vendor belongs to the vendor@test.com demo account (the "Your store" view).
            $owner = ($i === 0 ? User::where('email', 'vendor@test.com')->first() : null)
                ?? User::factory()->create([
                    'first_name' => strtok($contacts[0]['name'], ' '),
                    'last_name' => trim(substr($contacts[0]['name'], strlen(strtok($contacts[0]['name'], ' ')))) ?: 'Vendor',
                    'email' => $contacts[0]['email'] ?? 'vendor'.$storeId.'@vendors.gcfy.test',
                    'user_type' => 'vendor',
                    'campus_id' => 1,
                ]);
            $owner->forceFill(['user_type' => 'vendor', 'status' => 'active'])->save();

            $type = VendorType::firstOrCreate(['name' => $v['category']]);

            Store::forceCreate([
                'store_id' => $storeId,
                'owner_user_id' => $owner->user_id,
                'store_name' => $v['name'],
                'description' => $v['description'],
                'default_meetup_zone_id' => self::ZONE[$v['meetup_location']] ?? null,
            ]);

            VendorProfile::forceCreate([
                'store_id' => $storeId,
                'company_name' => $v['name'],
                'business_address' => $v['address'],
                'vendor_type_id' => $type->vendor_type_id,
            ]);

            $images = [['logo', $v['logo']], ['banner', $v['banner']]];
            foreach ($v['showcase'] as $path) {
                $images[] = ['showcase', $path];
            }
            foreach ($images as $order => [$kind, $path]) {
                StoreImage::create(['store_id' => $storeId, 'image_type' => $kind, 'path' => $path, 'sort_order' => $order]);
            }

            foreach ($contacts as $contact) {
                StoreContact::create(['store_id' => $storeId, 'contact_type' => 'phone', 'label' => $contact['name'], 'value' => $contact['phone']]);
            }
            if (! empty($contacts[0]['email'])) {
                StoreContact::create(['store_id' => $storeId, 'contact_type' => 'email', 'label' => $contacts[0]['name'], 'value' => $contacts[0]['email']]);
            }
        }

        $categoryIds = Category::pluck('category_id', 'name');

        foreach ($data['products'] as $p) {
            $category = self::CATEGORY[$p['category']] ?? 'School Supplies';
            $soldOut = $p['status'] === 'Sold Out';
            $zone = self::ZONE[$p['location']] ?? null;

            Product::forceCreate([
                'product_id' => $p['product_id'],
                'store_id' => $storeIdFor[$p['mock_vendor_id']],
                'category_id' => $categoryIds[$category],
                'name' => $p['name'],
                'description' => $p['description'],
                'price' => $p['price'],
                'product_type' => $category === 'Digital Services' ? 'service' : 'physical',
                // "Reserved" has no column yet: kept as 1 left in stock.
                'stock_count' => $soldOut ? 0 : ($p['status'] === 'Reserved' ? 1 : 15),
                'item_condition' => $p['condition'] ? ListingService::CONDITIONS[$p['condition']] : null,
                'course_code_tag' => $p['tag'],
                'campus_availability' => $zone === 3 ? 'annex' : 'main',
                'meetup_zone_id' => $zone,
                'status' => $soldOut ? 'sold' : 'active',
                'posted_at' => $p['created'].' 09:00:00',
            ]);

            ProductImage::create(['product_id' => $p['product_id'], 'path' => $p['image'], 'is_primary' => 1, 'sort_order' => 0]);
        }
    }
}
