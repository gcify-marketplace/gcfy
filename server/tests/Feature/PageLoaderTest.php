<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageLoaderTest extends TestCase
{
    public function test_page_loader_markup_appears_exactly_once(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), 'id="page-loader"'));
    }

    public function test_cover_guard_head_script_appears_exactly_once(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), 'id="gcfy-cover-guard"'));
    }
}
