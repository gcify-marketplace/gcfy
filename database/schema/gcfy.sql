-- =====================================================================
-- GCIFY database (gcfy) - hand-written SQL script
-- Owner: Jarell (Fundamentals of Database Systems)
--
-- This script builds the whole gcfy database by hand: 39 tables, 61 foreign keys.
--   PART A (1.1-1.18)  the 18 core tables (from gcify_core_draft.sql). The website already uses these.
--   PART B (1.19-1.39) 21 tables the current frontend pages need (chat, notifications, wishlist,
--                      promotions, vouchers, payouts, reports, organizations, ...). Column lists are
--                      given below, because there is no draft for them yet.
-- In the style taught in class:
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
-- DESIGN FIRST, PART A: the 18 core tables and their 28 relationships (cardinality)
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
--
-- ---------------------------------------------------------------------
-- PART B: the 21 frontend tables and their 33 relationships (#29-#61)
-- Which page needs each table is in docs/JARELL_HANDOFF.md, "Part B".
-- ---------------------------------------------------------------------
--  #  Child.column (FK)                 -> Parent              FK name                 Type   FK
-- 29  product_tags.product_id           -> products            fk_pt_product           M:N*   NOT NULL
-- 30  product_tags.tag_id               -> tags                fk_pt_tag               M:N*   NOT NULL
-- 31  wishlist_items.user_id            -> users               fk_wi_user              M:N*   NOT NULL
-- 32  wishlist_items.product_id         -> products            fk_wi_product           M:N*   NOT NULL
-- 33  store_contacts.store_id           -> stores              fk_sc_store             1:M    NOT NULL
-- 34  store_images.store_id             -> stores              fk_si_store             1:M    NOT NULL
-- 35  payment_methods.store_id          -> stores              fk_pm_store             1:M    NOT NULL
-- 36  payout_requests.payment_method_id -> payment_methods     fk_pr_method            1:M    NOT NULL
-- 37  payout_requests.processed_by      -> users               fk_pr_admin             1:M    NULL (admin who paid it)
-- 38  promotions.store_id               -> stores              fk_promo_store          1:M    NOT NULL
-- 39  promotion_products.promotion_id   -> promotions          fk_pp_promotion         M:N*   NOT NULL
-- 40  promotion_products.product_id     -> products            fk_pp_product           M:N*   NOT NULL
-- 41  vouchers.store_id                 -> stores              fk_voucher_store        1:M    NULL (NULL = platform-wide code)
-- 42  voucher_redemptions.voucher_id    -> vouchers            fk_vr_voucher           1:M    NOT NULL
-- 43  voucher_redemptions.order_id      -> orders              fk_vr_order             1:1    NOT NULL, UNIQUE
-- 44  conversations.buyer_id            -> users               fk_conv_buyer           1:M    NOT NULL
-- 45  conversations.store_id            -> stores              fk_conv_store           1:M    NOT NULL
-- 46  conversations.product_id          -> products            fk_conv_product         1:M    NULL (chat about a listing)
-- 47  messages.conversation_id          -> conversations       fk_msg_conversation     1:M    NOT NULL
-- 48  messages.sender_id                -> users               fk_msg_sender           1:M    NOT NULL
-- 49  user_blocks.blocker_id            -> users               fk_ub_blocker           M:N**  NOT NULL
-- 50  user_blocks.blocked_id            -> users               fk_ub_blocked           M:N**  NOT NULL
-- 51  notifications.user_id             -> users               fk_notif_user           1:M    NOT NULL
-- 52  user_preferences.user_id          -> users               fk_up_user              1:1    NOT NULL, is the PK
-- 53  store_reports.reporter_id         -> users               fk_sr_reporter          1:M    NOT NULL
-- 54  store_reports.store_id            -> stores              fk_sr_store             1:M    NOT NULL
-- 55  store_reports.product_id          -> products            fk_sr_product           1:M    NULL
-- 56  store_reports.resolved_by         -> users               fk_sr_resolver          1:M    NULL (admin)
-- 57  support_tickets.user_id           -> users               fk_ticket_user          1:M    NULL (guests can send)
-- 58  organizations.college_id          -> colleges            fk_org_college          1:M    NULL
-- 59  organizations.store_id            -> stores              fk_org_store            1:1    NULL, UNIQUE (the org's shop)
-- 60  organization_events.organization_id -> organizations     fk_oe_org               1:M    NOT NULL
-- 61  college_services.college_id       -> colleges            fk_cs_college           1:M    NOT NULL
--  *  junction tables: products <-> tags (product_tags), users <-> products (wishlist_items),
--     promotions <-> products (promotion_products).
--  ** user_blocks is a junction between users and users (a SELF M:N): two FKs to the same table.
--
-- Normalization notes for Part B:
--   1NF  tags, store contacts and store images are rows, not "tag1, tag2" / "facebook, instagram" columns.
--   3NF  payout_requests has NO store_id: the store is found through payment_methods.store_id.
--        Derived, never stored: a voucher's times used = COUNT(voucher_redemptions), a promotion's
--        scheduled/active/expired = from starts_at/ends_at, unread messages = read_at IS NULL.
--        voucher_redemptions.discount_amount is a snapshot on purpose (like order_items.unit_price).
--        support_tickets.name/email are kept on purpose: guests (user_id NULL) have no users row.
--        Services belong to the college (college_services), so they aren't repeated for every org.
-- =====================================================================

USE gcfy;

-- ---------------------------------------------------------------------
-- 0. DROP the 39 tables (children first, otherwise MySQL refuses because
--    another table's FOREIGN KEY still points to the parent)
--    Laravel's own tables (sessions, cache, jobs, migrations, password_reset_tokens) are left alone.
-- ---------------------------------------------------------------------
-- Part B first (they are children of Part A tables)
DROP TABLE IF EXISTS college_services;
DROP TABLE IF EXISTS organization_events;
DROP TABLE IF EXISTS organizations;
DROP TABLE IF EXISTS support_tickets;
DROP TABLE IF EXISTS store_reports;
DROP TABLE IF EXISTS user_preferences;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS user_blocks;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS conversations;
DROP TABLE IF EXISTS voucher_redemptions;
DROP TABLE IF EXISTS vouchers;
DROP TABLE IF EXISTS promotion_products;
DROP TABLE IF EXISTS promotions;
DROP TABLE IF EXISTS payout_requests;
DROP TABLE IF EXISTS payment_methods;
DROP TABLE IF EXISTS store_images;
DROP TABLE IF EXISTS store_contacts;
DROP TABLE IF EXISTS wishlist_items;
DROP TABLE IF EXISTS product_tags;
DROP TABLE IF EXISTS tags;
-- Part A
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

-- After Part A:  php artisan gcfy:check-schema   should say 18/18 tables match.

-- ---------------------------------------------------------------------
-- PART B: frontend tables (1.19-1.39). Same rules as Part A.
-- Column list per table: name TYPE, NULL/NOT NULL, DEFAULT, UNIQUE. "PK AI" = INT AUTO_INCREMENT PRIMARY KEY.
-- Status/type columns are VARCHAR(20) with the allowed values in a comment (no ENUM).
-- ---------------------------------------------------------------------

-- B1. Catalog extras -----------------------------------------------------

-- 1.19 tags               (listing form "main tag" + "additional tags")
--   tag_id PK AI | name VARCHAR(60) NOT NULL UNIQUE
-- TODO(Jarell)

-- 1.20 product_tags       junction products <-> tags
--   product_tag_id PK AI | product_id INT NOT NULL | tag_id INT NOT NULL | is_main INT NOT NULL DEFAULT 0
--   FKs fk_pt_product, fk_pt_tag
-- TODO(Jarell)

-- 1.21 wishlist_items     junction users <-> products ("Save to wishlist" heart)
--   wishlist_item_id PK AI | user_id INT NOT NULL | product_id INT NOT NULL
--   | saved_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--   FKs fk_wi_user, fk_wi_product
-- TODO(Jarell)

-- B2. Store profile and money ---------------------------------------------

-- 1.22 store_contacts     (vendor page contacts, store settings: Facebook, Instagram, 2nd contact)
--   contact_id PK AI | store_id INT NOT NULL | contact_type VARCHAR(20) NOT NULL  -- phone | email | facebook | instagram
--   | label VARCHAR(100) NULL  -- e.g. 'Contact person: Liza Cruz' | value VARCHAR(190) NOT NULL
--   FK fk_sc_store
-- TODO(Jarell)

-- 1.23 store_images       (store logo, banner, showcase photos)
--   store_image_id PK AI | store_id INT NOT NULL | image_type VARCHAR(20) NOT NULL  -- logo | banner | showcase
--   | path VARCHAR(255) NOT NULL | sort_order INT NOT NULL DEFAULT 0
--   FK fk_si_store
-- TODO(Jarell)

-- 1.24 payment_methods    (seller/vendor settings: e-wallet or bank account for payouts)
--   payment_method_id PK AI | store_id INT NOT NULL | provider VARCHAR(20) NOT NULL  -- gcash | maya | bank
--   | account_name VARCHAR(150) NOT NULL | account_number VARCHAR(50) NOT NULL
--   | is_default INT NOT NULL DEFAULT 0 | created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--   FK fk_pm_store
-- TODO(Jarell)

-- 1.25 payout_requests    (seller "Payout" / vendor "Payouts": request money out of the balance)
--   payout_id PK AI | payment_method_id INT NOT NULL | amount DECIMAL(10,2) NOT NULL
--   | note VARCHAR(255) NULL | status VARCHAR(20) NOT NULL DEFAULT 'pending'  -- pending | approved | paid | rejected
--   | requested_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--   | processed_by INT NULL  (-> users.user_id, the admin) | processed_at TIMESTAMP NULL
--   FKs fk_pr_method, fk_pr_admin.   No store_id (3NF: it comes from payment_methods).
-- TODO(Jarell)

-- 1.26 promotions         (seller "Promotions": % off selected products for a period)
--   promotion_id PK AI | store_id INT NOT NULL | name VARCHAR(150) NOT NULL | description VARCHAR(255) NULL
--   | discount_percent DECIMAL(5,2) NOT NULL | starts_at TIMESTAMP NULL | ends_at TIMESTAMP NULL
--   | created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--   FK fk_promo_store.   No status column (scheduled/active/expired comes from the dates).
-- TODO(Jarell)

-- 1.27 promotion_products junction promotions <-> products
--   promotion_product_id PK AI | promotion_id INT NOT NULL | product_id INT NOT NULL
--   FKs fk_pp_promotion, fk_pp_product
-- TODO(Jarell)

-- 1.28 vouchers           (vendor "Promotions" codes, and the cart's promo code box e.g. GCFY10)
--   voucher_id PK AI | store_id INT NULL  (NULL = platform-wide) | code VARCHAR(30) NOT NULL UNIQUE
--   | title VARCHAR(150) NOT NULL | discount_type VARCHAR(20) NOT NULL  -- percent | fixed
--   | discount_value DECIMAL(10,2) NOT NULL | min_purchase DECIMAL(10,2) NOT NULL DEFAULT 0.00
--   | usage_limit INT NULL  (NULL = unlimited) | starts_at TIMESTAMP NULL | ends_at TIMESTAMP NULL (NULL = ongoing)
--   | created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--   FK fk_voucher_store
-- TODO(Jarell)

-- 1.29 voucher_redemptions (a voucher used on an order; at most one voucher per order)
--   redemption_id PK AI | voucher_id INT NOT NULL | order_id INT NOT NULL UNIQUE
--   | discount_amount DECIMAL(10,2) NOT NULL | redeemed_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--   FKs fk_vr_voucher, fk_vr_order
-- TODO(Jarell)

-- B3. Communication --------------------------------------------------------

-- 1.30 conversations      (Messages inbox: one thread between a buyer and a store)
--   conversation_id PK AI | buyer_id INT NOT NULL (-> users.user_id) | store_id INT NOT NULL
--   | product_id INT NULL | created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--   FKs fk_conv_buyer, fk_conv_store, fk_conv_product
-- TODO(Jarell)

-- 1.31 messages
--   message_id PK AI | conversation_id INT NOT NULL | sender_id INT NOT NULL (-> users.user_id)
--   | body VARCHAR(1000) NOT NULL | sent_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP | read_at TIMESTAMP NULL
--   FKs fk_msg_conversation, fk_msg_sender
-- TODO(Jarell)

-- 1.32 user_blocks        (chat "Block": a user blocks another user)
--   block_id PK AI | blocker_id INT NOT NULL | blocked_id INT NOT NULL
--   | created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--   FKs fk_ub_blocker, fk_ub_blocked (both -> users.user_id)
-- TODO(Jarell)

-- 1.33 notifications      (the bell in the header)
--   notification_id PK AI | user_id INT NOT NULL | type VARCHAR(30) NOT NULL  -- order | message | review | system
--   | title VARCHAR(150) NOT NULL | message VARCHAR(255) NOT NULL | link_url VARCHAR(255) NULL
--   | is_read INT NOT NULL DEFAULT 0 | created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--   FK fk_notif_user
-- TODO(Jarell)

-- 1.34 user_preferences   (vendor user settings: notification switches; profile banner color)
--   user_id INT PRIMARY KEY (is also the FK) | notify_orders INT NOT NULL DEFAULT 1
--   | notify_low_stock INT NOT NULL DEFAULT 1 | banner_color VARCHAR(20) NULL
--   FK fk_up_user
-- TODO(Jarell)

-- B4. Moderation and support (Platform Administration) ---------------------

-- 1.35 store_reports      (vendor page "Report": for admin moderation)
--   report_id PK AI | reporter_id INT NOT NULL | store_id INT NOT NULL | product_id INT NULL
--   | reason VARCHAR(60) NOT NULL  -- e.g. 'No-show on meet up' | details VARCHAR(500) NULL
--   | status VARCHAR(20) NOT NULL DEFAULT 'open'  -- open | resolved | dismissed
--   | created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP | resolved_by INT NULL | resolved_at TIMESTAMP NULL
--   FKs fk_sr_reporter, fk_sr_store, fk_sr_product, fk_sr_resolver (reporter_id and resolved_by -> users.user_id)
-- TODO(Jarell)

-- 1.36 support_tickets    (Support > Contact form)
--   ticket_id PK AI | user_id INT NULL | name VARCHAR(160) NOT NULL | email VARCHAR(190) NOT NULL
--   | sender_role VARCHAR(20) NOT NULL  -- student | faculty | vendor | guest
--   | subject VARCHAR(150) NOT NULL | message VARCHAR(2000) NOT NULL
--   | status VARCHAR(20) NOT NULL DEFAULT 'open'  -- open | answered | closed
--   | created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
--   FK fk_ticket_user
-- TODO(Jarell)

-- B5. Organizations ----------------------------------------------------------

-- 1.37 organizations      (/organizations pages; today they are a JSON file)
--   organization_id PK AI | college_id INT NULL | store_id INT NULL UNIQUE (the org's shop, for its products)
--   | slug VARCHAR(60) NOT NULL UNIQUE  -- e.g. 'ccssc' | short_name VARCHAR(100) NOT NULL
--   | full_name VARCHAR(255) NOT NULL | description VARCHAR(1000) NULL
--   | adviser_name VARCHAR(150) NULL | members_note VARCHAR(150) NULL
--   FKs fk_org_college, fk_org_store
-- TODO(Jarell)

-- 1.38 organization_events
--   event_id PK AI | organization_id INT NOT NULL | name VARCHAR(150) NOT NULL | event_date DATE NULL
--   FK fk_oe_org
-- TODO(Jarell)

-- 1.39 college_services   (the "services" list on an org page, per college)
--   service_id PK AI | college_id INT NOT NULL | name VARCHAR(100) NOT NULL
--   FK fk_cs_college
-- TODO(Jarell)

-- After Part B: the counts at the end of section 5 should say 39 tables and 61 FKs.

-- ---------------------------------------------------------------------
-- 2. SAMPLE DATA (INSERT, parents first, otherwise error 1452)
--    Passwords must be hashed for the website's login to work. This is the hash of the word
--    "password", so every sample user can log in with password = password:
--    '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa'
-- ---------------------------------------------------------------------

INSERT INTO campuses (campus_id, name) VALUES (1, 'Main'), (2, 'Annex');   -- WORKED EXAMPLE

-- TODO(Jarell): colleges, departments, vendor_types, categories, campus_safe_zones,
--               users (Ana, Ben, Carla, Dan from the draft), stores, products, orders, order_items, ...
-- TODO(Jarell) Part B, 2-3 rows each, after Part A's rows: tags, product_tags, wishlist_items,
--               store_contacts, store_images, payment_methods, payout_requests, promotions,
--               promotion_products, vouchers (include code 'GCFY10', 10 percent, store_id NULL),
--               voucher_redemptions, conversations, messages, user_blocks, notifications,
--               user_preferences, store_reports, support_tickets, organizations ('ccssc', ...),
--               organization_events, college_services.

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
-- Part B:
-- R8. Most-saved products (count wishlist_items per product)                       [M:N INNER JOIN, COUNT, GROUP BY]
-- R9. Open reports per store, stores with 2 or more                                [WHERE, GROUP BY, HAVING]
-- R10. Unread messages per user (read_at IS NULL, not sent by that user)           [INNER JOIN, WHERE, COUNT]
-- R11. Times each voucher was used vs its usage_limit                              [LEFT JOIN, COUNT, GROUP BY]
-- R12. Seller balance after payouts: SUM(store_transactions) - SUM(paid payout_requests)  [subquery or 2 JOINs]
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
-- Part B:
-- 1:1 through UNIQUE:                          INSERT a 2nd voucher_redemptions for one order -> error 1062
-- 1:1 through PK = FK:                         INSERT a 2nd user_preferences for one user     -> error 1062
-- UNIQUE code:                                 INSERT a 2nd voucher with code 'GCFY10'        -> error 1062
-- 1:M, child needs a parent:                   INSERT a message with conversation_id = 999    -> error 1452
-- ON DELETE RESTRICT:                          DELETE a tag that a product still uses         -> error 1451
-- Self M:N (user_blocks):                      show who Ana blocked AND who blocked Ana (JOIN users twice)
-- TODO(Jarell): write each statement and paste the error MySQL gives you.

-- Count your tables and foreign keys. Part A alone: 18 and 28. Part A + Part B: 39 and 61.
-- (For Part B add its 21 table names to the IN list below, or count all tables in gcfy except
--  Laravel's: migrations, sessions, cache, cache_locks, jobs, job_batches, failed_jobs, password_reset_tokens.)
-- SELECT COUNT(*) FROM information_schema.TABLES
--  WHERE TABLE_SCHEMA = 'gcfy' AND TABLE_NAME IN ('campuses','colleges','departments','vendor_types','categories',
--   'campus_safe_zones','users','stores','vendor_profiles','products','product_images','carts','cart_items',
--   'orders','order_items','meetup_details','reviews','store_transactions');
-- SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = 'gcfy';
