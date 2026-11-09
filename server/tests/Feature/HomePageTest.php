<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_loads_with_brand_and_alpine_toggle(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('text-brand', false);
        $response->assertSee('aria-label="Main navigation"', false);
    }
}
