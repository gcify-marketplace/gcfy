<?php

namespace Tests\Unit;

use App\Console\Commands\CheckSchema;
use PHPUnit\Framework\TestCase;

// The comparison logic behind `php artisan gcfy:check-schema` (no database needed).
class CheckSchemaTest extends TestCase
{
    private function table(): array
    {
        return [
            'columns' => [
                'store_id' => ['type' => 'int', 'nullable' => false, 'default' => null],
                'store_name' => ['type' => 'varchar(150)', 'nullable' => false, 'default' => null],
                'status' => ['type' => 'varchar(20)', 'nullable' => false, 'default' => 'active'],
            ],
            'primary_key' => ['store_id'],
            'auto_increment' => ['store_id'],
            'unique' => ['owner_user_id'],
            'foreign_keys' => [
                'fk_stores_owner' => ['column' => 'owner_user_id', 'references' => 'users(user_id)', 'on_update' => 'CASCADE', 'on_delete' => 'RESTRICT'],
            ],
        ];
    }

    public function test_identical_tables_match(): void
    {
        $this->assertSame([], CheckSchema::compareTable($this->table(), $this->table()));
    }

    public function test_missing_table_is_reported(): void
    {
        $this->assertStringContainsString('table is missing', CheckSchema::compareTable($this->table(), null)[0]);
    }

    public function test_wrong_type_null_and_default_are_reported(): void
    {
        $actual = $this->table();
        $actual['columns']['store_name'] = ['type' => 'varchar(100)', 'nullable' => true, 'default' => null];
        $actual['columns']['status']['default'] = null;

        $problems = implode("\n", CheckSchema::compareTable($this->table(), $actual));

        $this->assertStringContainsString('expected type varchar(150), found varchar(100)', $problems);
        $this->assertStringContainsString('expected NOT NULL, found NULL', $problems);
        $this->assertStringContainsString('expected DEFAULT active, found (none)', $problems);
    }

    public function test_foreign_key_problems_are_reported(): void
    {
        $actual = $this->table();
        $actual['foreign_keys']['fk_stores_owner']['on_delete'] = 'CASCADE';
        $actual['unique'] = [];

        $problems = implode("\n", CheckSchema::compareTable($this->table(), $actual));

        $this->assertStringContainsString('expected on_delete RESTRICT, found CASCADE', $problems);
        $this->assertStringContainsString('UNIQUE missing on (owner_user_id)', $problems);
    }

    public function test_course_style_int_matches_laravel_unsigned_int(): void
    {
        $this->assertSame('int', CheckSchema::normalizeType('int(10) unsigned'));
        $this->assertSame('int', CheckSchema::normalizeType('INT'));
        $this->assertSame('decimal(10,2)', CheckSchema::normalizeType('decimal(10,2)'));
    }

    public function test_mysql_and_mariadb_defaults_compare_equal(): void
    {
        $this->assertSame('CURRENT_TIMESTAMP', CheckSchema::normalizeDefault('current_timestamp()'));
        $this->assertSame('CURRENT_TIMESTAMP', CheckSchema::normalizeDefault('CURRENT_TIMESTAMP'));
        $this->assertSame('active', CheckSchema::normalizeDefault("'active'"));
        $this->assertNull(CheckSchema::normalizeDefault('NULL'));
        $this->assertSame(CheckSchema::normalizeDefault('0.00'), CheckSchema::normalizeDefault('0'));
    }
}
