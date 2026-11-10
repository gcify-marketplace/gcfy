<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Compares the 18 core tables in the current database with the schema the website expects.
 *
 *   php artisan gcfy:check-schema             check (e.g. after running database/schema/gcfy.sql)
 *   php artisan gcfy:check-schema --snapshot  save the current database as the expected schema
 *
 * Used by Jarell to check his hand-written SQL script against the app. It compares columns
 * (type, NULL/NOT NULL, default), primary keys, UNIQUE columns and foreign keys
 * (name, column, referenced table/column, ON UPDATE / ON DELETE). MySQL / MariaDB only.
 */
class CheckSchema extends Command
{
    protected $signature = 'gcfy:check-schema {--snapshot : Save the current database as the expected schema}';

    protected $description = 'Compare the 18 core GCIFY tables with the schema the website expects';

    /** The 18 core tables of the design, parents first. */
    public const TABLES = [
        'campuses', 'colleges', 'departments', 'vendor_types', 'categories', 'campus_safe_zones',
        'users', 'stores', 'vendor_profiles', 'products', 'product_images', 'carts', 'cart_items',
        'orders', 'order_items', 'meetup_details', 'reviews', 'store_transactions',
    ];

    public static function snapshotPath(): string
    {
        return base_path('../database/schema/expected-schema.json');
    }

    public function handle(): int
    {
        if (! in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            $this->error('gcfy:check-schema only works on MySQL / MariaDB (your DB_CONNECTION is '.DB::connection()->getDriverName().').');

            return self::FAILURE;
        }

        $current = $this->readSchema();

        if ($this->option('snapshot')) {
            file_put_contents(self::snapshotPath(), json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n");
            $this->info('Saved the expected schema ('.count($current).' tables) to database/schema/expected-schema.json');

            return self::SUCCESS;
        }

        if (! is_file(self::snapshotPath())) {
            $this->error('database/schema/expected-schema.json is missing. Ask John to run: php artisan gcfy:check-schema --snapshot');

            return self::FAILURE;
        }

        $expected = json_decode(file_get_contents(self::snapshotPath()), true);
        $matching = 0;

        foreach (self::TABLES as $table) {
            $problems = self::compareTable($expected[$table] ?? null, $current[$table] ?? null);

            if ($problems === []) {
                $matching++;
                $this->line("  <fg=green>OK</>    {$table}");

                continue;
            }

            $this->line("  <fg=red>DIFF</>  {$table}");
            foreach ($problems as $problem) {
                $this->line("          - {$problem}");
            }
        }

        $this->newLine();
        $total = count(self::TABLES);

        if ($matching === $total) {
            $this->info("{$matching}/{$total} tables match the website's schema.");

            return self::SUCCESS;
        }

        $this->warn("{$matching}/{$total} tables match. Fix the DIFF lines above, run your script again, then re-check.");

        return self::FAILURE;
    }

    /** Reads columns, PK, UNIQUE columns and FKs of the 18 tables from information_schema. */
    private function readSchema(): array
    {
        $db = DB::connection()->getDatabaseName();
        $schema = [];

        foreach (self::TABLES as $table) {
            $columns = DB::select(
                'SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, COLUMN_KEY, EXTRA
                 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? ORDER BY ORDINAL_POSITION',
                [$db, $table]
            );

            if ($columns === []) {
                continue; // table missing
            }

            $unique = DB::select(
                'SELECT s.INDEX_NAME, GROUP_CONCAT(s.COLUMN_NAME ORDER BY s.SEQ_IN_INDEX) AS cols
                 FROM information_schema.STATISTICS s
                 WHERE s.TABLE_SCHEMA = ? AND s.TABLE_NAME = ? AND s.NON_UNIQUE = 0 AND s.INDEX_NAME <> \'PRIMARY\'
                 GROUP BY s.INDEX_NAME',
                [$db, $table]
            );

            $foreignKeys = DB::select(
                'SELECT k.CONSTRAINT_NAME, k.COLUMN_NAME, k.REFERENCED_TABLE_NAME, k.REFERENCED_COLUMN_NAME, r.UPDATE_RULE, r.DELETE_RULE
                 FROM information_schema.KEY_COLUMN_USAGE k
                 JOIN information_schema.REFERENTIAL_CONSTRAINTS r
                   ON r.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME = k.CONSTRAINT_NAME AND r.TABLE_NAME = k.TABLE_NAME
                 WHERE k.TABLE_SCHEMA = ? AND k.TABLE_NAME = ? AND k.REFERENCED_TABLE_NAME IS NOT NULL',
                [$db, $table]
            );

            $schema[$table] = [
                'columns' => collect($columns)->mapWithKeys(fn ($c) => [$c->COLUMN_NAME => [
                    'type' => self::normalizeType($c->COLUMN_TYPE),
                    'nullable' => $c->IS_NULLABLE === 'YES',
                    'default' => self::normalizeDefault($c->COLUMN_DEFAULT),
                ]])->all(),
                'primary_key' => collect($columns)->where('COLUMN_KEY', 'PRI')->pluck('COLUMN_NAME')->values()->all(),
                'auto_increment' => collect($columns)->filter(fn ($c) => str_contains($c->EXTRA, 'auto_increment'))->pluck('COLUMN_NAME')->values()->all(),
                'unique' => collect($unique)->pluck('cols')->sort()->values()->all(),
                'foreign_keys' => collect($foreignKeys)->mapWithKeys(fn ($f) => [$f->CONSTRAINT_NAME => [
                    'column' => $f->COLUMN_NAME,
                    'references' => $f->REFERENCED_TABLE_NAME.'('.$f->REFERENCED_COLUMN_NAME.')',
                    'on_update' => $f->UPDATE_RULE,
                    'on_delete' => $f->DELETE_RULE,
                ]])->sortKeys()->all(),
            ];
        }

        return $schema;
    }

    /**
     * List of human-readable differences (empty = the table matches).
     * Public and static so it can be unit-tested without a MySQL database.
     */
    public static function compareTable(?array $expected, ?array $actual): array
    {
        if ($expected === null) {
            return ['not in the expected schema (ask John to re-run --snapshot)'];
        }

        if ($actual === null) {
            return ['table is missing (CREATE TABLE not run, or a different name)'];
        }

        $problems = [];

        foreach ($expected['columns'] as $name => $want) {
            $have = $actual['columns'][$name] ?? null;

            if ($have === null) {
                $problems[] = "column `{$name}` is missing (expected {$want['type']})";

                continue;
            }

            if ($have['type'] !== $want['type']) {
                $problems[] = "column `{$name}`: expected type {$want['type']}, found {$have['type']}";
            }
            if ($have['nullable'] !== $want['nullable']) {
                $problems[] = "column `{$name}`: expected ".($want['nullable'] ? 'NULL' : 'NOT NULL').', found '.($have['nullable'] ? 'NULL' : 'NOT NULL');
            }
            if ($have['default'] !== $want['default']) {
                $problems[] = "column `{$name}`: expected DEFAULT ".($want['default'] ?? '(none)').', found '.($have['default'] ?? '(none)');
            }
        }

        foreach (array_diff(array_keys($actual['columns']), array_keys($expected['columns'])) as $extra) {
            $problems[] = "extra column `{$extra}` (not used by the website)";
        }

        if ($actual['primary_key'] !== $expected['primary_key']) {
            $problems[] = 'PRIMARY KEY: expected ('.implode(', ', $expected['primary_key']).'), found ('.implode(', ', $actual['primary_key']).')';
        }
        if ($actual['auto_increment'] !== $expected['auto_increment']) {
            $problems[] = 'AUTO_INCREMENT: expected on ('.implode(', ', $expected['auto_increment']).'), found on ('.implode(', ', $actual['auto_increment']).')';
        }

        foreach (array_diff($expected['unique'], $actual['unique']) as $cols) {
            $problems[] = "UNIQUE missing on ({$cols})";
        }
        foreach (array_diff($actual['unique'], $expected['unique']) as $cols) {
            $problems[] = "extra UNIQUE on ({$cols})";
        }

        foreach ($expected['foreign_keys'] as $name => $want) {
            $have = $actual['foreign_keys'][$name] ?? null;

            if ($have === null) {
                $problems[] = "FOREIGN KEY `{$name}` missing: ({$want['column']}) REFERENCES {$want['references']} ON UPDATE {$want['on_update']} ON DELETE {$want['on_delete']}";

                continue;
            }

            foreach (['column', 'references', 'on_update', 'on_delete'] as $part) {
                if ($have[$part] !== $want[$part]) {
                    $problems[] = "FOREIGN KEY `{$name}`: expected {$part} {$want[$part]}, found {$have[$part]}";
                }
            }
        }

        foreach (array_diff(array_keys($actual['foreign_keys']), array_keys($expected['foreign_keys'])) as $extra) {
            $problems[] = "extra FOREIGN KEY `{$extra}`";
        }

        return $problems;
    }

    /**
     * "int(10) unsigned" and "INT" are treated the same (the course writes plain INT;
     * signed vs unsigned doesn't matter as long as each FK matches its PK, which MySQL checks itself).
     */
    public static function normalizeType(string $type): string
    {
        $type = strtolower(trim($type));
        $type = preg_replace('/\s+unsigned$/', '', $type);
        $type = preg_replace('/^(tinyint|smallint|mediumint|int|bigint)\(\d+\)/', '$1', $type);

        return $type;
    }

    /** MariaDB writes defaults as 'active' / current_timestamp() / NULL; MySQL as active / CURRENT_TIMESTAMP / null. */
    public static function normalizeDefault(?string $default): ?string
    {
        if ($default === null || strtoupper($default) === 'NULL') {
            return null;
        }

        $default = trim($default, "'");

        if (preg_match('/^current_timestamp(\(\))?$/i', $default)) {
            return 'CURRENT_TIMESTAMP';
        }

        // 0 and 0.00 are the same default for DECIMAL columns.
        if (is_numeric($default)) {
            return rtrim(rtrim(number_format((float) $default, 2, '.', ''), '0'), '.') ?: '0';
        }

        return $default;
    }
}
