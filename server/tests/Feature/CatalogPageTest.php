<?php

namespace Tests\Feature;

use Tests\TestCase;

class CatalogPageTest extends TestCase
{
    public function test_catalog_page_shows_sample_listings(): void
    {
        $this->get('/catalog')
            ->assertOk()
            ->assertSee('Catalog')
            ->assertSee('Arduino Starter Kit');
    }
}
