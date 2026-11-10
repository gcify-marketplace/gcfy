-- =====================================================================
-- GCIFY database (gcfy) - hand-written SQL script
-- Owner: Jarell (Fundamentals of Database Systems)
--
-- This script builds the same 18 tables the website uses, by hand, in the style taught in class:
--   x_id INT AUTO_INCREMENT PRIMARY KEY, inline UNIQUE, NOT NULL, DEFAULT,
--   CONSTRAINT fk_x FOREIGN KEY (c) REFERENCES t (pk) ON UPDATE CASCADE ON DELETE RESTRICT
-- Not used: KEY / UNIQUE KEY, CHECK, ENUM, views, ON DELETE CASCADE / SET NULL.
-- Rules left to the website (Laravel validation): school email, rating 1 to 5, quantity >= 1,
-- one review per order.
--
-- HOW TO USE
--   1. XAMPP -> start MySQL. Open phpMyAdmin -> database gcfy -> SQL tab.
--   2. Paste this whole file and click Go. (Or: Import -> choose this file.)
--   3. In a terminal, in server/:   php artisan gcfy:check-schema
--      It compares your tables with what the website expects and lists any differences.
--   4. When you want the website's own data back:   php artisan migrate:fresh --seed
--
-- This only changes YOUR local gcfy database. It never touches anyone else's.
-- Column lists: see gcify_core_draft.sql (our agreed design). Parent tables before child tables.
-- =====================================================================

-- =====================================================================
-- DESIGN FIRST: the 18 tables and their 28 relationships (cardinality)
-- Work this out (and be able to explain it) BEFORE writing CREATE TABLE.
--
-- How cardinality is built in SQL:
--   1:M   FK column in the child table                     e.g. departments.college_id
--   1:1   FK that is also UNIQUE, or FK that is also the PK e.g. stores.owner_user_id UNIQUE
--   M:N   a junction table with two FKs                     e.g. order_items (orders <-> products)
--   self  FK pointing to its own table                      e.g. categories.parent_id
-- Crow's Foot, parent end:  FK NOT NULL -> "exactly one" (||)   FK NULL -> "zero or one" (o|)
-- Crow's Foot, child end:   "zero or many" (o<), or "zero or one" (o|) when the FK is UNIQUE / the PK
--
--  #  Child.column (FK)                 -> Parent              FK name                 Type   FK
--  1  departments.college_id            -> colleges            fk_departments_college  1:M    NOT NULL
--  2  categories.parent_id              -> categories          fk_categories_parent    self   NULL
--  3  campus_safe_zones.campus_id       -> campuses            fk_zone_campus          1:M    NOT NULL
--  4  users.campus_id                   -> campuses            fk_users_campus         1:M    NULL
--  5  users.department_id               -> departments         fk_users_department     1:M    NULL
--  6  stores.owner_user_id              -> users               fk_stores_owner         1:1    NOT NULL, UNIQUE
--  7  stores.default_meetup_zone_id     -> campus_safe_zones   fk_stores_zone          1:M    NULL
--  8  vendor_profiles.store_id          -> stores              fk_vp_store             1:1    NOT NULL, is the PK
--  9  vendor_profiles.vendor_type_id    -> vendor_types        fk_vp_type              1:M    NULL
-- 10  products.store_id                 -> stores              fk_products_store       1:M    NOT NULL
-- 11  products.category_id              -> categories          fk_products_category    1:M    NOT NULL
-- 12  products.meetup_zone_id           -> campus_safe_zones   fk_products_zone        1:M    NULL
-- 13  product_images.product_id         -> products            fk_pi_product           1:M    NOT NULL
-- 14  carts.user_id                     -> users               fk_carts_user           1:1    NOT NULL, UNIQUE
-- 15  cart_items.cart_id                -> carts               fk_ci_cart              M:N*   NOT NULL
-- 16  cart_items.product_id             -> products            fk_ci_product           M:N*   NOT NULL
-- 17  orders.buyer_id                   -> users               fk_orders_buyer         1:M    NOT NULL
-- 18  orders.store_id                   -> stores              fk_orders_store         1:M    NOT NULL
-- 19  order_items.order_id              -> orders              fk_oi_order             M:N*   NOT NULL
-- 20  order_items.product_id            -> products            fk_oi_product           M:N*   NOT NULL
-- 21  meetup_details.order_id           -> orders              fk_md_order             1:1    NOT NULL, is the PK
-- 22  meetup_details.safe_zone_id       -> campus_safe_zones   fk_md_zone              1:M    NULL
-- 23  reviews.order_id                  -> orders              fk_reviews_order        1:M    NOT NULL
-- 24  reviews.reviewer_id               -> users               fk_reviews_reviewer     1:M    NOT NULL
-- 25  reviews.store_id                  -> stores              fk_reviews_store        1:M    NOT NULL
-- 26  reviews.product_id                -> products            fk_reviews_product      1:M    NULL
-- 27  store_transactions.store_id       -> stores              fk_st_store             1:M    NOT NULL
-- 28  store_transactions.order_id       -> orders              fk_st_order             1:M    NULL
--  * cart_items and order_items are JUNCTION tables: each one turns an M:N into two 1:M.
--    carts <-> products (M:N through cart_items), orders <-> products (M:N through order_items).
-- Every FK: ON UPDATE CASCADE ON DELETE RESTRICT.
--
-- Normalization notes to be able to explain:
--   1NF  product_images is its own table (no "image1, image2, image3" columns).
--   2NF  cart_items / order_items hold only facts about the pair (quantity, unit_price).
--   3NF  totals and balances are NOT stored: SUM(quantity * unit_price), SUM(amount).
--        order_items.unit_price is a snapshot on purpose (the price agreed at checkout).
--        reviews.store_id is a deliberate shortcut (it could be found through the order).
-- =====================================================================

USE gcfy;

-- ---------------------------------------------------------------------
-- 0. DROP the 18 tables (children first, otherwise MySQL refuses because
--    another table's FOREIGN KEY still points to the parent)
--    Laravel's own tables (sessions, cache, jobs, migrations, password_reset_tokens) are left alone.
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS store_transactions;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS meetup_details;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS carts;
DROP TABLE IF EXISTS product_images;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS vendor_profiles;
DROP TABLE IF EXISTS stores;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS campus_safe_zones;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS vendor_types;
DROP TABLE IF EXISTS departments;
DROP TABLE IF EXISTS colleges;
DROP TABLE IF EXISTS campuses;

-- ---------------------------------------------------------------------
-- 1. CREATE TABLE (parents first)
-- ---------------------------------------------------------------------

-- 1.1 campuses  (WORKED EXAMPLE - copy this pattern for the others)
CREATE TABLE campuses (
  campus_id  INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(50) NOT NULL UNIQUE          -- Main / Annex
);

-- 1.2 colleges           PK college_id; code UNIQUE
-- TODO(Jarell)

-- 1.3 departments        PK department_id; FK fk_departments_college (college_id -> colleges)
-- TODO(Jarell)

-- 1.4 vendor_types       PK vendor_type_id; name UNIQUE
-- TODO(Jarell)

-- 1.5 categories         PK category_id; FK fk_categories_parent (parent_id -> categories, self-reference, NULL allowed)
-- TODO(Jarell)

-- 1.6 campus_safe_zones  PK safe_zone_id; FK fk_zone_campus (campus_id -> campuses)
-- TODO(Jarell)

-- 1.7 users              PK user_id; email UNIQUE, username UNIQUE, student_id_number UNIQUE
--                        FKs fk_users_campus, fk_users_department (both NULL allowed)
--                        NOTE: user_type needs DEFAULT 'student' (the website relies on it)
-- TODO(Jarell)

-- 1.8 stores             PK store_id; owner_user_id UNIQUE (1:1 with users)
--                        FKs fk_stores_owner (-> users.user_id), fk_stores_zone (default_meetup_zone_id -> campus_safe_zones)
-- TODO(Jarell)

-- 1.9 vendor_profiles    store_id is BOTH the PK and the FK (fk_vp_store); FK fk_vp_type (-> vendor_types)
-- TODO(Jarell)

-- 1.10 products          PK product_id; FKs fk_products_store, fk_products_category, fk_products_zone (meetup_zone_id)
-- TODO(Jarell)

-- 1.11 product_images    PK image_id; FK fk_pi_product
-- TODO(Jarell)

-- 1.12 carts             PK cart_id; user_id UNIQUE (1:1); FK fk_carts_user
-- TODO(Jarell)

-- 1.13 cart_items        PK cart_item_id; junction carts <-> products: FKs fk_ci_cart, fk_ci_product
-- TODO(Jarell)

-- 1.14 orders            PK order_id; order_number UNIQUE; FKs fk_orders_buyer (buyer_id -> users.user_id), fk_orders_store
-- TODO(Jarell)

-- 1.15 order_items       PK order_item_id; junction orders <-> products: FKs fk_oi_order, fk_oi_product
-- TODO(Jarell)

-- 1.16 meetup_details    order_id is BOTH the PK and the FK (fk_md_order); FK fk_md_zone (safe_zone_id, NULL allowed)
-- TODO(Jarell)

-- 1.17 reviews           PK review_id; FKs fk_reviews_order, fk_reviews_reviewer (reviewer_id -> users.user_id),
--                        fk_reviews_store, fk_reviews_product (product_id, NULL allowed)
-- TODO(Jarell)

-- 1.18 store_transactions PK transaction_id; FKs fk_st_store, fk_st_order (order_id, NULL allowed)
-- TODO(Jarell)

-- After this part:  php artisan gcfy:check-schema   should say 18/18 tables match.

-- ---------------------------------------------------------------------
-- 2. SAMPLE DATA (INSERT, parents first, otherwise error 1452)
--    Passwords must be hashed for the website's login to work. This is the hash of the word
--    "password", so every sample user can log in with password = password:
--    '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa'
-- ---------------------------------------------------------------------

INSERT INTO campuses (campus_id, name) VALUES (1, 'Main'), (2, 'Annex');   -- WORKED EXAMPLE

-- TODO(Jarell): colleges, departments, vendor_types, categories, campus_safe_zones,
--               users (Ana, Ben, Carla, Dan from the draft), stores, products, orders, order_items, ...

-- ---------------------------------------------------------------------
-- 3. REPORTS (what the database can answer). Write the expected result under each query.
-- ---------------------------------------------------------------------
-- R1. Sales per store, completed orders only, stores with at least 500 in sales  [INNER JOIN, WHERE, GROUP BY, HAVING]
-- R2. Average rating per store, including stores with no reviews                   [LEFT JOIN, AVG, COUNT, ROUND]
-- R3. Number of orders per status                                                  [GROUP BY, COUNT]
-- R4. Low-stock products (stock_count <= low_stock_threshold)                      [WHERE, ORDER BY]
-- R5. Seller balance per store (SUM of store_transactions.amount)                  [SUM, GROUP BY]
-- R6. Total of each order = SUM(quantity * unit_price)                             [INNER JOIN, SUM, GROUP BY]
-- R7. Users who don't own a store                                                  [LEFT JOIN ... WHERE s.store_id IS NULL]
-- TODO(Jarell)

-- ---------------------------------------------------------------------
-- 4. UPDATE / DELETE demos (run one at a time, then explain the result)
-- ---------------------------------------------------------------------
-- a. Change a product's price, then show an old order still has the old unit_price (snapshot).
-- b. Cancel an order: UPDATE orders SET status = 'cancelled' WHERE order_number = '...';
-- c. Try to DELETE a store that still has products -> error 1451 (ON DELETE RESTRICT protects the data).
-- TODO(Jarell)

-- ---------------------------------------------------------------------
-- 5. SELF-CHECK: prove each kind of cardinality works (pure SQL, run one at a time)
--    Each statement below MUST FAIL with the error shown. If it succeeds, a constraint is missing.
-- ---------------------------------------------------------------------
-- 1:M, child needs a parent (FK NOT NULL):    INSERT a product with store_id = 999       -> error 1452
-- 1:1 through UNIQUE:                          INSERT a 2nd store with the same owner      -> error 1062
-- 1:1 through UNIQUE:                          INSERT a 2nd cart for the same user         -> error 1062
-- 1:1 through PK = FK:                         INSERT a 2nd meetup_details for one order   -> error 1062
-- ON DELETE RESTRICT:                          DELETE a user who owns a store              -> error 1451
-- Self-reference:                              INSERT a category with parent_id = 999      -> error 1452
-- M:N through a junction:                      show ONE product in many orders, and ONE order with many
--                                              products, with a SELECT ... INNER JOIN on order_items
-- TODO(Jarell): write each statement and paste the error MySQL gives you.

-- Count your tables and foreign keys (should be 18 and 28):
-- SELECT COUNT(*) FROM information_schema.TABLES
--  WHERE TABLE_SCHEMA = 'gcfy' AND TABLE_NAME IN ('campuses','colleges','departments','vendor_types','categories',
--   'campus_safe_zones','users','stores','vendor_profiles','products','product_images','carts','cart_items',
--   'orders','order_items','meetup_details','reviews','store_transactions');
-- SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = 'gcfy';
