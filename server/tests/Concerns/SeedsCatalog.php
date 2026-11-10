<?php

namespace Tests\Concerns;

use App\Models\Store;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\LookupSeeder;

/**
 * Seeds the mockup catalog (6 stores with fixed store_id 1..6, 12 products with fixed product_id 1..12)
 * into the empty test database. Laravel calls setUpSeedsCatalog() automatically after RefreshDatabase.
 *
 * User ids are NOT fixed on MySQL (a rolled-back test still uses up AUTO_INCREMENT numbers),
 * so find a seller through their store: $this->storeOwner(2).
 */
trait SeedsCatalog
{
    protected function setUpSeedsCatalog(): void
    {
        $this->seed([LookupSeeder::class, CatalogSeeder::class]);
    }

    /** The user who owns store $storeId (store 1 owns product 1, store 2 owns products 2 and 5, ...). */
    protected function storeOwner(int $storeId): User
    {
        return Store::findOrFail($storeId)->owner;
    }
}
