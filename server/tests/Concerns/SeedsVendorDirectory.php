<?php

namespace Tests\Concerns;

use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\LookupSeeder;
use Database\Seeders\VendorDirectorySeeder;

/**
 * Seeds the catalog plus the vendor directory (VendorDirectorySeeder): partner-vendor stores 7..15,
 * products 101..602. The vendor@test.com demo account owns the first directory vendor, store 7
 * ("GC MarketPlace"), so $this->vendorAccount() gets the owner view there.
 */
trait SeedsVendorDirectory
{
    /** Store id of the first directory vendor (owned by vendor@test.com). */
    protected const OWN_VENDOR = 7;

    /** Store id of another directory vendor ("Gordon College Bookstore"). */
    protected const OTHER_VENDOR = 8;

    protected function setUpSeedsVendorDirectory(): void
    {
        $this->seed([LookupSeeder::class, CatalogSeeder::class]);
        User::factory()->create(['email' => 'vendor@test.com', 'user_type' => 'vendor']);
        $this->seed(VendorDirectorySeeder::class);
    }

    protected function vendorAccount(): User
    {
        return User::where('email', 'vendor@test.com')->firstOrFail();
    }
}
