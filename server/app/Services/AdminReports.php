<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * The reports on the Platform Administration dashboard (R1–R7 of database/schema/gcfy.sql).
 *
 * Each report is a hand-written SQL query run with DB::select.
 * When Jarell's R1–R7 are final, his queries can be pasted into SQL below.
 *
 * Only portable SQL is used (no CONCAT, no IFNULL) so the same queries run on MySQL and on the
 * SQLite test database.
 */
class AdminReports
{
    /** Report key => [title shown on the dashboard, the query]. */
    public const SQL = [
        // R1: INNER JOIN, WHERE, GROUP BY, HAVING
        'r1' => [
            'Top stores by sales',
            'SELECT s.store_id, s.store_name, SUM(oi.quantity * oi.unit_price) AS total_sales
             FROM stores s
             INNER JOIN orders o       ON o.store_id = s.store_id
             INNER JOIN order_items oi ON oi.order_id = o.order_id
             WHERE o.status = \'completed\'
             GROUP BY s.store_id, s.store_name
             HAVING SUM(oi.quantity * oi.unit_price) >= 500
             ORDER BY total_sales DESC',
        ],
        // R2: LEFT JOIN, AVG, COUNT, ROUND (stores without reviews are kept)
        'r2' => [
            'Store ratings',
            'SELECT s.store_id, s.store_name, COUNT(r.review_id) AS reviews, ROUND(AVG(r.rating), 1) AS avg_rating
             FROM stores s
             LEFT JOIN reviews r ON r.store_id = s.store_id
             GROUP BY s.store_id, s.store_name
             ORDER BY avg_rating DESC, s.store_name',
        ],
        // R3: GROUP BY, COUNT
        'r3' => [
            'Orders by status',
            'SELECT status, COUNT(*) AS total
             FROM orders
             GROUP BY status
             ORDER BY total DESC',
        ],
        // R4: INNER JOIN, WHERE, ORDER BY
        'r4' => [
            'Low-stock listings',
            'SELECT p.product_id, p.name, s.store_name, p.stock_count AS stock, p.low_stock_threshold AS threshold
             FROM products p
             INNER JOIN stores s ON s.store_id = p.store_id
             WHERE p.status = \'active\' AND p.stock_count <= p.low_stock_threshold
             ORDER BY p.stock_count, p.name',
        ],
        // R5: INNER JOIN, SUM, GROUP BY
        'r5' => [
            'Seller balances',
            'SELECT s.store_id, s.store_name, COUNT(t.transaction_id) AS entries, SUM(t.amount) AS balance
             FROM stores s
             INNER JOIN store_transactions t ON t.store_id = s.store_id
             GROUP BY s.store_id, s.store_name
             ORDER BY balance DESC',
        ],
        // R6: INNER JOIN, SUM, GROUP BY
        'r6' => [
            'Recent orders',
            'SELECT o.order_id, o.order_number, o.status, SUM(oi.quantity * oi.unit_price) AS order_total
             FROM orders o
             INNER JOIN order_items oi ON oi.order_id = o.order_id
             GROUP BY o.order_id, o.order_number, o.status
             ORDER BY o.order_id DESC
             LIMIT 10',
        ],
        // R7: LEFT JOIN ... WHERE ... IS NULL
        'r7' => [
            'Users without a store',
            'SELECT u.user_id, u.first_name, u.last_name, u.email, u.user_type, u.status
             FROM users u
             LEFT JOIN stores s ON s.owner_user_id = u.user_id
             WHERE s.store_id IS NULL
             ORDER BY u.last_name, u.first_name',
        ],
        // R8: CTE + Window Functions (DENSE_RANK() OVER, SUM() OVER ())
        'r8' => [
            'Store sales ranking & revenue share',
            'WITH store_sales AS (
                 SELECT s.store_id, s.store_name, SUM(oi.quantity * oi.unit_price) AS total_sales
                 FROM stores s
                 INNER JOIN orders o       ON o.store_id = s.store_id
                 INNER JOIN order_items oi ON oi.order_id = o.order_id
                 WHERE o.status = \'completed\'
                 GROUP BY s.store_id, s.store_name
             )
             SELECT
                 DENSE_RANK() OVER (ORDER BY total_sales DESC) AS sales_rank,
                 store_id,
                 store_name,
                 total_sales,
                 ROUND(total_sales * 100.0 / SUM(total_sales) OVER (), 1) AS revenue_share_pct
             FROM store_sales
             ORDER BY sales_rank, store_name',
        ],
        // R9: CTE + Window Function (ROW_NUMBER() OVER (PARTITION BY ...))
        'r9' => [
            'Top-selling products per category',
            'WITH product_sales AS (
                 SELECT
                     c.name AS category,
                     p.product_id,
                     p.name AS product_name,
                     SUM(oi.quantity) AS units_sold,
                     SUM(oi.quantity * oi.unit_price) AS revenue
                 FROM products p
                 INNER JOIN categories c   ON c.category_id = p.category_id
                 INNER JOIN order_items oi ON oi.product_id = p.product_id
                 INNER JOIN orders o       ON o.order_id = oi.order_id
                 WHERE o.status = \'completed\'
                 GROUP BY c.name, p.product_id, p.name
             ),
             ranked_products AS (
                 SELECT
                     ROW_NUMBER() OVER (PARTITION BY category ORDER BY units_sold DESC, revenue DESC, product_id ASC) AS category_rank,
                     category,
                     product_id,
                     product_name,
                     units_sold,
                     revenue
                 FROM product_sales
             )
             SELECT category_rank, category, product_id, product_name, units_sold, revenue
             FROM ranked_products
             WHERE category_rank <= 3
             ORDER BY category, category_rank',
        ],
    ];

    /** Runs one report and returns its rows. */
    public function run(string $key): array
    {
        return DB::select(self::SQL[$key][1]);
    }

    /** All reports: key => ['title', 'sql', 'rows']. */
    public function all(): array
    {
        $reports = [];

        foreach (self::SQL as $key => [$title, $sql]) {
            $reports[$key] = [
                'title' => $title,
                'sql' => self::formatSql($sql),
                'rows' => $this->run($key),
            ];
        }

        return $reports;
    }

    /** Strip common leading indentation from multi-line SQL strings so wrapped code aligns flush-left. */
    private static function formatSql(string $sql): string
    {
        $lines = preg_split('/\R/', trim($sql)) ?: [];
        if (count($lines) <= 1) {
            return trim($sql);
        }

        $indents = [];
        foreach (array_slice($lines, 1) as $line) {
            if (trim($line) !== '' && preg_match('/^( +)/', $line, $m)) {
                $indents[] = strlen($m[1]);
            }
        }
        $minIndent = $indents === [] ? 0 : min($indents);

        $formatted = [ltrim($lines[0])];
        foreach (array_slice($lines, 1) as $line) {
            $formatted[] = $minIndent > 0 && str_starts_with($line, str_repeat(' ', $minIndent))
                ? substr($line, $minIndent)
                : ltrim($line);
        }

        return implode("\n", $formatted);
    }

    /** The summary cards at the top of the dashboard (one small COUNT/SUM query each). */
    public function summary(): array
    {
        $one = fn (string $sql) => DB::selectOne($sql)->value ?? 0;

        return [
            'users' => $one('SELECT COUNT(*) AS value FROM users'),
            'pending' => $one("SELECT COUNT(*) AS value FROM users WHERE status = 'pending'"),
            'stores' => $one('SELECT COUNT(*) AS value FROM stores'),
            'products' => $one("SELECT COUNT(*) AS value FROM products WHERE status = 'active'"),
            'orders' => $one('SELECT COUNT(*) AS value FROM orders'),
            'open_orders' => $one("SELECT COUNT(*) AS value FROM orders WHERE status IN ('to_pay', 'pending_meetup')"),
            'sales' => $one("SELECT COALESCE(SUM(oi.quantity * oi.unit_price), 0) AS value
                             FROM orders o INNER JOIN order_items oi ON oi.order_id = o.order_id
                             WHERE o.status = 'completed'"),
            // Platform fee earned (FeeService), minus fees given back on refunds.
            'fees' => $one("SELECT COALESCE(SUM(platform_fee_amount), 0) AS value FROM orders WHERE status = 'completed'"),
            'open_returns' => $one("SELECT COUNT(*) AS value FROM order_returns WHERE status IN ('requested', 'approved')"),
            'open_tickets' => $one("SELECT COUNT(*) AS value FROM support_tickets WHERE status = 'open'"),
        ];
    }
}
