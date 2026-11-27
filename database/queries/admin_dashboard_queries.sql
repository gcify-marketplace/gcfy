-- =====================================================================
-- GC Marketplace (GCfy) — Admin Dashboard Queries (/admin)
-- =====================================================================
-- Single source of truth for every KPI summary query and report query
-- (R1–R9) powering the Platform Administration dashboard (/admin).
--
-- Loaded at runtime by server/app/Services/AdminReports.php using the
-- `-- @summary <key>` and `-- @report <key>` markers below so this file
-- and the live dashboard can never drift out of sync.
--
-- Portability: Pure ANSI SQL (no MySQL-only CONCAT or IFNULL) so every
-- query runs identically on MySQL 8 / TiDB Cloud and SQLite.
-- =====================================================================


-- #####################################################################
-- PART 1: SUMMARY KPI & "NEEDS ATTENTION" QUERIES
-- #####################################################################

-- =====================================================================
-- KPI — Total Users
-- Dashboard area: Top KPI Strip (Users & Stores)
-- Purpose: Counts all registered user accounts on the platform.
-- SQL features: COUNT
-- =====================================================================
-- @summary users
SELECT COUNT(*) AS value
FROM users;

-- =====================================================================
-- KPI — Pending Account Approvals
-- Dashboard area: Needs Attention Action Bar (/admin/users?status=pending)
-- Purpose: Counts user and partner vendor accounts awaiting admin approval.
-- SQL features: COUNT, WHERE
-- =====================================================================
-- @summary pending
SELECT COUNT(*) AS value
FROM users
WHERE status = 'pending';

-- =====================================================================
-- KPI — Total Stores
-- Dashboard area: Top KPI Strip (Users & Stores)
-- Purpose: Counts all student seller and partner vendor stores.
-- SQL features: COUNT
-- =====================================================================
-- @summary stores
SELECT COUNT(*) AS value
FROM stores;

-- =====================================================================
-- KPI — Active Listings
-- Dashboard area: Top KPI Strip (Users & Stores)
-- Purpose: Counts active product listings currently available for sale.
-- SQL features: COUNT, WHERE
-- =====================================================================
-- @summary products
SELECT COUNT(*) AS value
FROM products
WHERE status = 'active';

-- =====================================================================
-- KPI — Total Orders
-- Dashboard area: Top KPI Strip (Orders)
-- Purpose: Counts all orders placed across the marketplace.
-- SQL features: COUNT
-- =====================================================================
-- @summary orders
SELECT COUNT(*) AS value
FROM orders;

-- =====================================================================
-- KPI — Open Orders
-- Dashboard area: Top KPI Strip (Orders)
-- Purpose: Counts orders that are still awaiting payment or campus meet-up.
-- SQL features: COUNT, WHERE IN
-- =====================================================================
-- @summary open_orders
SELECT COUNT(*) AS value
FROM orders
WHERE status IN ('to_pay', 'pending_meetup');

-- =====================================================================
-- KPI — Completed Sales (Gross Merchandise Value)
-- Dashboard area: Top KPI Strip (Completed Sales)
-- Purpose: Sums gross item revenue across all completed orders.
-- SQL features: INNER JOIN, WHERE, SUM, COALESCE
-- =====================================================================
-- @summary sales
SELECT COALESCE(SUM(oi.quantity * oi.unit_price), 0) AS value
FROM orders o
INNER JOIN order_items oi ON oi.order_id = o.order_id
WHERE o.status = 'completed';

-- =====================================================================
-- KPI — Platform Fees Earned
-- Dashboard area: Top KPI Strip (Platform Fees)
-- Purpose: Sums platform commission fees collected from completed orders.
-- SQL features: WHERE, SUM, COALESCE
-- =====================================================================
-- @summary fees
SELECT COALESCE(SUM(platform_fee_amount), 0) AS value
FROM orders
WHERE status = 'completed';

-- =====================================================================
-- KPI — Open Returns & Refunds
-- Dashboard area: Needs Attention Action Bar (/admin/returns)
-- Purpose: Counts return requests that are still requested or approved.
-- SQL features: COUNT, WHERE IN
-- =====================================================================
-- @summary open_returns
SELECT COUNT(*) AS value
FROM order_returns
WHERE status IN ('requested', 'approved');

-- =====================================================================
-- KPI — Open Support Tickets
-- Dashboard area: Needs Attention Action Bar (/admin/support)
-- Purpose: Counts customer support and suspension appeal tickets awaiting reply.
-- SQL features: COUNT, WHERE
-- =====================================================================
-- @summary open_tickets
SELECT COUNT(*) AS value
FROM support_tickets
WHERE status = 'open';


-- #####################################################################
-- PART 2: DASHBOARD REPORT QUERIES (R1–R9)
-- #####################################################################

-- =====================================================================
-- R1 — Top Stores by Sales
-- Dashboard tab: Sales & Analytics
-- Purpose: Lists stores with at least ₱500 in completed sales, highest first.
-- SQL features: INNER JOIN, WHERE, SUM, GROUP BY, HAVING, ORDER BY
-- =====================================================================
-- @report r1
SELECT s.store_id, s.store_name, SUM(oi.quantity * oi.unit_price) AS total_sales
FROM stores s
INNER JOIN orders o       ON o.store_id = s.store_id
INNER JOIN order_items oi ON oi.order_id = o.order_id
WHERE o.status = 'completed'
GROUP BY s.store_id, s.store_name
HAVING SUM(oi.quantity * oi.unit_price) >= 500
ORDER BY total_sales DESC;

-- =====================================================================
-- R2 — Store Ratings
-- Dashboard tab: Stores & Finance
-- Purpose: Shows each store's review count and rounded average rating, keeping stores with zero reviews.
-- SQL features: LEFT JOIN, COUNT, AVG, ROUND, GROUP BY, ORDER BY
-- =====================================================================
-- @report r2
SELECT s.store_id, s.store_name, COUNT(r.review_id) AS reviews, ROUND(AVG(r.rating), 1) AS avg_rating
FROM stores s
LEFT JOIN reviews r ON r.store_id = s.store_id
GROUP BY s.store_id, s.store_name
ORDER BY avg_rating DESC, s.store_name;

-- =====================================================================
-- R3 — Orders by Status
-- Dashboard tab: Orders & Inventory
-- Purpose: Breaks down total order counts across every order status.
-- SQL features: GROUP BY, COUNT, ORDER BY
-- =====================================================================
-- @report r3
SELECT status, COUNT(*) AS total
FROM orders
GROUP BY status
ORDER BY total DESC;

-- =====================================================================
-- R4 — Low-Stock Listings
-- Dashboard tab: Orders & Inventory
-- Purpose: Finds active listings whose stock count is at or below their low-stock threshold.
-- SQL features: INNER JOIN, WHERE, ORDER BY
-- =====================================================================
-- @report r4
SELECT p.product_id, p.name, s.store_name, p.stock_count AS stock, p.low_stock_threshold AS threshold
FROM products p
INNER JOIN stores s ON s.store_id = p.store_id
WHERE p.status = 'active' AND p.stock_count <= p.low_stock_threshold
ORDER BY p.stock_count, p.name;

-- =====================================================================
-- R5 — Seller Balances
-- Dashboard tab: Stores & Finance
-- Purpose: Aggregates transaction counts and current ledger balances per store.
-- SQL features: INNER JOIN, COUNT, SUM, GROUP BY, ORDER BY
-- =====================================================================
-- @report r5
SELECT s.store_id, s.store_name, COUNT(t.transaction_id) AS entries, SUM(t.amount) AS balance
FROM stores s
INNER JOIN store_transactions t ON t.store_id = s.store_id
GROUP BY s.store_id, s.store_name
ORDER BY balance DESC;

-- =====================================================================
-- R6 — Recent Orders
-- Dashboard tab: Orders & Inventory
-- Purpose: Displays the 10 most recent orders with their computed item totals.
-- SQL features: INNER JOIN, SUM, GROUP BY, ORDER BY, LIMIT
-- =====================================================================
-- @report r6
SELECT o.order_id, o.order_number, o.status, SUM(oi.quantity * oi.unit_price) AS order_total
FROM orders o
INNER JOIN order_items oi ON oi.order_id = o.order_id
GROUP BY o.order_id, o.order_number, o.status
ORDER BY o.order_id DESC
LIMIT 10;

-- =====================================================================
-- R7 — Users Without a Store
-- Dashboard tab: Users
-- Purpose: Lists registered users who do not currently own a store.
-- SQL features: LEFT JOIN, WHERE IS NULL, ORDER BY
-- =====================================================================
-- @report r7
SELECT u.user_id, u.first_name, u.last_name, u.email, u.user_type, u.status
FROM users u
LEFT JOIN stores s ON s.owner_user_id = u.user_id
WHERE s.store_id IS NULL
ORDER BY u.last_name, u.first_name;

-- =====================================================================
-- R8 — Store Sales Ranking & Revenue Share
-- Dashboard tab: Sales & Analytics
-- Purpose: Ranks stores by completed sales and shows each store's % share of platform revenue.
-- SQL features: CTE, INNER JOIN, WHERE, GROUP BY, DENSE_RANK() OVER, SUM() OVER (), ROUND
-- =====================================================================
-- @report r8
WITH store_sales AS (
    SELECT s.store_id, s.store_name, SUM(oi.quantity * oi.unit_price) AS total_sales
    FROM stores s
    INNER JOIN orders o       ON o.store_id = s.store_id
    INNER JOIN order_items oi ON oi.order_id = o.order_id
    WHERE o.status = 'completed'
    GROUP BY s.store_id, s.store_name
)
SELECT
    DENSE_RANK() OVER (ORDER BY total_sales DESC) AS sales_rank,
    store_id,
    store_name,
    total_sales,
    ROUND(total_sales * 100.0 / SUM(total_sales) OVER (), 1) AS revenue_share_pct
FROM store_sales
ORDER BY sales_rank, store_name;

-- =====================================================================
-- R9 — Top-Selling Products per Category
-- Dashboard tab: Sales & Analytics
-- Purpose: Ranks products within each category by completed units sold and keeps the top 3 per category.
-- SQL features: CTE, INNER JOIN, WHERE, GROUP BY, ROW_NUMBER() OVER (PARTITION BY ...)
-- =====================================================================
-- @report r9
WITH product_sales AS (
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
    WHERE o.status = 'completed'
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
ORDER BY category, category_rank;
