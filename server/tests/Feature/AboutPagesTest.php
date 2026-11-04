<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutPagesTest extends TestCase
{
    public function test_about_pages_return_ok(): void
    {
        $routes = [
            'about', 'academic-integrity', 'blog',
            'about.legal', 'about.terms', 'about.privacy',
            'about.cookie-settings', 'about.cookie-statement', 'about.copyright',
        ];
        foreach ($routes as $name) {
            $this->get(route($name))->assertOk();
        }
    }
}
