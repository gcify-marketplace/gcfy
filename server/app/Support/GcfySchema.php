<?php

namespace App\Support;

use RuntimeException;

/**
 * Jarell's hand-written SQL script (database/schema/gcfy.sql) is the website's database source.
 *
 * The website runs only the table definitions from that file:
 *   section 0 (DROP TABLE ... children first) and section 1 (CREATE TABLE ... parents first),
 *   i.e. everything between the line "USE gcfy;" and the line "-- 2. SAMPLE DATA ...".
 * Sections 2-5 (sample data, reports, UPDATE/DELETE demos, self-check) are for the database
 * subject only; the website seeds its own demo data (database/seeders).
 *
 * Contract for gcfy.sql: keep the "USE gcfy;" line and the "-- 2." section heading.
 */
class GcfySchema
{
    public static function path(): string
    {
        return base_path('../database/schema/gcfy.sql');
    }

    /** Sections 0 + 1 as text (no comments, no BOM). */
    public static function definitions(?string $sql = null): string
    {
        $sql ??= self::read();
        $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql);       // UTF-8 BOM some editors add
        $sql = str_replace("\r\n", "\n", $sql);

        if (! preg_match('/^\s*USE\s+gcfy\s*;\s*$/mi', $sql, $use, PREG_OFFSET_CAPTURE)) {
            throw new RuntimeException('gcfy.sql: the line "USE gcfy;" is missing (it marks where the table definitions start).');
        }
        $start = $use[0][1] + strlen($use[0][0]);

        // The first "-- 2. ..." heading AFTER "USE gcfy;" (the design notes above it may contain "2." too).
        if (! preg_match('/^--\s*2\.\s/m', $sql, $sample, PREG_OFFSET_CAPTURE, $start)) {
            throw new RuntimeException('gcfy.sql: the heading "-- 2. SAMPLE DATA" is missing (it marks where the table definitions end).');
        }
        $part = substr($sql, $start, $sample[0][1] - $start);

        // Remove comments: "-- ..." to the end of the line, and /* ... */ blocks.
        $part = preg_replace('#/\*.*?\*/#s', '', $part);
        $part = preg_replace('/--[^\n]*/', '', $part);

        return $part;
    }

    /** Every statement in sections 0 + 1, in file order. */
    public static function statements(?string $sql = null): array
    {
        return array_values(array_filter(
            array_map('trim', explode(';', self::definitions($sql))),
            fn ($s) => $s !== ''
        ));
    }

    /** Only the CREATE TABLE statements. */
    public static function creates(?string $sql = null): array
    {
        return array_values(array_filter(self::statements($sql), fn ($s) => preg_match('/^CREATE\s+TABLE/i', $s)));
    }

    /** Only the DROP TABLE statements (children first). */
    public static function drops(?string $sql = null): array
    {
        return array_values(array_filter(self::statements($sql), fn ($s) => preg_match('/^DROP\s+TABLE/i', $s)));
    }

    /** Table names in CREATE order. */
    public static function tables(?string $sql = null): array
    {
        return array_map(function ($s) {
            preg_match('/^CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?(\w+)`?/i', $s, $m);

            return $m[1];
        }, self::creates($sql));
    }

    private static function read(): string
    {
        $path = self::path();
        if (! is_file($path)) {
            throw new RuntimeException("Jarell's SQL script is missing: {$path}");
        }

        return file_get_contents($path);
    }
}
