<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

class CatalogPageTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    public function test_catalog_page_lists_products_from_the_database(): void
    {
        $this->get('/catalog')
            ->assertOk()
            ->assertSee('Catalog')
            ->assertSee('Buds 2 Pro TWS Bluetooth 5.4')
            ->assertSee('Tech Items');
    }
}
