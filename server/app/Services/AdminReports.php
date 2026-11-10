<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * The R1–R7 reports of the Platform Administration dashboard.
 *
 * Each report is a hand-written SQL query (same style as database/schema/gcfy.sql, section 3),
 * run with DB::select. The SQL text is also shown on the dashboard ("Show SQL").
 * When Jarell's R1–R7 are final, his queries can be pasted into SQL below.
 *
 * Only portable SQL is used (no CONCAT, no IFNULL) so the same queries run on MySQL and on the
 * SQLite test database.
 */
class AdminReports
{
    /** Report key => [title, what SQL features it shows, the query]. */
    public const SQL = [
        'r1' => [
            'Sales per store (completed orders, at least ₱500)',
            'INNER JOIN, WHERE, GROUP BY, HAVING',
            'SELECT s.store_id, s.store_name, SUM(oi.quantity * oi.unit_price) AS total_sales
FROM stores s
INNER JOIN orders o       ON o.store_id = s.store_id
INNER JOIN order_items oi ON oi.order_id = o.order_id
WHERE o.status = \'completed\'
GROUP BY s.store_id, s.store_name
HAVING SUM(oi.quantity * oi.unit_price) >= 500
ORDER BY total_sales DESC',
        ],
        'r2' => [
            'Average rating per store (including stores with no reviews)',
            'LEFT JOIN, AVG, COUNT, ROUND',
            'SELECT s.store_id, s.store_name, COUNT(r.review_id) AS review_count, ROUND(AVG(r.rating), 1) AS avg_rating
FROM stores s
LEFT JOIN reviews r ON r.store_id = s.store_id
GROUP BY s.store_id, s.store_name
ORDER BY avg_rating DESC, s.store_name',
        ],
        'r3' => [
            'Number of orders per status',
            'GROUP BY, COUNT',
            'SELECT status, COUNT(*) AS total
FROM orders
GROUP BY status
ORDER BY total DESC',
        ],
        'r4' => [
            'Low-stock products',
            'INNER JOIN, WHERE, ORDER BY',
            'SELECT p.product_id, p.name, s.store_name, p.stock_count, p.low_stock_threshold
FROM products p
INNER JOIN stores s ON s.store_id = p.store_id
WHERE p.status = \'active\' AND p.stock_count <= p.low_stock_threshold
ORDER BY p.stock_count, p.name',
        ],
        'r5' => [
            'Seller balance per store',
            'INNER JOIN, SUM, GROUP BY',
            'SELECT s.store_id, s.store_name, COUNT(t.transaction_id) AS entries, SUM(t.amount) AS balance
FROM stores s
INNER JOIN store_transactions t ON t.store_id = s.store_id
GROUP BY s.store_id, s.store_name
ORDER BY balance DESC',
        ],
        'r6' => [
            'Total of each order (latest 10)',
            'INNER JOIN, SUM, GROUP BY',
            'SELECT o.order_id, o.order_number, o.status, SUM(oi.quantity * oi.unit_price) AS order_total
FROM orders o
INNER JOIN order_items oi ON oi.order_id = o.order_id
GROUP BY o.order_id, o.order_number, o.status
ORDER BY o.order_id DESC
LIMIT 10',
        ],
        'r7' => [
            'Users who don\'t own a store',
            'LEFT JOIN ... WHERE ... IS NULL',
            'SELECT u.user_id, u.first_name, u.last_name, u.email, u.user_type, u.status
FROM users u
LEFT JOIN stores s ON s.owner_user_id = u.user_id
WHERE s.store_id IS NULL
ORDER BY u.last_name, u.first_name',
        ],
    ];

    /** Runs one report and returns its rows. */
    public function run(string $key): array
    {
        return DB::select(self::SQL[$key][2]);
    }

    /** All seven reports: key => ['title', 'features', 'sql', 'rows']. */
    public function all(): array
    {
        $reports = [];

        foreach (self::SQL as $key => [$title, $features, $sql]) {
            $reports[$key] = ['title' => $title, 'features' => $features, 'sql' => $sql, 'rows' => $this->run($key)];
        }

        return $reports;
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
        ];
    }
}
