<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Safety check BEFORE Laravel starts (RefreshDatabase wipes the database during parent::setUp()):
     *  - phpunit.xml must point DB_DATABASE at a *_test database (gcfy_test), never the real gcfy;
     *  - a cached config (`php artisan config:cache`) would ignore phpunit.xml, so it is refused too.
     */
    protected function setUp(): void
    {
        $database = (string) ($_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE'));

        if (! str_ends_with($database, '_test')) {
            throw new RuntimeException("Tests refused to run on the database '{$database}'. They must use gcfy_test (see phpunit.xml).");
        }
        if (is_file(__DIR__.'/../bootstrap/cache/config.php')) {
            throw new RuntimeException('Tests refused to run with a cached config (it could point at the real database). Run: php artisan config:clear');
        }

        parent::setUp();
    }
}
