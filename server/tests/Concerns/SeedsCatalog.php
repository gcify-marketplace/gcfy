<?php

namespace Tests\Concerns;

use Database\Seeders\CatalogSeeder;
use Database\Seeders\LookupSeeder;

/**
 * Seeds the mockup catalog (6 sellers, 12 products) into the empty test database.
 * Because nothing else is seeded first, the store owners get user_id 1..6 in the
 * same order as the old mock sellers, so "user 1 owns product 1" still holds.
 * Laravel calls setUpSeedsCatalog() automatically after RefreshDatabase.
 */
trait SeedsCatalog
{
    protected function setUpSeedsCatalog(): void
    {
        $this->seed([LookupSeeder::class, CatalogSeeder::class]);
    }
}
