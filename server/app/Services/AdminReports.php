<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * The reports and KPI queries powering the Platform Administration dashboard (/admin).
 *
 * All SQL lives in one place: database/queries/admin_dashboard_queries.sql
 * (loaded via `-- @report <key>` and `-- @summary <key>` markers) so the file and
 * the live dashboard can never drift out of sync.
 *
 * Only portable ANSI SQL is used (no CONCAT, no IFNULL) so the same queries run on
 * MySQL 8 / TiDB Cloud and on the SQLite test database.
 */
class AdminReports
{
    /** Report key => [title shown on the dashboard]. SQL is loaded from admin_dashboard_queries.sql. */
    public const SQL = [
        'r1' => ['Top stores by sales'],
        'r2' => ['Store ratings'],
        'r3' => ['Orders by status'],
        'r4' => ['Low-stock listings'],
        'r5' => ['Seller balances'],
        'r6' => ['Recent orders'],
        'r7' => ['Users without a store'],
        'r8' => ['Store sales ranking & revenue share'],
        'r9' => ['Top-selling products per category'],
    ];

    /** Summary KPI keys loaded from `-- @summary <key>` markers in admin_dashboard_queries.sql. */
    private const SUMMARY_KEYS = [
        'users',
        'pending',
        'stores',
        'products',
        'orders',
        'open_orders',
        'sales',
        'fees',
        'open_returns',
        'open_tickets',
    ];

    /** @var array{report: array<string, string>, summary: array<string, string>}|null */
    private static ?array $queries = null;

    /** Runs one report and returns its rows. */
    public function run(string $key): array
    {
        return DB::select(self::query('report', $key));
    }

    /** All reports: key => ['title', 'rows']. */
    public function all(): array
    {
        $reports = [];

        foreach (self::SQL as $key => [$title]) {
            $reports[$key] = [
                'title' => $title,
                'rows' => $this->run($key),
            ];
        }

        return $reports;
    }

    /** The summary cards at the top of the dashboard (one small COUNT/SUM query each). */
    public function summary(): array
    {
        $summary = [];

        foreach (self::SUMMARY_KEYS as $key) {
            $summary[$key] = DB::selectOne(self::query('summary', $key))->value ?? 0;
        }

        return $summary;
    }

    private static function query(string $group, string $key): string
    {
        $all = self::loadQueries();

        if (! isset($all[$group][$key])) {
            throw new RuntimeException("Missing -- @{$group} {$key} query in database/queries/admin_dashboard_queries.sql.");
        }

        return $all[$group][$key];
    }

    /**
     * Parse database/queries/admin_dashboard_queries.sql once per process into
     * ['report' => [key => sql], 'summary' => [key => sql]].
     *
     * @return array{report: array<string, string>, summary: array<string, string>}
     */
    private static function loadQueries(): array
    {
        if (self::$queries !== null) {
            return self::$queries;
        }

        $path = base_path('../database/queries/admin_dashboard_queries.sql');
        if (! is_file($path)) {
            throw new RuntimeException("Admin dashboard query file not found at {$path}.");
        }

        $parsed = ['report' => [], 'summary' => []];
        $currentGroup = null;
        $currentKey = null;
        $buffer = [];

        $flush = static function () use (&$parsed, &$currentGroup, &$currentKey, &$buffer): void {
            if ($currentGroup === null || $currentKey === null) {
                return;
            }
            $sql = rtrim(trim(implode("\n", $buffer)), ';');
            if ($sql !== '') {
                $parsed[$currentGroup][$currentKey] = $sql;
            }
            $currentGroup = null;
            $currentKey = null;
            $buffer = [];
        };

        foreach (file($path, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
            if (preg_match('/^\s*--\s*@(report|summary)\s+([a-z0-9_]+)\s*$/i', $line, $m)) {
                $flush();
                $currentGroup = strtolower($m[1]);
                $currentKey = strtolower($m[2]);

                continue;
            }

            if ($currentKey === null) {
                continue;
            }

            if (preg_match('/^\s*--/', $line)) {
                if ($buffer !== []) {
                    $flush();
                }

                continue;
            }

            $buffer[] = $line;
        }

        $flush();

        return self::$queries = $parsed;
    }
}
