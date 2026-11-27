-- =====================================================================
-- GCIFY database (gcfy) - hand-written SQL script
-- Owner: Jarell (Fundamentals of Database Systems)
--
-- This script builds the whole gcfy database by hand: 40 tables, 63 foreign keys.
--   PART A (1.1-1.18)  the 18 core tables (from gcify_core_draft.sql). The website already uses these.
--   PART B (1.19-1.39) 21 tables the current frontend pages need (chat, notifications, wishlist,
--                      promotions, vouchers, payouts, reports, organizations, ...). Column lists are
--                      given below, because there is no draft for them yet.
--   PART C (1.40)      added 2026-11-26 for the final modules: order_returns (Returns & Refunds),
--                      plus 3 nullable columns: organizations.cover_path,
--                      organization_events.description and organization_events.thumbnail_path.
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
-- PART C: Returns & Refunds (#62-#63)
-- 62  order_returns.order_id            -> orders              fk_ret_order            1:1    NOT NULL, UNIQUE (one return per order)
-- 63  order_returns.resolved_by         -> users               fk_ret_resolver         1:M    NULL (seller or admin who decided)
--
-- Normalization notes for Part B:
--   1NF  tags, store contacts and store images are rows, not "tag1, tag2" / "facebook, instagram" columns.
--   3NF  payout_requests has NO store_id: the store is found through payment_methods.store_id.
--        Derived, never stored: a voucher's times used = COUNT(voucher_redemptions), a promotion's
--        scheduled/active/expired = from starts_at/ends_at, unread messages = read_at IS NULL.
--        voucher_redemptions.discount_amount is a snapshot on purpose (like order_items.unit_price).
--        support_tickets.name/email are kept on purpose: guests (user_id NULL) have no users row.
--        Services belong to the college (college_services), so they aren't repeated for every org.
--   Part C order_returns.refund_amount is a snapshot on purpose (what was actually refunded).
--        The refund is a negative store_transactions 'refund' row; reverse any charged fee with
--        a positive 'fee_reversal' row. Balances stay derived from the ledger (3NF).
-- =====================================================================

CREATE DATABASE IF NOT EXISTS gcfy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
SET FOREIGN_KEY_CHECKS = 0;

USE gcfy;

-- ---------------------------------------------------------------------
-- 0. DROP the 40 tables (children first, otherwise MySQL refuses because
--    another table's FOREIGN KEY still points to the parent)
--    Laravel's own tables (sessions, cache, jobs, migrations, password_reset_tokens) are left alone.
-- ---------------------------------------------------------------------
-- Part C first (child of orders / users)
DROP TABLE IF EXISTS order_returns;
-- Part B (they are children of Part A tables)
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

-- PART A: 18 core tables (1.1 - 1.18)
-- 1.1 campuses (WORKED EXAMPLE)
CREATE TABLE campuses (
  campus_id INT AUTO_INCREMENT PRIMARY KEY,
  name      VARCHAR(50) NOT NULL UNIQUE
);

-- 1.2 colleges: PK college_id; code UNIQUE
CREATE TABLE colleges (
  college_id  INT AUTO_INCREMENT PRIMARY KEY,
  code        VARCHAR(10) NOT NULL UNIQUE,
  name        VARCHAR(150) NOT NULL,
  description VARCHAR(500) NULL DEFAULT NULL,
  banner_path VARCHAR(255) NULL DEFAULT NULL
);

-- 1.3 departments: PK department_id; FK fk_departments_college (college_id -> colleges)
CREATE TABLE departments (
  department_id INT AUTO_INCREMENT PRIMARY KEY,
  college_id    INT NOT NULL,
  name          VARCHAR(150) NOT NULL,
  CONSTRAINT fk_departments_college FOREIGN KEY (college_id)
    REFERENCES colleges (college_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.4 vendor_types: PK vendor_type_id; name UNIQUE
CREATE TABLE vendor_types (
  vendor_type_id INT AUTO_INCREMENT PRIMARY KEY,
  name           VARCHAR(100) NOT NULL UNIQUE
);

-- 1.5 categories: PK category_id; FK fk_categories_parent (parent_id -> categories, self-reference, NULL allowed)
CREATE TABLE categories (
  category_id INT AUTO_INCREMENT PRIMARY KEY,
  parent_id   INT NULL DEFAULT NULL,
  name        VARCHAR(100) NOT NULL UNIQUE,
  kind        VARCHAR(20) NOT NULL,
  CONSTRAINT fk_categories_parent FOREIGN KEY (parent_id)
    REFERENCES categories (category_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.6 campus_safe_zones: PK safe_zone_id; FK fk_zone_campus (campus_id -> campuses)
CREATE TABLE campus_safe_zones (
  safe_zone_id INT AUTO_INCREMENT PRIMARY KEY,
  campus_id    INT NOT NULL,
  name         VARCHAR(120) NOT NULL,
  is_active    INT NOT NULL DEFAULT 1,
  CONSTRAINT fk_zone_campus FOREIGN KEY (campus_id)
    REFERENCES campuses (campus_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.7 users: PK user_id; email UNIQUE, username UNIQUE, student_id_number UNIQUE
--            FKs fk_users_campus, fk_users_department (both NULL allowed)
--            NOTE: user_type needs DEFAULT 'student' (the website relies on it)
CREATE TABLE users (
  user_id            INT AUTO_INCREMENT PRIMARY KEY,
  first_name         VARCHAR(80) NOT NULL,
  last_name          VARCHAR(80) NOT NULL,
  email              VARCHAR(190) NOT NULL UNIQUE,
  email_verified_at  TIMESTAMP NULL DEFAULT NULL,
  password           VARCHAR(255) NOT NULL,
  remember_token     VARCHAR(100) NULL DEFAULT NULL,
  created_at         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  username           VARCHAR(60) NULL DEFAULT NULL UNIQUE,
  student_id_number  VARCHAR(50) NULL DEFAULT NULL UNIQUE,
  phone              VARCHAR(30) NULL DEFAULT NULL,
  user_type          VARCHAR(20) NOT NULL DEFAULT 'student',
  year_level         INT NULL DEFAULT NULL,
  bio                VARCHAR(500) NULL DEFAULT NULL,
  profile_photo_path VARCHAR(255) NULL DEFAULT NULL,
  campus_id          INT NULL DEFAULT NULL,
  department_id      INT NULL DEFAULT NULL,
  is_admin           INT NOT NULL DEFAULT 0,
  status             VARCHAR(20) NOT NULL DEFAULT 'pending',
  CONSTRAINT fk_users_campus FOREIGN KEY (campus_id)
    REFERENCES campuses (campus_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_users_department FOREIGN KEY (department_id)
    REFERENCES departments (department_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.8 stores: PK store_id; owner_user_id UNIQUE (1:1 with users)
--            FKs fk_stores_owner (-> users.user_id), fk_stores_zone (default_meetup_zone_id -> campus_safe_zones)
CREATE TABLE stores (
  store_id               INT AUTO_INCREMENT PRIMARY KEY,
  owner_user_id          INT NOT NULL UNIQUE,
  store_name             VARCHAR(150) NOT NULL,
  description            VARCHAR(500) NULL DEFAULT NULL,
  default_meetup_zone_id INT NULL DEFAULT NULL,
  status                 VARCHAR(20) NOT NULL DEFAULT 'active',
  created_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_stores_owner FOREIGN KEY (owner_user_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_stores_zone FOREIGN KEY (default_meetup_zone_id)
    REFERENCES campus_safe_zones (safe_zone_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.9 vendor_profiles: store_id is BOTH the PK and the FK (fk_vp_store); FK fk_vp_type (-> vendor_types)
CREATE TABLE vendor_profiles (
  store_id         INT PRIMARY KEY,
  company_name     VARCHAR(150) NOT NULL,
  business_address VARCHAR(255) NOT NULL,
  vendor_type_id   INT NULL DEFAULT NULL,
  CONSTRAINT fk_vp_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_vp_type FOREIGN KEY (vendor_type_id)
    REFERENCES vendor_types (vendor_type_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.10 products: PK product_id; FKs fk_products_store, fk_products_category, fk_products_zone (meetup_zone_id)
CREATE TABLE products (
  product_id              INT AUTO_INCREMENT PRIMARY KEY,
  store_id                INT NOT NULL,
  category_id             INT NOT NULL,
  name                    VARCHAR(200) NOT NULL,
  description             VARCHAR(500) NULL DEFAULT NULL,
  price                   DECIMAL(10,2) NOT NULL,
  product_type            VARCHAR(20) NOT NULL DEFAULT 'physical',
  stock_count             INT NOT NULL DEFAULT 0,
  low_stock_threshold     INT NOT NULL DEFAULT 5,
  trade_mode              VARCHAR(20) NOT NULL DEFAULT 'sale',
  item_condition          VARCHAR(20) NULL DEFAULT NULL,
  course_code_tag         VARCHAR(50) NULL DEFAULT NULL,
  campus_availability     VARCHAR(20) NOT NULL DEFAULT 'main',
  meetup_zone_id          INT NULL DEFAULT NULL,
  security_deposit_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status                  VARCHAR(20) NOT NULL DEFAULT 'active',
  posted_at               TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at              TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id)
    REFERENCES categories (category_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_products_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_products_zone FOREIGN KEY (meetup_zone_id)
    REFERENCES campus_safe_zones (safe_zone_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.11 product_images: PK image_id; FK fk_pi_product
CREATE TABLE product_images (
  image_id   INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  path       VARCHAR(255) NOT NULL,
  is_primary INT NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_pi_product FOREIGN KEY (product_id)
    REFERENCES products (product_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.12 carts: PK cart_id; user_id UNIQUE (1:1); FK fk_carts_user
CREATE TABLE carts (
  cart_id    INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL UNIQUE,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_carts_user FOREIGN KEY (user_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.13 cart_items: PK cart_item_id; junction carts <-> products: FKs fk_ci_cart, fk_ci_product
CREATE TABLE cart_items (
  cart_item_id INT AUTO_INCREMENT PRIMARY KEY,
  cart_id      INT NOT NULL,
  product_id   INT NOT NULL,
  quantity     INT NOT NULL DEFAULT 1,
  added_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ci_cart FOREIGN KEY (cart_id)
    REFERENCES carts (cart_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_ci_product FOREIGN KEY (product_id)
    REFERENCES products (product_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.14 orders: PK order_id; order_number UNIQUE; FKs fk_orders_buyer (buyer_id -> users.user_id), fk_orders_store
CREATE TABLE orders (
  order_id            INT AUTO_INCREMENT PRIMARY KEY,
  order_number        VARCHAR(40) NOT NULL UNIQUE,
  buyer_id            INT NOT NULL,
  store_id            INT NOT NULL,
  status              VARCHAR(20) NOT NULL DEFAULT 'to_pay',
  payment_mode        VARCHAR(20) NOT NULL DEFAULT 'cash',
  platform_fee_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  placed_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  completed_at        TIMESTAMP NULL DEFAULT NULL,
  CONSTRAINT fk_orders_buyer FOREIGN KEY (buyer_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_orders_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.15 order_items: PK order_item_id; junction orders <-> products: FKs fk_oi_order, fk_oi_product
CREATE TABLE order_items (
  order_item_id           INT AUTO_INCREMENT PRIMARY KEY,
  order_id                INT NOT NULL,
  product_id              INT NOT NULL,
  quantity                INT NOT NULL,
  unit_price              DECIMAL(10,2) NOT NULL,
  security_deposit_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  CONSTRAINT fk_oi_order FOREIGN KEY (order_id)
    REFERENCES orders (order_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_oi_product FOREIGN KEY (product_id)
    REFERENCES products (product_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.16 meetup_details: order_id is BOTH the PK and the FK (fk_md_order); FK fk_md_zone (safe_zone_id, NULL allowed)
CREATE TABLE meetup_details (
  order_id       INT PRIMARY KEY,
  premise_type   VARCHAR(20) NOT NULL DEFAULT 'school_premise',
  safe_zone_id   INT NULL DEFAULT NULL,
  street_name    VARCHAR(150) NULL DEFAULT NULL,
  building_name  VARCHAR(100) NULL DEFAULT NULL,
  floor_number   VARCHAR(30) NULL DEFAULT NULL,
  room_number    VARCHAR(30) NULL DEFAULT NULL,
  off_campus_ack INT NOT NULL DEFAULT 0,
  scheduled_at   TIMESTAMP NULL DEFAULT NULL,
  notes          VARCHAR(500) NULL DEFAULT NULL,
  CONSTRAINT fk_md_order FOREIGN KEY (order_id)
    REFERENCES orders (order_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_md_zone FOREIGN KEY (safe_zone_id)
    REFERENCES campus_safe_zones (safe_zone_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.17 reviews: PK review_id; FKs fk_reviews_order, fk_reviews_reviewer (reviewer_id -> users.user_id),
--              fk_reviews_store, fk_reviews_product (product_id, NULL allowed)
CREATE TABLE reviews (
  review_id         INT AUTO_INCREMENT PRIMARY KEY,
  order_id          INT NOT NULL,
  reviewer_id       INT NOT NULL,
  store_id          INT NOT NULL,
  product_id        INT NULL DEFAULT NULL,
  rating            INT NOT NULL,
  comment           VARCHAR(500) NULL DEFAULT NULL,
  seller_reply      VARCHAR(500) NULL DEFAULT NULL,
  seller_replied_at TIMESTAMP NULL DEFAULT NULL,
  created_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_reviews_order FOREIGN KEY (order_id)
    REFERENCES orders (order_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_reviews_product FOREIGN KEY (product_id)
    REFERENCES products (product_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_reviews_reviewer FOREIGN KEY (reviewer_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_reviews_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.18 store_transactions: PK transaction_id; FKs fk_st_store, fk_st_order (order_id, NULL allowed)
CREATE TABLE store_transactions (
  transaction_id INT AUTO_INCREMENT PRIMARY KEY,
  store_id       INT NOT NULL,
  type           VARCHAR(20) NOT NULL,
  order_id       INT NULL DEFAULT NULL,
  description    VARCHAR(255) NOT NULL,
  amount         DECIMAL(10,2) NOT NULL,
  transacted_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_st_order FOREIGN KEY (order_id)
    REFERENCES orders (order_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_st_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT
);


-- ---------------------------------------------------------------------
-- PART B: frontend tables (1.19-1.39). Same rules as Part A.
-- ---------------------------------------------------------------------

-- B1. Catalog extras --------------------------------------------------

-- 1.19 tags (listing form "main tag" + "additional tags")
CREATE TABLE tags (
  tag_id  INT AUTO_INCREMENT PRIMARY KEY,
  name    VARCHAR(60) NOT NULL UNIQUE
);

-- 1.20 product_tags (junction products <-> tags)
CREATE TABLE product_tags (
  product_tag_id  INT AUTO_INCREMENT PRIMARY KEY,
  product_id      INT NOT NULL,
  tag_id          INT NOT NULL,
  is_main         INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_pt_product FOREIGN KEY (product_id)
    REFERENCES products (product_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pt_tag FOREIGN KEY (tag_id)
    REFERENCES tags (tag_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.21 wishlist_items (junction users <-> products: "Save to wishlist" heart)
CREATE TABLE wishlist_items (
  wishlist_item_id  INT AUTO_INCREMENT PRIMARY KEY,
  user_id           INT NOT NULL,
  product_id        INT NOT NULL,
  saved_at          TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_wi_user FOREIGN KEY (user_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_wi_product FOREIGN KEY (product_id)
    REFERENCES products (product_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- B2. Store profile and money -----------------------------------------

-- 1.22 store_contacts (vendor page contacts, store settings: Facebook, Instagram, 2nd contact)
CREATE TABLE store_contacts (
  contact_id    INT AUTO_INCREMENT PRIMARY KEY,
  store_id      INT NOT NULL,
  contact_type  VARCHAR(20) NOT NULL,  -- phone | email | facebook | instagram
  label         VARCHAR(100) NULL,     -- e.g. 'Contact person: Liza Cruz'
  value         VARCHAR(190) NOT NULL,
  CONSTRAINT fk_sc_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.23 store_images (store logo, banner, showcase photos)
CREATE TABLE store_images (
  store_image_id  INT AUTO_INCREMENT PRIMARY KEY,
  store_id        INT NOT NULL,
  image_type      VARCHAR(20) NOT NULL,  -- logo | banner | showcase
  path            VARCHAR(255) NOT NULL,
  sort_order      INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_si_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.24 payment_methods (seller/vendor settings: e-wallet or bank account for payouts)
CREATE TABLE payment_methods (
  payment_method_id  INT AUTO_INCREMENT PRIMARY KEY,
  store_id           INT NOT NULL,
  provider           VARCHAR(20) NOT NULL,  -- gcash | maya | bank
  account_name       VARCHAR(150) NOT NULL,
  account_number     VARCHAR(50) NOT NULL,
  is_default         INT NOT NULL DEFAULT 0,
  created_at         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pm_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.25 payout_requests (seller "Payout" / vendor "Payouts": request money out of balance)
CREATE TABLE payout_requests (
  payout_id          INT AUTO_INCREMENT PRIMARY KEY,
  payment_method_id  INT NOT NULL,
  amount             DECIMAL(10,2) NOT NULL,
  note               VARCHAR(255) NULL,
  status             VARCHAR(20) NOT NULL DEFAULT 'pending',  -- pending | approved | paid | rejected
  requested_at       TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  processed_by       INT NULL,                                -- -> users.user_id (admin)
  processed_at       TIMESTAMP NULL,
  CONSTRAINT fk_pr_method FOREIGN KEY (payment_method_id)
    REFERENCES payment_methods (payment_method_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pr_admin FOREIGN KEY (processed_by)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.26 promotions (seller "Promotions": % off selected products for a period)
CREATE TABLE promotions (
  promotion_id      INT AUTO_INCREMENT PRIMARY KEY,
  store_id          INT NOT NULL,
  name              VARCHAR(150) NOT NULL,
  description       VARCHAR(255) NULL,
  discount_percent  DECIMAL(5,2) NOT NULL,
  starts_at         TIMESTAMP NULL,
  ends_at           TIMESTAMP NULL,
  created_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_promo_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.27 promotion_products (junction promotions <-> products)
CREATE TABLE promotion_products (
  promotion_product_id  INT AUTO_INCREMENT PRIMARY KEY,
  promotion_id          INT NOT NULL,
  product_id            INT NOT NULL,
  CONSTRAINT fk_pp_promotion FOREIGN KEY (promotion_id)
    REFERENCES promotions (promotion_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pp_product FOREIGN KEY (product_id)
    REFERENCES products (product_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.28 vouchers (vendor "Promotions" codes, and the cart's promo code box e.g. GCFY10)
CREATE TABLE vouchers (
  voucher_id      INT AUTO_INCREMENT PRIMARY KEY,
  store_id        INT NULL,                               -- NULL = platform-wide
  code            VARCHAR(30) NOT NULL UNIQUE,
  title           VARCHAR(150) NOT NULL,
  discount_type   VARCHAR(20) NOT NULL,                   -- percent | fixed
  discount_value  DECIMAL(10,2) NOT NULL,
  min_purchase    DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  usage_limit     INT NULL,                               -- NULL = unlimited
  starts_at       TIMESTAMP NULL,
  ends_at         TIMESTAMP NULL,                         -- NULL = ongoing
  created_at      TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_voucher_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.29 voucher_redemptions (a voucher used on an order; at most one voucher per order)
CREATE TABLE voucher_redemptions (
  redemption_id    INT AUTO_INCREMENT PRIMARY KEY,
  voucher_id       INT NOT NULL,
  order_id         INT NOT NULL UNIQUE,                    -- at most one voucher per order
  discount_amount  DECIMAL(10,2) NOT NULL,
  redeemed_at      TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_vr_voucher FOREIGN KEY (voucher_id)
    REFERENCES vouchers (voucher_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_vr_order FOREIGN KEY (order_id)
    REFERENCES orders (order_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- B3. Communication ---------------------------------------------------

-- 1.30 conversations (Messages inbox: one thread between a buyer and a store)
CREATE TABLE conversations (
  conversation_id  INT AUTO_INCREMENT PRIMARY KEY,
  buyer_id         INT NOT NULL,                          -- -> users.user_id
  store_id         INT NOT NULL,                          -- -> stores.store_id
  product_id       INT NULL,                              -- -> products.product_id
  created_at       TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_conv_buyer FOREIGN KEY (buyer_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_conv_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_conv_product FOREIGN KEY (product_id)
    REFERENCES products (product_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.31 messages
CREATE TABLE messages (
  message_id       INT AUTO_INCREMENT PRIMARY KEY,
  conversation_id  INT NOT NULL,
  sender_id        INT NOT NULL,                          -- -> users.user_id
  body             VARCHAR(1000) NOT NULL,
  sent_at          TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  read_at          TIMESTAMP NULL,
  CONSTRAINT fk_msg_conversation FOREIGN KEY (conversation_id)
    REFERENCES conversations (conversation_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_msg_sender FOREIGN KEY (sender_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.32 user_blocks (chat "Block": a user blocks another user; self M:N)
CREATE TABLE user_blocks (
  block_id    INT AUTO_INCREMENT PRIMARY KEY,
  blocker_id  INT NOT NULL,                              -- -> users.user_id
  blocked_id  INT NOT NULL,                              -- -> users.user_id
  created_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ub_blocker FOREIGN KEY (blocker_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_ub_blocked FOREIGN KEY (blocked_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.33 notifications (the bell in the header)
CREATE TABLE notifications (
  notification_id  INT AUTO_INCREMENT PRIMARY KEY,
  user_id          INT NOT NULL,
  type             VARCHAR(30) NOT NULL,                  -- order | message | review | system
  title            VARCHAR(150) NOT NULL,
  message          VARCHAR(255) NOT NULL,
  link_url         VARCHAR(255) NULL,
  is_read          INT NOT NULL DEFAULT 0,
  archived_at      TIMESTAMP NULL DEFAULT NULL,
  created_at       TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_notif_user FOREIGN KEY (user_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.34 user_preferences (vendor user settings: notification switches; profile banner color)
CREATE TABLE user_preferences (
  user_id           INT PRIMARY KEY,                      -- is both PK and FK
  notify_orders     INT NOT NULL DEFAULT 1,
  notify_low_stock  INT NOT NULL DEFAULT 1,
  banner_color      VARCHAR(20) NULL,
  CONSTRAINT fk_up_user FOREIGN KEY (user_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- B4. Moderation and support (Platform Administration) ----------------

-- 1.35 store_reports (vendor page "Report": for admin moderation)
CREATE TABLE store_reports (
  report_id    INT AUTO_INCREMENT PRIMARY KEY,
  reporter_id  INT NOT NULL,                              -- -> users.user_id
  store_id     INT NOT NULL,                              -- -> stores.store_id
  product_id   INT NULL,                                  -- -> products.product_id
  reason       VARCHAR(60) NOT NULL,                      -- e.g. 'Late Meetup'
  details      VARCHAR(500) NULL,
  status       VARCHAR(20) NOT NULL DEFAULT 'open',       -- open | resolved | dismissed
  created_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  resolved_by  INT NULL,                                  -- -> users.user_id (admin)
  resolved_at  TIMESTAMP NULL,
  CONSTRAINT fk_sr_reporter FOREIGN KEY (reporter_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_sr_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_sr_product FOREIGN KEY (product_id)
    REFERENCES products (product_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_sr_resolver FOREIGN KEY (resolved_by)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.36 support_tickets (Support > Contact form)
CREATE TABLE support_tickets (
  ticket_id    INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NULL,                                  -- -> users.user_id (guests can send)
  name         VARCHAR(160) NOT NULL,
  email        VARCHAR(190) NOT NULL,
  sender_role  VARCHAR(20) NOT NULL,                      -- student | faculty | vendor | guest
  subject      VARCHAR(150) NOT NULL,
  message      VARCHAR(2000) NOT NULL,
  status       VARCHAR(20) NOT NULL DEFAULT 'open',       -- open | answered | closed
  admin_reply  TEXT NULL,
  replied_at   TIMESTAMP NULL DEFAULT NULL,
  created_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ticket_user FOREIGN KEY (user_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- B5. Organizations ---------------------------------------------------

-- 1.37 organizations (/organizations pages; org profile, store linkage)
CREATE TABLE organizations (
  organization_id  INT AUTO_INCREMENT PRIMARY KEY,
  college_id       INT NULL,                              -- -> colleges.college_id
  store_id         INT NULL UNIQUE,                       -- -> stores.store_id (the org's shop)
  slug             VARCHAR(60) NOT NULL UNIQUE,           -- e.g. 'ccssc'
  short_name       VARCHAR(100) NOT NULL,
  full_name        VARCHAR(255) NOT NULL,
  description      VARCHAR(1000) NULL,
  cover_image      VARCHAR(255) NULL,
  adviser_name     VARCHAR(150) NULL,
  members_note     VARCHAR(150) NULL,
  cover_path       VARCHAR(255) NULL,                     -- Part C: cover photo on the org page
  CONSTRAINT fk_org_college FOREIGN KEY (college_id)
    REFERENCES colleges (college_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_org_store FOREIGN KEY (store_id)
    REFERENCES stores (store_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.38 organization_events
CREATE TABLE organization_events (
  event_id         INT AUTO_INCREMENT PRIMARY KEY,
  organization_id  INT NOT NULL,
  name             VARCHAR(150) NOT NULL,
  event_date       DATE NULL,
  description      VARCHAR(500) NULL,                    -- Part C: event-card text
  thumbnail_path  VARCHAR(255) NULL,                    -- Part C: event-card photo
  CONSTRAINT fk_oe_org FOREIGN KEY (organization_id)
    REFERENCES organizations (organization_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 1.39 college_services (the "services" list on an org page, per college)
CREATE TABLE college_services (
  service_id  INT AUTO_INCREMENT PRIMARY KEY,
  college_id  INT NOT NULL,
  name        VARCHAR(100) NOT NULL,
  CONSTRAINT fk_cs_college FOREIGN KEY (college_id)
    REFERENCES colleges (college_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- ---------------------------------------------------------------------
-- PART C: Returns & Refunds (1.40). Same rules as Part A and B.
-- ---------------------------------------------------------------------

-- 1.40 order_returns (buyer "Return / Refund" on a completed order; seller or admin decides)
--   Flow: requested -> approved -> refunded,  or  requested -> rejected
--   The refund money is a negative 'refund' row in store_transactions (the ledger), never an edit.
CREATE TABLE order_returns (
  return_id      INT AUTO_INCREMENT PRIMARY KEY,
  order_id       INT NOT NULL UNIQUE,                     -- -> orders.order_id (1:1: one return per order)
  reason         VARCHAR(60) NOT NULL,                    -- e.g. 'Item not as described'
  details        VARCHAR(500) NULL,
  status         VARCHAR(20) NOT NULL DEFAULT 'requested', -- requested | approved | rejected | refunded
  seller_note    VARCHAR(255) NULL,
  refund_amount  DECIMAL(10,2) NOT NULL DEFAULT 0.00,     -- snapshot, set when refunded
  requested_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  resolved_by    INT NULL,                                -- -> users.user_id (seller or admin)
  resolved_at    TIMESTAMP NULL,
  CONSTRAINT fk_ret_order FOREIGN KEY (order_id)
    REFERENCES orders (order_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_ret_resolver FOREIGN KEY (resolved_by)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- ---------------------------------------------------------------------
-- 2. SAMPLE DATA (INSERT, parents first, otherwise error 1452)
--    Passwords hashed with bcrypt for login with password: password
-- ---------------------------------------------------------------------

-- 2.1 campuses
INSERT INTO campuses (campus_id, name) VALUES
(1, 'Main'),
(2, 'Annex');

-- 2.2 colleges
INSERT INTO colleges (college_id, code, name, description, banner_path) VALUES
(1, 'CCS', 'College of Computer Studies', 'Center of excellence in computing, information technology, and multimedia education.', NULL),
(2, 'CBA', 'College of Business and Accountancy', 'Center of excellence in business management, accountancy, and customs administration.', NULL),
(3, 'CAHS', 'College of Allied Health Studies', 'Center of excellence in nursing, midwifery, and allied health sciences.', NULL),
(4, 'CEAS', 'College of Education, Arts, and Sciences', 'Center of excellence in teacher education, communication, arts, mathematics, and natural sciences.', NULL),
(5, 'CHTM', 'College of Hospitality and Tourism Management', 'Center of excellence in hospitality operations, culinary arts, and tourism management.', NULL),
(6, 'IGS', 'Institute of Graduate Studies', 'Advanced academic, management, and research graduate programs.', NULL),
(7, 'NSTP', 'National Service Training Program', 'Civic welfare, literacy training, and community engagement for students.', NULL),
(8, 'ODL-VTE', 'Open and Distance Learning / Vocational and Technical Education', 'Flexible distance learning and technical-vocational skills development.', NULL);

-- 2.3 departments
INSERT INTO departments (department_id, college_id, name) VALUES
-- CCS (1)
(1, 1, 'BS Information Technology (BSIT)'),
(3, 1, 'BS Computer Science (BSCS)'),
(4, 1, 'BS Entertainment and Multimedia Computing (BSEMC)'),
-- CBA (2)
(2, 2, 'BS Accountancy'),
(5, 2, 'BS Customs Administration'),
(6, 2, 'BSBA – Financial Management'),
(7, 2, 'BSBA – Human Resource Management'),
(8, 2, 'BSBA – Marketing Management'),
-- CAHS (3)
(9, 3, 'BS Nursing'),
(10, 3, 'BS Midwifery'),
-- CEAS (4)
(11, 4, 'BA Communication'),
(12, 4, 'Bachelor of Culture and Arts Education'),
(13, 4, 'Bachelor of Early Childhood Education'),
(14, 4, 'Bachelor of Elementary Education'),
(15, 4, 'Bachelor of Physical Education'),
(16, 4, 'BSEd – English'),
(17, 4, 'BSEd – Filipino'),
(18, 4, 'BSEd – Mathematics'),
(19, 4, 'BSEd – Science'),
(20, 4, 'BSEd – Social Studies'),
-- CHTM (5)
(21, 5, 'BS Hospitality Management (BSHM)'),
(22, 5, 'BS Tourism Management (BSTM)'),
-- IGS (6)
(23, 6, 'MA Education'),
(24, 6, 'MA Nursing'),
(25, 6, 'Master in Business Management'),
(26, 6, 'Master in Public Administration'),
-- NSTP (7)
(27, 7, 'National Service Training Program (NSTP)'),
-- ODL-VTE (8)
(28, 8, 'Open and Distance Learning / Vocational and Technical Education');

-- 2.4 vendor_types
INSERT INTO vendor_types (vendor_type_id, name) VALUES
(1, 'Printing'),
(2, 'Food'),
(3, 'Retail'),
(4, '2nd Hand Items'),
(5, 'Digital Products and Services'),
(6, 'Electronics and Computer Parts'),
(7, 'School-Partnered Vendors'),
(8, 'School Books');

-- 2.5 categories
INSERT INTO categories (category_id, parent_id, name, kind) VALUES
(1, NULL, 'Tech Items', 'merchandise'),
(2, NULL, 'School Supplies', 'essential'),
(3, NULL, 'School Uniform', 'merchandise'),
(4, NULL, 'School Books', 'merchandise'),
(5, NULL, 'Digital Services', 'service');

-- 2.6 campus_safe_zones
INSERT INTO campus_safe_zones (safe_zone_id, campus_id, name, is_active) VALUES
(1, 1, 'Library Lobby', 1),
(2, 1, 'Student Center', 1),
(3, 2, 'Annex Guard House', 1);

-- 2.7 users
-- password hash for all users: 'password'
INSERT INTO users (user_id, first_name, last_name, email, email_verified_at, password, remember_token, created_at, updated_at, username, student_id_number, phone, user_type, year_level, bio, profile_photo_path, campus_id, department_id, is_admin, status) VALUES
(1, 'Buyer', 'User', 'buyer@test.com', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'buyer_demo', '2026-00001', '09170000001', 'student', 2, 'Demo student buyer account', NULL, 1, 1, 0, 'active'),
(2, 'Seller', 'User', 'seller@test.com', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'seller_demo', '2026-00002', '09170000002', 'student', 3, 'Demo student seller account', NULL, 1, 1, 0, 'active'),
(3, 'Vendor', 'User', 'vendor@test.com', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'vendor_demo', NULL, '09170000003', 'vendor', NULL, 'Demo commercial vendor account', NULL, 1, NULL, 0, 'active'),
(4, 'Admin', 'User', 'admin@test.com', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'admin_demo', NULL, '09170000004', 'faculty', NULL, 'Demo platform administrator', NULL, 1, NULL, 1, 'active'),
(5, 'Developer', 'User', 'developer@test.com', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'dev_demo', NULL, '09170000005', 'student', 4, 'Demo developer account', NULL, 1, 1, 0, 'active'),
(6, 'Platform', 'Admin', 'admin@gordoncollege.edu.ph', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'gc_admin', NULL, '09180000006', 'faculty', NULL, 'Gordon College official platform admin', NULL, 1, NULL, 1, 'active'),
(7, 'Ana', 'Reyes', 'ana.reyes@gordoncollege.edu.ph', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'ana_reyes', '2024-00101', '09180000007', 'student', 2, '2nd Year BSIT Student', NULL, 1, 1, 0, 'active'),
(8, 'Ben', 'Santos', 'ben.santos@gordoncollege.edu.ph', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'ben_santos', '2023-00102', '09180000008', 'student', 3, '3rd Year BSIT Student', NULL, 1, 1, 0, 'active'),
(9, 'Carla', 'Cruz', 'carla.cruz@gordoncollege.edu.ph', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'carla_cruz', NULL, '09180000009', 'vendor', NULL, 'Partnered vendor supplier', NULL, 1, NULL, 0, 'active'),
(10, 'Dan', 'Lim', 'dan.lim@gordoncollege.edu.ph', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'dan_lim', '2022-00103', '09180000010', 'student', 4, '4th Year Accountancy Student', NULL, 1, 2, 0, 'active'),
(11, 'Pia', 'Garcia', 'pia.garcia@gordoncollege.edu.ph', NULL, '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'pia_garcia', '2025-00104', '09180000011', 'student', 1, 'Incoming freshman student', NULL, 2, 2, 0, 'pending'),
(12, 'Rico', 'Tan', 'rico.tan@gordoncollege.edu.ph', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'rico_tan', '2024-00105', '09180000012', 'student', 2, 'Account pending administrative review', NULL, 1, 1, 0, 'suspended'),
(13, 'Rizal', 'Print', 'rizalprint.demo@gmail.com', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'rizal_print', NULL, '09180000013', 'vendor', NULL, 'Commercial print vendor (pending approval)', NULL, NULL, NULL, 0, 'pending'),
(14, 'Daniel', 'Nacionales', 'daniel.nacionales@gordoncollege.edu.ph', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'daniel_n', '2023-00114', '09180000014', 'student', 3, 'BSIT Student and Gadget Enthusiast', NULL, 1, 1, 0, 'active'),
(15, 'EduStore', 'Hub', 'edustorehub@vendors.gcfy.test', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'edustore_hub', NULL, '09180000015', 'vendor', NULL, 'Approved vendor for school supplies', NULL, 1, NULL, 0, 'active'),
(16, 'Uniform', 'Center', 'uniformcenter@vendors.gcfy.test', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'uniform_center', NULL, '09180000016', 'vendor', NULL, 'Official Gordon College uniform supplier', NULL, 1, NULL, 0, 'active'),
(17, 'Bookish', 'Corner', 'bookishcorner@vendors.gcfy.test', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'bookish_corner', NULL, '09180000017', 'vendor', NULL, 'Textbooks and academic literature supplier', NULL, 1, NULL, 0, 'active'),
(18, 'Gadget', 'World', 'gadgetworld@vendors.gcfy.test', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'gadget_world', NULL, '09180000018', 'vendor', NULL, 'Electronic accessories supplier', NULL, 1, NULL, 0, 'active'),
(19, 'Campus', 'Thrift', 'campus.thrift@gordoncollege.edu.ph', '2026-11-10 03:58:37', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 03:58:37', '2026-11-10 03:58:37', 'campus_thrift', '2022-00119', '09180000019', 'student', 4, 'Pre-loved student essentials marketplace', NULL, 1, 2, 0, 'active'),
(20, 'John', 'Jacobo', '202510258@gordoncollege.edu.ph', NULL, '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-10 04:04:51', '2026-11-10 04:04:51', 'john_jacobo', '2025-10258', '09180000020', 'student', 1, 'BSIT Student', NULL, 1, 1, 0, 'pending'),
(21, 'Mia', 'Santos', 'mia.santos@example.com', '2026-11-25 00:00:00', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-25 00:00:00', '2026-11-25 00:00:00', 'mia_santos_vendor', NULL, '+63917111111', 'vendor', NULL, NULL, NULL, 1, NULL, 0, 'active'),
(22, 'Dianne', 'Cruz', 'designhub@example.com', '2026-11-25 00:00:00', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-25 00:00:00', '2026-11-25 00:00:00', 'dianne_cruz_vendor', NULL, '+63917100003', 'vendor', NULL, NULL, NULL, 1, NULL, 0, 'active'),
(23, 'Marco', 'Reyes', 'techgear@example.com', '2026-11-25 00:00:00', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-25 00:00:00', '2026-11-25 00:00:00', 'marco_reyes_vendor', NULL, '+63917100004', 'vendor', NULL, NULL, NULL, 1, NULL, 0, 'active'),
(24, 'Karen', 'Lim', 'printcopy@example.com', '2026-11-25 00:00:00', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-25 00:00:00', '2026-11-25 00:00:00', 'karen_lim_vendor', NULL, '+63917100005', 'vendor', NULL, NULL, NULL, 1, NULL, 0, 'active'),
(25, 'Grace', 'Villanueva', 'thriftshop@example.com', '2026-11-25 00:00:00', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-25 00:00:00', '2026-11-25 00:00:00', 'grace_villanueva_vendor', NULL, '+63917100006', 'vendor', NULL, NULL, NULL, 1, NULL, 0, 'active'),
(26, 'Paolo', 'Mendoza', 'edustore@example.com', '2026-11-25 00:00:00', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-25 00:00:00', '2026-11-25 00:00:00', 'paolo_mendoza_vendor', NULL, '+63917100007', 'vendor', NULL, NULL, NULL, 1, NULL, 0, 'active'),
(27, 'Jose Ramon', 'Dela Cruz', 'creativeprints@example.com', '2026-11-25 00:00:00', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-25 00:00:00', '2026-11-25 00:00:00', 'jose_dela_cruz_vendor', NULL, '+63917100008', 'vendor', NULL, NULL, NULL, 1, NULL, 0, 'active'),
(28, 'Leo', 'Santos', 'gadgetrescue@example.com', '2026-11-25 00:00:00', '$2y$12$q7u.C/LrUb43ssrl67FUiuzC3insh3DAvpe1be9uayECLfdSMycMa', NULL, '2026-11-25 00:00:00', '2026-11-25 00:00:00', 'leo_santos_vendor', NULL, '+63917100009', 'vendor', NULL, NULL, NULL, 1, NULL, 0, 'active');

-- 2.8 stores (mockup's 6 sellers / vendors)
INSERT INTO stores (store_id, owner_user_id, store_name, description, default_meetup_zone_id, status, created_at, updated_at) VALUES
(1, 14, 'Daniel Nacionales', 'Computer Studies student selling quality gadgets and accessories.', 1, 'active', '2026-11-10 03:58:37', '2026-11-10 03:58:37'),
(2, 15, 'EduStore Hub', 'School supplies and calculators for every course.', 1, 'active', '2026-11-10 03:58:37', '2026-11-10 03:58:37'),
(3, 16, 'Uniform Center', 'Official uniforms, blazers, and lab gowns for Gordon College students.', 1, 'active', '2026-11-10 03:58:37', '2026-11-10 03:58:37'),
(4, 17, 'Bookish Corner', 'Curated textbooks and reference materials across disciplines.', 1, 'active', '2026-11-10 03:58:37', '2026-11-10 03:58:37'),
(5, 18, 'Gadget World', 'Student-friendly peripherals, power banks, and desk setups.', 1, 'active', '2026-11-10 03:58:37', '2026-11-10 03:58:37'),
(6, 19, 'Campus Thrift', 'Pre-loved books, uniforms, and student essentials in great shape.', 1, 'active', '2026-11-10 03:58:37', '2026-11-10 03:58:37'),
(7, 3, 'GC MarketPlace', 'High-quality second hand items for Gordon College students. Verified physical meet up location for stock inspection & pickup.', 1, 'active', '2026-11-25 00:00:00', '2026-11-25 00:00:00'),
(8, 21, 'Gordon College Bookstore', 'Affordable reviewers, textbooks and school supplies for CCS students. Pick-up only, no shipping.', 3, 'active', '2026-11-25 00:00:00', '2026-11-25 00:00:00'),
(9, 22, 'Digital Design Hub', 'Design services, ID layouts and tarpaulin prints for student orgs. Turnaround in 2-3 days.', 1, 'active', '2026-11-25 00:00:00', '2026-11-25 00:00:00'),
(10, 23, 'Campus Tech Gear', 'Second-hand laptops, peripherals and computer parts. Every unit is bench-tested before release.', 3, 'active', '2026-11-25 00:00:00', '2026-11-25 00:00:00'),
(11, 24, 'GC Print & Copy', 'Campus print shop: soft binding, lamination, photocopying and print-to-order thesis files.', 1, 'active', '2026-11-25 00:00:00', '2026-11-25 00:00:00'),
(12, 25, 'Student Thrift Shop', 'Pre-loved uniforms, PE shirts and department orgs shirts. All items washed and ready to wear.', 1, 'active', '2026-11-25 00:00:00', '2026-11-25 00:00:00'),
(13, 26, 'EduStore Supplies', 'School-partnered school supplies store. Uniforms, reviewers and laboratory materials at student prices.', 1, 'active', '2026-11-25 00:00:00', '2026-11-25 00:00:00'),
(14, 27, 'Creative Prints', 'Large-format printing, stickers, tarpaulins and org merch. Walk-in or online order, pick-up at campus.', 3, 'active', '2026-11-25 00:00:00', '2026-11-25 00:00:00'),
(15, 28, 'Gadget Rescue', 'Phone repair, laptop re-pasting, and pre-owned gadgets with 30-day shop warranty.', 1, 'active', '2026-11-25 00:00:00', '2026-11-25 00:00:00');

-- 2.9 vendor_profiles (commercial vendors)
INSERT INTO vendor_profiles (store_id, company_name, business_address, vendor_type_id) VALUES
(2, 'EduStore Hub', 'Olongapo City', 3),
(3, 'Uniform Center', 'Olongapo City', 3),
(4, 'Bookish Corner', 'Olongapo City', 3),
(5, 'Gadget World', 'Olongapo City', 3),
(7, 'GC MarketPlace', 'Olongapo City Sports Complex, Gordon College, Olongapo City, Zambales', 4),
(8, 'Gordon College Bookstore', 'Annex Building, Gordon College, Olongapo City, Zambales', 8),
(9, 'Digital Design Hub', 'Gordon College Main Campus, Olongapo City, Zambales', 5),
(10, 'Campus Tech Gear', 'Annex Building, Gordon College, Olongapo City, Zambales', 6),
(11, 'GC Print & Copy', 'Gordon College Main Campus, Olongapo City, Zambales', 7),
(12, 'Student Thrift Shop', 'Gordon College Atrium, Olongapo City, Zambales', 4),
(13, 'EduStore Supplies', 'Gordon College Main Campus, Olongapo City, Zambales', 7),
(14, 'Creative Prints', 'Annex Building, Gordon College, Olongapo City, Zambales', 5),
(15, 'Gadget Rescue', 'Gordon College Main Campus, Olongapo City, Zambales', 6);

-- 2.10 products (the 12 mockup catalog products)
INSERT INTO products (product_id, store_id, category_id, name, description, price, product_type, stock_count, low_stock_threshold, trade_mode, item_condition, course_code_tag, campus_availability, meetup_zone_id, security_deposit_amount, status, posted_at, updated_at) VALUES
(1, 1, 1, 'Buds 2 Pro TWS Bluetooth 5.4', 'Wireless Smart Earphone Touch Control Noise Reduction Wireless', 120.00, 'physical', 10, 5, 'sale', 'annotated_good', 'CCS101', 'main', 1, 0.00, 'active', '2026-10-23 16:00:00', '2026-11-10 03:58:37'),
(2, 2, 2, 'Spiral Notebook Set (5-Pack)', 'High-grade ruled paper, durable plastic cover, college-ruled.', 45.00, 'physical', 10, 5, 'sale', 'brand_new', 'GEN001', 'main', 1, 0.00, 'active', '2026-10-20 16:00:00', '2026-11-10 03:58:37'),
(3, 3, 3, 'Official College Blazer', 'Navy blue blazer, tailored fit, official college seal embroidery.', 850.00, 'physical', 10, 5, 'sale', 'annotated_good', 'UNI001', 'main', 1, 0.00, 'active', '2026-10-18 16:00:00', '2026-11-10 03:58:37'),
(4, 4, 4, 'Organic Chemistry 9th Ed.', 'Comprehensive textbook with practice problems and molecular model guide.', 650.00, 'physical', 10, 5, 'sale', 'annotated_good', 'CHM101', 'main', 1, 0.00, 'active', '2026-10-19 16:00:00', '2026-11-10 03:58:37'),
(5, 2, 2, 'Mechanical Pencil 0.5mm', 'Comfortable rubber grip, preloaded with HB lead, metallic body.', 25.00, 'physical', 10, 5, 'sale', 'brand_new', 'GEN002', 'main', 1, 0.00, 'active', '2026-10-21 16:00:00', '2026-11-10 03:58:37'),
(6, 5, 1, 'Silent Click Wireless Mouse', '2.4GHz USB wireless optical mouse, noiseless clicks, ergonomic.', 350.00, 'physical', 10, 5, 'sale', 'annotated_good', 'CCS102', 'main', 1, 0.00, 'active', '2026-09-14 16:00:00', '2026-11-10 03:58:37'),
(7, 3, 3, 'White Laboratory Gown', 'High-quality cotton blend, knee-length, with two front pockets.', 450.00, 'physical', 10, 5, 'sale', 'brand_new', 'LAB001', 'main', 1, 0.00, 'active', '2026-10-14 16:00:00', '2026-11-10 03:58:37'),
(8, 4, 4, 'Calculus Early Transcendentals', 'Standard engineering textbook, includes online access code.', 1500.00, 'physical', 10, 5, 'sale', 'annotated_good', 'MTH201', 'main', 1, 0.00, 'active', '2026-07-31 16:00:00', '2026-11-10 03:58:37'),
(9, 5, 1, 'Portable Power Bank 10k', 'Fast charging, dual USB ports, slim design for portability.', 600.00, 'physical', 10, 5, 'sale', 'brand_new', 'GEN003', 'main', 1, 0.00, 'active', '2026-10-17 16:00:00', '2026-11-10 03:58:37'),
(10, 2, 2, 'Scientific Calculator FX-991', 'Advanced functions for engineering and science students.', 1100.00, 'physical', 10, 5, 'sale', 'annotated_good', 'ENG101', 'main', 1, 0.00, 'active', '2026-10-18 16:00:00', '2026-11-10 03:58:37'),
(11, 5, 1, 'Ergonomic Laptop Stand', 'Adjustable aluminum stand to prevent neck strain.', 750.00, 'physical', 10, 5, 'sale', 'brand_new', 'GEN004', 'main', 1, 0.00, 'active', '2026-10-14 16:00:00', '2026-11-10 03:58:37'),
(12, 2, 2, 'Architectural Drafting Set', 'Complete set including T-square, triangles, and compass.', 1800.00, 'physical', 0, 5, 'sale', 'annotated_good', 'ARC101', 'main', 1, 0.00, 'active', '2026-10-09 16:00:00', '2026-11-10 03:58:37'),
(101, 7, 5, 'Hardbound Thesis Printing', 'Premium hardbound binding with gold stamping. High-quality archival paper.', 450.00, 'service', 15, 5, 'sale', NULL, 'Printing & Document', 'main', 1, 0.00, 'active', '2026-09-12 09:00:00', '2026-11-25 00:00:00'),
(102, 7, 5, 'Soft-bound Research Paper', 'Standard soft-bound binding for term papers and reports.', 120.00, 'service', 15, 5, 'sale', NULL, 'Printing & Document', 'main', 1, 0.00, 'active', '2026-09-25 09:00:00', '2026-11-25 00:00:00'),
(201, 8, 3, 'Official School Uniform Set', 'Complete set including polo and slacks. High-quality fabric.', 1200.00, 'physical', 15, 5, 'sale', 'brand_new', 'Uniform', 'annex', 3, 0.00, 'active', '2026-08-30 09:00:00', '2026-11-25 00:00:00'),
(202, 8, 3, 'CCS Department T-Shirt', 'Official CCS department shirt. Cotton blend, breathable.', 350.00, 'physical', 1, 5, 'sale', 'brand_new', 'Uniform', 'annex', 3, 0.00, 'active', '2026-07-14 09:00:00', '2026-11-25 00:00:00'),
(301, 9, 5, 'Tarpaulin Layout & Print', 'High-resolution layout and print for events and orgs.', 800.00, 'service', 15, 5, 'sale', NULL, 'Printing & Document', 'main', 1, 0.00, 'active', '2026-10-05 09:00:00', '2026-11-25 00:00:00'),
(302, 9, 5, 'ID Lace Custom Design', 'Customized Lanyard design and printing for organizations.', 150.00, 'service', 15, 5, 'sale', NULL, 'Printing & Document', 'main', 1, 0.00, 'active', '2026-09-18 09:00:00', '2026-11-25 00:00:00'),
(401, 10, 1, 'Laptop Screen Replacement', 'Professional screen replacement for various laptop models.', 2500.00, 'physical', 15, 5, 'sale', 'brand_new', 'Tech Repair', 'annex', 3, 0.00, 'active', '2026-08-21 09:00:00', '2026-11-25 00:00:00'),
(402, 10, 1, 'Refurbished Mechanical Keyboard', 'Cleaned and tested mechanical keyboard. Blue switches.', 1100.00, 'physical', 0, 5, 'sale', 'like_new', 'Tech Gear', 'annex', 3, 0.00, 'sold', '2026-10-09 09:00:00', '2026-11-25 00:00:00'),
(501, 11, 5, 'Bulk Photocopying Service', 'Fast and affordable bulk copying for student reviewers.', 2.00, 'service', 15, 5, 'sale', NULL, 'Printing & Document', 'main', 1, 0.00, 'active', '2026-09-08 09:00:00', '2026-11-25 00:00:00'),
(502, 11, 5, 'Lamination Service', 'High-quality lamination for IDs and important documents.', 25.00, 'service', 15, 5, 'sale', NULL, 'Printing & Document', 'main', 1, 0.00, 'active', '2026-08-11 09:00:00', '2026-11-25 00:00:00'),
(601, 12, 3, 'Pre-loved PE Uniform', 'Cleaned PE uniform, slightly used. Medium size.', 200.00, 'physical', 15, 5, 'sale', 'annotated_good', 'Uniform', 'main', 1, 0.00, 'active', '2026-10-12 09:00:00', '2026-11-25 00:00:00'),
(602, 12, 2, 'Used Drafting Set', 'Complete drafting set for architecture students.', 500.00, 'physical', 1, 5, 'sale', 'like_new', 'School Supplies', 'main', 1, 0.00, 'active', '2026-07-27 09:00:00', '2026-11-25 00:00:00');

-- 2.11 product_images
INSERT INTO product_images (image_id, product_id, path, is_primary, sort_order) VALUES
(1, 1, '/images/productList/product-card/buds.jpg', 1, 0),
(2, 2, '/images/productList/product-card/notebook.jpg', 1, 0),
(3, 3, '/images/productList/product-card/blazer.jpg', 1, 0),
(4, 4, '/images/productList/product-card/chemistry.jpg', 1, 0),
(5, 5, '/images/productList/product-card/pencil.jpg', 1, 0),
(6, 6, '/images/productList/product-card/mouse.jpg', 1, 0),
(7, 7, '/images/productList/product-card/gown.jpg', 1, 0),
(8, 8, '/images/productList/product-card/calculus.jpg', 1, 0),
(9, 9, '/images/productList/product-card/powerbank.jpg', 1, 0),
(10, 10, '/images/productList/product-card/calculator.jpg', 1, 0),
(11, 11, '/images/productList/product-card/stand.jpg', 1, 0),
(12, 12, '/images/productList/product-card/drafting.jpg', 1, 0),
(13, 101, '/images/vendor/products/thesis-hard.jpg', 1, 0),
(14, 102, '/images/vendor/products/thesis-soft.jpg', 1, 0),
(15, 201, '/images/vendor/products/uniform-set.jpg', 1, 0),
(16, 202, '/images/vendor/products/ccs-shirt.jpg', 1, 0),
(17, 301, '/images/vendor/products/tarp-print.jpg', 1, 0),
(18, 302, '/images/vendor/products/id-lace.jpg', 1, 0),
(19, 401, '/images/vendor/products/screen-fix.jpg', 1, 0),
(20, 402, '/images/vendor/products/kb-refurb.jpg', 1, 0),
(21, 501, '/images/vendor/products/copy-service.jpg', 1, 0),
(22, 502, '/images/vendor/products/lamination.jpg', 1, 0),
(23, 601, '/images/vendor/products/pe-thrift.jpg', 1, 0),
(24, 602, '/images/vendor/products/draft-set.jpg', 1, 0);

-- 2.12 carts
INSERT INTO carts (cart_id, user_id, updated_at) VALUES
(1, 7, '2026-11-10 03:58:37'),
(2, 8, '2026-11-10 03:58:37'),
(3, 1, '2026-11-10 03:58:37');

-- 2.13 cart_items
INSERT INTO cart_items (cart_item_id, cart_id, product_id, quantity, added_at) VALUES
(1, 1, 1, 1, '2026-11-10 03:58:37'),
(2, 2, 2, 2, '2026-11-10 03:58:37'),
(3, 3, 6, 1, '2026-11-10 03:58:37');

-- 2.14 orders
INSERT INTO orders (order_id, order_number, buyer_id, store_id, status, payment_mode, platform_fee_amount, placed_at, completed_at) VALUES
(1, 'GC-2026-1101-0001', 7, 1, 'completed', 'cash', 0.00, '2026-11-10 11:58:37', '2026-11-10 03:58:37'),
(2, 'GC-2026-1102-0002', 8, 2, 'completed', 'cash', 0.00, '2026-11-10 11:58:37', '2026-11-10 03:58:37'),
(3, 'GC-2026-1103-0003', 10, 3, 'completed', 'cash', 0.00, '2026-11-10 11:58:37', '2026-11-10 03:58:37'),
(4, 'GC-2026-1105-0004', 7, 4, 'pending_meetup', 'cash', 0.00, '2026-11-10 11:58:37', NULL),
(5, 'GC-2026-1107-0005', 10, 5, 'to_pay', 'cash', 0.00, '2026-11-10 11:58:37', NULL),
(6, 'GC-2026-1108-0006', 8, 5, 'cancelled', 'cash', 0.00, '2026-11-10 11:58:37', NULL);

-- 2.15 order_items
INSERT INTO order_items (order_item_id, order_id, product_id, quantity, unit_price, security_deposit_amount) VALUES
(1, 1, 1, 1, 120.00, 0.00),
(2, 2, 2, 2, 45.00, 0.00),
(3, 2, 5, 1, 25.00, 0.00),
(4, 3, 3, 1, 850.00, 0.00),
(5, 4, 8, 1, 1500.00, 0.00),
(6, 5, 6, 1, 350.00, 0.00),
(7, 6, 9, 1, 600.00, 0.00);

-- 2.16 meetup_details
INSERT INTO meetup_details (order_id, premise_type, safe_zone_id, street_name, building_name, floor_number, room_number, off_campus_ack, scheduled_at, notes) VALUES
(1, 'school_premise', 1, NULL, NULL, NULL, NULL, 0, NULL, 'Meet near the main library turnstile'),
(2, 'school_premise', 1, NULL, NULL, NULL, NULL, 0, NULL, 'Meet outside the reading area'),
(3, 'school_premise', 1, NULL, NULL, NULL, NULL, 0, NULL, 'Pick-up at official booth'),
(4, 'school_premise', 1, NULL, NULL, NULL, NULL, 0, NULL, 'Pending schedule confirmation'),
(5, 'school_premise', 1, NULL, NULL, NULL, NULL, 0, NULL, 'Payment upon meet-up'),
(6, 'school_premise', 1, NULL, NULL, NULL, NULL, 0, NULL, 'Order cancelled by buyer');

-- 2.17 reviews
INSERT INTO reviews (review_id, order_id, reviewer_id, store_id, product_id, rating, comment, seller_reply, seller_replied_at, created_at) VALUES
(1, 1, 7, 1, 1, 5, 'Works great, met at the library lobby on time.', NULL, NULL, '2026-11-10 03:58:37'),
(2, 2, 8, 2, 2, 4, 'Good notebooks, the pencils are nice too.', NULL, NULL, '2026-11-10 03:58:37'),
(3, 3, 10, 3, 3, 4, 'Blazer fits well.', NULL, NULL, '2026-11-10 03:58:37');

-- 2.18 store_transactions
INSERT INTO store_transactions (transaction_id, store_id, type, order_id, description, amount, transacted_at) VALUES
(1, 1, 'sale', 1, 'Sale GC-2026-1101-0001', 120.00, '2026-11-10 11:58:37'),
(2, 2, 'sale', 2, 'Sale GC-2026-1102-0002', 115.00, '2026-11-10 11:58:37'),
(3, 3, 'sale', 3, 'Sale GC-2026-1103-0003', 850.00, '2026-11-10 11:58:37');


-- ---------------------------------------------------------------------
-- Part B Sample Data (2.19 - 2.39)
-- ---------------------------------------------------------------------

-- 2.19 tags
INSERT INTO tags (tag_id, name) VALUES
(1, 'School Supplies'),
(2, 'Electronics'),
(3, 'Apparel'),
(4, 'Books'),
(5, 'Services');

-- 2.20 product_tags (junction products <-> tags)
INSERT INTO product_tags (product_tag_id, product_id, tag_id, is_main) VALUES
(1, 1, 2, 1),
(2, 2, 1, 1),
(3, 3, 3, 1),
(4, 4, 4, 1),
(5, 5, 1, 1),
(6, 6, 2, 1),
(7, 7, 3, 1),
(8, 8, 4, 1),
(9, 9, 2, 1),
(10, 10, 2, 1);

-- 2.21 wishlist_items (users <-> products)
INSERT INTO wishlist_items (wishlist_item_id, user_id, product_id, saved_at) VALUES
(1, 1, 1, '2026-11-10 10:00:00'),
(2, 1, 3, '2026-11-10 10:05:00'),
(3, 2, 1, '2026-11-10 11:00:00'),
(4, 3, 2, '2026-11-10 12:00:00'),
(5, 7, 6, '2026-11-10 13:00:00');

-- 2.22 store_contacts
INSERT INTO store_contacts (contact_id, store_id, contact_type, label, value) VALUES
(1, 1, 'phone', 'Direct Call / SMS', '09171234567'),
(2, 1, 'facebook', 'Official Facebook Page', 'facebook.com/techhaven'),
(3, 2, 'phone', 'Shop Mobile', '09189876543'),
(4, 2, 'instagram', 'Official IG', 'instagram.com/craftcorner'),
(5, 3, 'email', 'Customer Support', 'sales@campusthrift.ph');

INSERT INTO store_contacts (contact_id, store_id, contact_type, label, value) VALUES
(6, 7, 'phone', 'Samantha Manalac', '+63903944856'),
(7, 7, 'phone', 'Samantha Manalac', '+63903944857'),
(8, 7, 'email', 'Samantha Manalac', 'samanthalmanalac@example.com'),
(9, 8, 'phone', 'Mia Santos', '+63917111111'),
(10, 8, 'email', 'Mia Santos', 'mia.santos@example.com'),
(11, 9, 'phone', 'Dianne Cruz', '+63917100003'),
(12, 9, 'email', 'Dianne Cruz', 'designhub@example.com'),
(13, 10, 'phone', 'Marco Reyes', '+63917100004'),
(14, 10, 'email', 'Marco Reyes', 'techgear@example.com'),
(15, 11, 'phone', 'Karen Lim', '+63917100005'),
(16, 11, 'email', 'Karen Lim', 'printcopy@example.com'),
(17, 12, 'phone', 'Grace Villanueva', '+63917100006'),
(18, 12, 'email', 'Grace Villanueva', 'thriftshop@example.com'),
(19, 13, 'phone', 'Paolo Mendoza', '+63917100007'),
(20, 13, 'email', 'Paolo Mendoza', 'edustore@example.com'),
(21, 14, 'phone', 'Jose Ramon Dela Cruz', '+63917100008'),
(22, 14, 'email', 'Jose Ramon Dela Cruz', 'creativeprints@example.com'),
(23, 15, 'phone', 'Leo Santos', '+63917100009'),
(24, 15, 'email', 'Leo Santos', 'gadgetrescue@example.com');

-- 2.23 store_images
INSERT INTO store_images (store_image_id, store_id, image_type, path, sort_order) VALUES
(1, 1, 'logo', '/images/vendor/logo-3.png', 0),
(2, 1, 'banner', '/images/vendor/banner-1.jpg', 0),
(3, 2, 'logo', '/images/vendor/logo-4.png', 0),
(4, 3, 'logo', '/images/vendor/logo-5.png', 0);

INSERT INTO store_images (store_image_id, store_id, image_type, path, sort_order) VALUES
(5, 7, 'logo', 'images/landingPage/LOGO/gc.png', 0),
(6, 7, 'banner', 'images/productList/productListBanner.jpg', 1),
(7, 7, 'showcase', 'images/landingPage/LOGO/gc.png', 2),
(8, 7, 'showcase', 'images/landingPage/gcBuilding.png', 3),
(9, 7, 'showcase', 'images/landingPage/gcSchool.jpg', 4),
(10, 8, 'logo', 'images/landingPage/LOGO/ccs.png', 0),
(11, 8, 'banner', 'images/productList/productListBanner.jpg', 1),
(12, 8, 'showcase', 'images/landingPage/gcBuilding.png', 2),
(13, 8, 'showcase', 'images/landingPage/gcSchool.jpg', 3),
(14, 9, 'logo', 'images/vendor/logo-3.png', 0),
(15, 9, 'banner', 'images/productList/productListBanner.jpg', 1),
(16, 9, 'showcase', 'images/landingPage/gcBuilding.png', 2),
(17, 9, 'showcase', 'images/landingPage/gcSchool.jpg', 3),
(18, 10, 'logo', 'images/vendor/logo-4.png', 0),
(19, 10, 'banner', 'images/productList/productListBanner.jpg', 1),
(20, 10, 'showcase', 'images/landingPage/gcSchool.jpg', 2),
(21, 10, 'showcase', 'images/landingPage/gcBuilding.png', 3),
(22, 11, 'logo', 'images/vendor/logo-5.png', 0),
(23, 11, 'banner', 'images/productList/productListBanner.jpg', 1),
(24, 11, 'showcase', 'images/landingPage/gcBuilding.png', 2),
(25, 11, 'showcase', 'images/landingPage/gcSchool.jpg', 3),
(26, 12, 'logo', 'images/vendor/logo-6.png', 0),
(27, 12, 'banner', 'images/productList/productListBanner.jpg', 1),
(28, 12, 'showcase', 'images/landingPage/gcSchool.jpg', 2),
(29, 12, 'showcase', 'images/landingPage/gcBuilding.png', 3),
(30, 13, 'logo', 'images/vendor/logo-7.png', 0),
(31, 13, 'banner', 'images/productList/productListBanner.jpg', 1),
(32, 13, 'showcase', 'images/landingPage/gcBuilding.png', 2),
(33, 13, 'showcase', 'images/landingPage/gcSchool.jpg', 3),
(34, 14, 'logo', 'images/vendor/logo-8.png', 0),
(35, 14, 'banner', 'images/productList/productListBanner.jpg', 1),
(36, 14, 'showcase', 'images/landingPage/gcSchool.jpg', 2),
(37, 14, 'showcase', 'images/landingPage/gcBuilding.png', 3),
(38, 15, 'logo', 'images/vendor/logo-9.png', 0),
(39, 15, 'banner', 'images/productList/productListBanner.jpg', 1),
(40, 15, 'showcase', 'images/landingPage/gcBuilding.png', 2),
(41, 15, 'showcase', 'images/landingPage/gcSchool.jpg', 3);

-- 2.24 payment_methods
INSERT INTO payment_methods (payment_method_id, store_id, provider, account_name, account_number, is_default, created_at) VALUES
(1, 1, 'gcash', 'Daniel Padilla', '09171234567', 1, '2026-11-01 08:00:00'),
(2, 1, 'bank', 'Daniel Padilla', '123456789012', 0, '2026-11-01 08:30:00'),
(3, 2, 'maya', 'Kathryn Bernardo', '09189876543', 0, '2026-11-02 09:00:00'),
(4, 3, 'gcash', 'James Reid', '09195554321', 1, '2026-11-02 09:30:00'),
(5, 2, 'gcash', 'EduStore Hub', '09171234567', 1, '2026-11-25 00:00:00'),
(6, 4, 'gcash', 'Bookish Corner', '09180000017', 1, '2026-11-25 00:00:00'),
(7, 5, 'gcash', 'Gadget World', '09180000018', 1, '2026-11-25 00:00:00'),
(8, 6, 'gcash', 'Campus Thrift', '09180000019', 1, '2026-11-25 00:00:00'),
(9, 7, 'gcash', 'GC MarketPlace', '+63903944856', 1, '2026-11-25 00:00:00'),
(10, 8, 'gcash', 'Gordon College Bookstore', '+63917111111', 1, '2026-11-25 00:00:00'),
(11, 9, 'gcash', 'Digital Design Hub', '+63917100003', 1, '2026-11-25 00:00:00'),
(12, 10, 'gcash', 'Campus Tech Gear', '+63917100004', 1, '2026-11-25 00:00:00'),
(13, 11, 'gcash', 'GC Print & Copy', '+63917100005', 1, '2026-11-25 00:00:00'),
(14, 12, 'gcash', 'Student Thrift Shop', '+63917100006', 1, '2026-11-25 00:00:00'),
(15, 13, 'gcash', 'EduStore Supplies', '+63917100007', 1, '2026-11-25 00:00:00'),
(16, 14, 'gcash', 'Creative Prints', '+63917100008', 1, '2026-11-25 00:00:00'),
(17, 15, 'gcash', 'Gadget Rescue', '+63917100009', 1, '2026-11-25 00:00:00');

-- 2.25 payout_requests
INSERT INTO payout_requests (payout_id, payment_method_id, amount, note, status, requested_at, processed_by, processed_at) VALUES
(1, 1, 500.00, 'Weekly sales payout', 'paid', '2026-11-08 09:00:00', 4, '2026-11-08 10:00:00'),
(2, 3, 300.00, 'Store withdrawal request', 'approved', '2026-11-09 11:00:00', 4, '2026-11-09 14:00:00'),
(3, 1, 200.00, 'Midweek earnings payout', 'pending', '2026-11-10 14:00:00', NULL, NULL);

-- 2.26 promotions
INSERT INTO promotions (promotion_id, store_id, name, description, discount_percent, starts_at, ends_at, created_at) VALUES
(1, 1, 'Midterm Tech Sale', '15% discount on audio gear and accessories', 15.00, '2026-11-01 00:00:00', '2026-11-30 23:59:59', '2026-11-01 08:00:00'),
(2, 2, 'Uniform Bundle Promo', '10% discount on departmental blazers', 10.00, '2026-11-05 00:00:00', '2026-11-20 23:59:59', '2026-11-05 08:00:00'),
(3, 4, 'Textbook week', '30% off Organic Chemistry 9th Ed.', 30.00, '2026-11-24 00:00:00', '2030-12-31 23:59:59', '2026-11-25 00:00:00'),
(4, 5, 'Power up for finals', '25% off Portable Power Bank 10k', 25.00, '2026-11-24 00:00:00', '2030-12-31 23:59:59', '2026-11-25 00:00:00'),
(5, 3, 'Uniform fitting days', '20% off Official College Blazer', 20.00, '2026-11-24 00:00:00', '2030-12-31 23:59:59', '2026-11-25 00:00:00'),
(6, 2, 'Exam-ready calculators', '15% off Scientific Calculator FX-991', 15.00, '2026-11-24 00:00:00', '2030-12-31 23:59:59', '2026-11-25 00:00:00');

-- 2.27 promotion_products (junction promotions <-> products)
INSERT INTO promotion_products (promotion_product_id, promotion_id, product_id) VALUES
(1, 1, 1),
(2, 2, 3),
(3, 3, 4),
(4, 4, 9),
(5, 5, 3),
(6, 6, 10);

-- 2.28 vouchers
INSERT INTO vouchers (voucher_id, store_id, code, title, discount_type, discount_value, min_purchase, usage_limit, starts_at, ends_at, created_at) VALUES
(1, NULL, 'GCFY10', 'Welcome Campus Voucher', 'percent', 10.00, 100.00, 100, '2026-11-01 00:00:00', '2026-12-31 23:59:59', '2026-11-01 00:00:00'),
(2, 1, 'TECH50', 'Tech Haven Discount', 'fixed', 50.00, 300.00, 20, '2026-11-01 00:00:00', '2026-11-30 23:59:59', '2026-11-01 00:00:00'),
(3, 2, 'CRAFT20', 'Craft Corner Promo', 'fixed', 20.00, 150.00, 50, '2026-11-01 00:00:00', '2026-11-30 23:59:59', '2026-11-01 00:00:00');

-- 2.29 voucher_redemptions (one voucher per order)
INSERT INTO voucher_redemptions (redemption_id, voucher_id, order_id, discount_amount, redeemed_at) VALUES
(1, 1, 1, 24.00, '2026-11-07 08:30:00'),
(2, 2, 2, 50.00, '2026-11-07 09:30:00');

-- 2.30 conversations
INSERT INTO conversations (conversation_id, buyer_id, store_id, product_id, created_at) VALUES
(1, 1, 1, 1, '2026-11-07 08:00:00'),
(2, 2, 2, 3, '2026-11-07 09:00:00'),
(3, 3, 1, 6, '2026-11-08 10:00:00');

-- 2.31 messages
INSERT INTO messages (message_id, conversation_id, sender_id, body, sent_at, read_at) VALUES
(1, 1, 1, 'Hello! Is the Bluetooth earbuds available for pickup today?', '2026-11-07 08:01:00', '2026-11-07 08:05:00'),
(2, 1, 14, 'Yes Ana! We can meet at the Library entrance safe zone.', '2026-11-07 08:06:00', '2026-11-07 08:10:00'),
(3, 2, 2, 'Hi, do you have size Large for the CCS Blazer?', '2026-11-07 09:01:00', '2026-11-07 09:15:00'),
(4, 2, 15, 'Hello Ben, yes size Large is in stock.', '2026-11-07 09:16:00', '2026-11-07 09:20:00'),
(5, 3, 3, 'Hi! Can you provide the DPI specs for the gaming mouse?', '2026-11-08 10:01:00', NULL);

-- 2.32 user_blocks (self M:N)
INSERT INTO user_blocks (block_id, blocker_id, blocked_id, created_at) VALUES
(1, 1, 5, '2026-11-05 08:00:00'),
(2, 2, 5, '2026-11-06 09:00:00');

-- 2.33 notifications
INSERT INTO notifications (notification_id, user_id, type, title, message, link_url, is_read, created_at) VALUES
(1, 1, 'order', 'Order Placed', 'Your order GC-2026-1107-0001 has been received.', '/orders/1', 1, '2026-11-07 08:30:00'),
(2, 14, 'order', 'New Order Received', 'You received a new order from Ana Reyes.', '/seller/orders', 1, '2026-11-07 08:30:00'),
(3, 1, 'message', 'New Message', 'Tech Haven replied to your inquiry.', '/messages', 1, '2026-11-07 08:06:00'),
(4, 14, 'message', 'New Inquiry', 'Carla Cruz sent a message about Wireless Mouse.', '/messages', 0, '2026-11-08 10:01:00'),
(5, 1, 'order', 'Order ready for meet-up', 'EduStore Hub confirmed your Mechanical Pencil Set. Meet at the agreed spot.', '/profile?tab=purchases', 0, '2026-11-25 00:00:00'),
(6, 1, 'order', 'Order completed', 'Uniform Center marked your Official School Blazer as handed over. You can now leave a review.', '/profile?tab=purchases', 0, '2026-11-24 22:10:00'),
(7, 1, 'message', 'New message from Gadget World', 'Gadget World asked about the pickup time for your Wireless Optical Mouse.', '/profile?tab=messages', 0, '2026-11-24 20:10:00'),
(8, 1, 'system', 'Flash deals are live', 'Textbooks and calculators are on sale for a few hours. Check the home page.', '/', 1, '2026-11-24 00:10:00'),
(9, 1, 'system', 'Welcome to GC Marketplace', 'Your Gordon College email is verified. Start browsing or post your first listing.', '/products', 1, '2026-11-22 00:10:00');

-- 2.34 user_preferences (1:1 with users)
INSERT INTO user_preferences (user_id, notify_orders, notify_low_stock, banner_color) VALUES
(1, 1, 1, '#4f46e5'),
(2, 1, 1, '#059669'),
(3, 1, 0, '#dc2626'),
(4, 0, 0, NULL),
(14, 1, 1, '#2563eb'),
(15, 1, 1, '#7c3aed');

-- 2.35 store_reports
INSERT INTO store_reports (report_id, reporter_id, store_id, product_id, reason, details, status, created_at, resolved_by, resolved_at) VALUES
(1, 1, 1, NULL, 'Late Meetup', 'Seller was 30 minutes late to safe zone.', 'resolved', '2026-11-08 09:30:00', 4, '2026-11-08 11:00:00'),
(2, 2, 3, 7, 'Damaged Item', 'Graduation gown had a torn zipper upon delivery.', 'open', '2026-11-09 13:00:00', NULL, NULL),
(3, 3, 3, NULL, 'Unresponsive Seller', 'Seller did not answer messages for two days.', 'open', '2026-11-10 10:00:00', NULL, NULL);

-- 2.36 support_tickets
INSERT INTO support_tickets (ticket_id, user_id, name, email, sender_role, subject, message, status, created_at) VALUES
(1, 1, 'Ana Reyes', 'ana.reyes@gordoncollege.edu.ph', 'student', 'Campus Safe Zone Question', 'Are campus safe zones monitored by campus security guards?', 'answered', '2026-11-05 07:30:00'),
(2, NULL, 'Mark Dizon', 'mark.dizon.guest@gmail.com', 'guest', 'Vendor Accreditation Process', 'How long does vendor document verification take?', 'open', '2026-11-09 14:00:00');

-- 2.37 organizations
INSERT INTO organizations (organization_id, college_id, store_id, slug, short_name, full_name, description, adviser_name, members_note) VALUES
-- College of Computer Studies (CCS - 1)
(1, 1, 1, 'ccssc', 'CCSSC', 'College of Computer Studies Student Council', 'Official student council representing CCS students across IT, CS, and EMC programs.', 'Prof. Alan Turing', 'Open to all BSIT, BSCS, and BSEMC students'),
(2, 1, NULL, 'gcccs-elites', 'ELITES', 'Empowered League of Information Technology Education Students', 'Academic organization advancing technical competence, networking, and IT education.', 'Prof. Dennis Ritchie', 'Open to all BSIT students'),
(3, 1, NULL, 'gcccs-images', 'IMAGES', 'Innovative Multimedia Artists Guild of Empowered Students', 'Guild of creative developers focusing on game development, animation, and digital art.', 'Prof. Shigeru Miyamoto', 'Open to all BSEMC students'),
(4, 1, NULL, 'gcccs-specs', 'SPECS', 'Society of Programming Enthusiasts in Computer Science', 'Programming society specializing in algorithms, data structures, and competitive coding.', 'Prof. Ada Lovelace', 'Open to all BSCS students'),
-- College of Business and Accountancy (CBA - 2)
(5, 2, 2, 'cbasc', 'CBASC', 'College of Business and Accountancy Student Council', 'Student council leading academic excellence and professional readiness in business and accounting.', 'Prof. Philip Kotler', 'All CBA students'),
(6, 2, NULL, 'jma', 'GC - JMA', 'GC – Junior Marketing Association', 'Developing progressive marketing professionals through brand strategy and market research.', 'Prof. David Aaker', 'Open to Marketing majors'),
(7, 2, NULL, 'jfinex', 'JFINEX', 'Junior Finance Executives – GC Chapter', 'Advancing corporate financial planning, investment literacy, and banking principles.', 'Prof. Benjamin Graham', 'Open to Financial Management majors'),
(8, 2, NULL, 'jpmap', 'JPMAP', 'Junior People Management Association of the Philippines – GC Chapter', 'Empowering future HR leaders through organizational development and talent acquisition seminars.', 'Prof. Peter Drucker', 'Open to Human Resource Management majors'),
(9, 2, NULL, 'jpia', 'JPIA', 'Junior Philippine Institute of Accountants – GC Chapter', 'Professional student affiliate upholding accounting standards and CPA licensure readiness.', 'Prof. Luca Pacioli', 'Open to BS Accountancy majors'),
(10, 2, NULL, 'pscas', 'PSCAS', 'Philippine Society of Customs Administration Students – GC Chapter', 'Fostering excellence in tariff laws, international trade, and customs brokerage.', 'Atty. Victor Ramos', 'Open to BS Customs Administration majors'),
-- College of Allied Health Studies (CAHS - 3)
(11, 3, NULL, 'msc', 'MSC', 'Midwifery Student Council', 'Upholding maternal healthcare standards, clinical skills excellence, and community obstetrical outreach.', 'Prof. Teresa Morales, RM', 'Open to BS Midwifery majors'),
(12, 3, NULL, 'nsc', 'NSC', 'Nursing Student Council', 'Promoting compassionate clinical care, patient safety, medical missions, and nursing licensure readiness.', 'Prof. Florence Nightingale, RN', 'Open to BS Nursing majors'),
(13, 3, NULL, 'cahssc', 'CAHSSC', 'College of Allied Health Studies Student Council', 'Governing student council unifying nursing, midwifery, and medical health student programs.', 'Dr. Manuel Roxas, MD', 'All CAHS healthcare majors'),
-- College of Education, Arts and Sciences (CEAS - 4)
(14, 4, NULL, 'ceassc', 'CEASSC', 'College of Education, Arts and Sciences Student Council', 'Student council uniting future educators, scientists, communicators, and liberal arts scholars.', 'Dr. Maria Ramos', 'All CEAS majors'),
(15, 4, NULL, 'geym', 'GEYM', 'Guild of Educators for Young Minds', 'Pioneering early childhood and elementary pedagogy, child psychology, and progressive teaching methods.', 'Prof. Jean Piaget', 'Open to Early Childhood and Elementary Education majors'),
(16, 4, NULL, 'tm', 'TM', 'Gordon College Tribo ng Math', 'Promoting mathematical inquiry, logic puzzles, pedagogical numeracy, and math olympiads.', 'Prof. Euclid Tan', 'Open to BSEd Mathematics majors'),
(17, 4, NULL, 'lells', 'LELLS', 'League of English Language and Literature Students', 'Enriching linguistic competency, classic and contemporary literary criticism, and creative writing.', 'Prof. William Shakespeare', 'Open to BSEd English majors'),
(18, 4, NULL, 'smap', 'SMAP', 'Samahan ng mga Mag-aaral sa Araling Panlipunan', 'Promoting historical consciousness, civic responsibility, sociology, and social science instruction.', 'Prof. Jose Rizal', 'Open to BSEd Social Studies majors'),
(19, 4, NULL, 'ions', 'IONS', 'Interactive Organization of Natura Sciences', 'Advancing research, scientific inquiry, environmental conservation, biology, and chemistry education.', 'Prof. Marie Curie', 'Open to BSEd Science majors and science enthusiasts'),
-- College of Hospitality and Tourism Management (CHTM - 5)
(20, 5, NULL, 'chtmsc', 'CHTMSC', 'CHTM Student Council', 'Governing student council leading tourism campaigns, culinary exhibitions, and hospitality leadership.', 'Chef Anton Cruz', 'All CHTM majors'),
(21, 5, NULL, 'jahms', 'JAHMS', 'Junior Association of Hospitality Management Students', 'Specializing in hotel operations, culinary arts, front office management, and banquet service.', 'Chef Auguste Escoffier', 'Open to BS Hospitality Management majors'),
(22, 5, NULL, 'ltsp', 'LTSP', 'League of Tourism Students of the Philippines – GC Chapter', 'Championing sustainable tourism, tour guiding, airline ticketing, and travel management.', 'Prof. Marco Polo', 'Open to BS Tourism Management majors'),
-- College-wide / General (NULL)
(23, NULL, NULL, 'ssc', 'SSC', 'Supreme Student Council', 'The highest governing student body of Gordon College representing all academic disciplines and student interests.', 'Prof. Mark Santos', 'All enrolled Gordon College students'),
(24, NULL, NULL, 'rotaract', 'Rotaract Club', 'Rotaract Club of Gordon College', 'Youth service organization fostering leadership, community action, and civic responsibility.', 'Dr. Roberto Gomez', 'Open to all service-oriented students'),
(25, NULL, NULL, 'samfil', 'Samahang Filipino', 'Gordon College Samahang Filipino', 'College-wide cultural and literary society dedicated to Filipino language, heritage, and national arts.', 'Prof. Lilia Mendoza', 'Open to all enthusiasts of Philippine culture'),
(26, NULL, NULL, 'commsoc', 'Communication Society', 'Gordon College Communication Society', 'Premier student organization developing media literacy, journalism, public speaking, and broadcasting.', 'Prof. Christine Valenzuela', 'Open to Communication students and campus creators'),
(27, NULL, NULL, 'adepts', 'GC ADEPTS', 'Art Discipline and Effervescent P.E. Trusted Students (GC ADEPTS)', 'Dedicated to physical wellness, sportsmanship, performing arts, and wellness education across the campus.', 'Coach Ferdinand Castro', 'Open to athletes, performers, and fitness advocates');

-- 2.38 organization_events
INSERT INTO organization_events (event_id, organization_id, name, event_date) VALUES
(1, 1, 'CCS Tech Week 2026', '2026-11-25'),
(2, 1, 'GCfy Hackathon & Coding Contest', '2026-12-05'),
(3, 2, 'IT Networking Bootcamp & Cisco Workshop', '2026-12-10'),
(4, 3, 'Pixel Odyssey: 3D Art & Game Design Showcase', '2026-12-12'),
(5, 4, 'AlgoLeague: Algorithmic Problem Solving Sprint', '2026-12-08'),
(6, 5, 'Student Entrepreneurs Trade Fair 2026', '2026-11-28'),
(7, 6, 'Digital Brand Acceleration Summit', '2026-12-02'),
(8, 7, 'FinTech & Capital Investment Forum', '2026-12-07'),
(9, 8, 'Strategic People Operations Conference', '2026-12-09'),
(10, 9, 'Mock CPA Board Examinations & Auditing Clinic', '2026-12-14'),
(11, 10, 'Tariff Valuation & Customs Brokerage Forum', '2026-12-11'),
(12, 11, 'Maternal Care & Newborn Clinical Skills Workshop', '2026-12-03'),
(13, 12, 'Vital Signs & Emergency Triage Medical Simulation', '2026-12-06'),
(14, 13, 'Community Health Outreach & Blood Donation Drive', '2026-12-15'),
(15, 14, 'Pedagogy in the Digital Era Educators Colloquium', '2026-12-04'),
(16, 15, 'Early Childhood Play-Based Learning Expo', '2026-12-08'),
(17, 16, 'Math Olympiad & Sudoku Speed Challenge', '2026-12-01'),
(18, 17, 'Literary Arts Festival & Spoken Word Night', '2026-12-07'),
(19, 18, 'Philippine Heritage & Civic History Colloquium', '2026-12-13'),
(20, 19, 'EcoScience Fair & Biodiversity Symposium', '2026-12-11'),
(21, 20, 'Hospitality & Tourism Industry Leaders Forum', '2026-12-03'),
(22, 21, 'Culinary Masters Cooking & Table Setting Expo', '2026-12-12'),
(23, 22, 'Eco-Tourism Destinations & Tour Itinerary Showcase', '2026-12-09'),
(24, 23, 'Gordon College University Week General Assembly', '2026-11-27'),
(25, 24, 'Rotaract Coastal Clean-Up & Mangrove Planting', '2026-12-06'),
(26, 25, 'Buwan ng Wika: Pagbasa at Pagsulat ng Sanaysay', '2026-12-02'),
(27, 26, 'Campus Journalism & Broadcasting Workshop', '2026-12-14'),
(28, 27, 'GC ADEPTS Inter-College Sports & Fitness Jam', '2026-12-16');

-- 2.39 college_services
INSERT INTO college_services (service_id, college_id, name) VALUES
-- CCS (1)
(1, 1, 'Computer Laboratory Printing & Thesis Binding Assistance'),
(2, 1, 'Software Installation & Version Control Workshops'),
(3, 1, 'Hardware Diagnostics & Technical Consultation'),
-- CBA (2)
(4, 2, 'Business Incubation & Pitch Deck Consultation'),
(5, 2, 'Accounting Clinic & Financial Literacy Seminars'),
(6, 2, 'Tariff & Customs Declaration Advisory'),
-- CAHS (3)
(7, 3, 'Campus First Aid & Emergency Response Training'),
(8, 3, 'Vital Signs Health Check & Clinical Screening'),
(9, 3, 'Community Maternal Health Advisory'),
-- CEAS (4)
(10, 4, 'Peer Tutoring & Remedial Mathematics Assistance'),
(11, 4, 'Speech Laboratory & Communication Coaching'),
(12, 4, 'Lesson Plan & Visual Aid Development Workshop'),
-- CHTM (5)
(13, 5, 'Event Catering & Banquet Hospitality Services'),
(14, 5, 'Tour Guiding & Itinerary Planning Assistance'),
(15, 5, 'Barista & Food Preparation Demonstrations'),
-- IGS (6)
(16, 6, 'Graduate Research Methodology & Thesis Advisory'),
(17, 6, 'Statistical Data Analysis & Journal Publication Clinic');

-- 2.40 order_returns (Part C): a buyer asks to return completed order 1
INSERT INTO order_returns (return_id, order_id, reason, details, status, requested_at) VALUES
(1, 1, 'Item not as described', 'The cover has a tear that was not in the photos.', 'requested', '2026-11-12 09:00:00');

-- ---------------------------------------------------------------------
-- 3. REPORTS (what the database can answer)
-- ---------------------------------------------------------------------

-- R1. Sales per store, completed orders only, stores with at least 500 in sales
-- Uses: INNER JOIN, WHERE, GROUP BY, HAVING, ORDER BY
SELECT 
    s.store_id,
    s.store_name,
    COUNT(DISTINCT o.order_id) AS total_completed_orders,
    ROUND(SUM(oi.quantity * oi.unit_price), 2) AS total_sales
FROM stores s
INNER JOIN orders o ON s.store_id = o.store_id
INNER JOIN order_items oi ON o.order_id = oi.order_id
WHERE o.status = 'completed'
GROUP BY s.store_id, s.store_name
HAVING total_sales >= 500.00
ORDER BY total_sales DESC;

-- Expected result:
-- +----------+----------------+------------------------+-------------+
-- | store_id | store_name     | total_completed_orders | total_sales |
-- +----------+----------------+------------------------+-------------+
-- |        3 | Uniform Center |                      1 |      850.00 |
-- +----------+----------------+------------------------+-------------+

-- R2. Average rating per store, including stores with no reviews
-- Uses: LEFT JOIN, AVG, COUNT, ROUND, GROUP BY, ORDER BY
SELECT 
    s.store_id,
    s.store_name,
    COUNT(r.review_id) AS review_count,
    ROUND(AVG(r.rating), 2) AS average_rating
FROM stores s
LEFT JOIN reviews r ON s.store_id = r.store_id
GROUP BY s.store_id, s.store_name
ORDER BY average_rating DESC, s.store_id ASC;

-- Expected result:
-- +----------+-------------------+--------------+----------------+
-- | store_id | store_name        | review_count | average_rating |
-- +----------+-------------------+--------------+----------------+
-- |        1 | Daniel Nacionales |            1 |           5.00 |
-- |        2 | EduStore Hub      |            1 |           4.00 |
-- |        3 | Uniform Center    |            1 |           4.00 |
-- |        4 | Bookish Corner    |            0 |           NULL |
-- |        5 | Gadget World      |            0 |           NULL |
-- |        6 | Campus Thrift     |            0 |           NULL |
-- +----------+-------------------+--------------+----------------+

-- R3. Number of orders per status
-- Uses: GROUP BY, COUNT, ORDER BY
SELECT 
    status,
    COUNT(*) AS order_count
FROM orders
GROUP BY status
ORDER BY order_count DESC, status ASC;

-- Expected result:
-- +----------------+-------------+
-- | status         | order_count |
-- +----------------+-------------+
-- | completed      |           3 |
-- | cancelled      |           1 |
-- | pending_meetup |           1 |
-- | to_pay         |           1 |
-- +----------------+-------------+

-- R4. Low-stock products (stock_count <= low_stock_threshold)
-- Uses: WHERE, INNER JOIN, ORDER BY
SELECT 
    p.product_id,
    p.name AS product_name,
    s.store_name,
    p.stock_count,
    p.low_stock_threshold
FROM products p
INNER JOIN stores s ON p.store_id = s.store_id
WHERE p.stock_count <= p.low_stock_threshold
ORDER BY p.stock_count ASC, p.product_id ASC;

-- Expected result:
-- +------------+----------------------------+--------------+-------------+---------------------+
-- | product_id | product_name               | store_name   | stock_count | low_stock_threshold |
-- +------------+----------------------------+--------------+-------------+---------------------+
-- |         12 | Architectural Drafting Set | EduStore Hub |           0 |                   5 |
-- +------------+----------------------------+--------------+-------------+---------------------+

-- R5. Seller balance per store (SUM of store_transactions.amount)
-- Uses: SUM, GROUP BY, ORDER BY
SELECT 
    s.store_id,
    s.store_name,
    COUNT(t.transaction_id) AS transaction_count,
    ROUND(SUM(t.amount), 2) AS total_balance
FROM stores s
INNER JOIN store_transactions t ON s.store_id = t.store_id
GROUP BY s.store_id, s.store_name
ORDER BY total_balance DESC;

-- Expected result:
-- +----------+-------------------+-------------------+---------------+
-- | store_id | store_name        | transaction_count | total_balance |
-- +----------+-------------------+-------------------+---------------+
-- |        3 | Uniform Center    |                 1 |        850.00 |
-- |        1 | Daniel Nacionales |                 1 |        120.00 |
-- |        2 | EduStore Hub      |                 1 |        115.00 |
-- +----------+-------------------+-------------------+---------------+

-- R6. Total of each order = SUM(quantity * unit_price)
-- Uses: INNER JOIN, SUM, GROUP BY, ORDER BY
SELECT 
    o.order_id,
    o.order_number,
    u.first_name,
    u.last_name,
    s.store_name,
    COUNT(oi.order_item_id) AS item_lines,
    ROUND(SUM(oi.quantity * oi.unit_price), 2) AS order_total
FROM orders o
INNER JOIN users u ON o.buyer_id = u.user_id
INNER JOIN stores s ON o.store_id = s.store_id
INNER JOIN order_items oi ON o.order_id = oi.order_id
GROUP BY o.order_id, o.order_number, u.first_name, u.last_name, s.store_name
ORDER BY o.order_id ASC;

-- Expected result:
-- +----------+-------------------+------------+-----------+-------------------+------------+-------------+
-- | order_id | order_number      | first_name | last_name | store_name        | item_lines | order_total |
-- +----------+-------------------+------------+-----------+-------------------+------------+-------------+
-- |        1 | GC-2026-1101-0001 | Ana        | Reyes     | Daniel Nacionales |          1 |      120.00 |
-- |        2 | GC-2026-1102-0002 | Ben        | Santos    | EduStore Hub      |          2 |      115.00 |
-- |        3 | GC-2026-1103-0003 | Dan        | Lim       | Uniform Center    |          1 |      850.00 |
-- |        4 | GC-2026-1105-0004 | Ana        | Reyes     | Bookish Corner    |          1 |     1500.00 |
-- |        5 | GC-2026-1107-0005 | Dan        | Lim       | Gadget World      |          1 |      350.00 |
-- |        6 | GC-2026-1108-0006 | Ben        | Santos    | Gadget World      |          1 |      600.00 |
-- +----------+-------------------+------------+-----------+-------------------+------------+-------------+

-- R7. Users who do not own a store
-- Uses: LEFT JOIN ... WHERE s.store_id IS NULL, ORDER BY
SELECT 
    u.user_id,
    u.first_name,
    u.last_name,
    u.email,
    u.user_type,
    u.status
FROM users u
LEFT JOIN stores s ON u.user_id = s.owner_user_id
WHERE s.store_id IS NULL
ORDER BY u.user_id ASC;

-- Expected result:
-- +---------+------------+-----------+---------------------------------------+-----------+-----------+
-- | user_id | first_name | last_name | email                                 | user_type | status    |
-- +---------+------------+-----------+---------------------------------------+-----------+-----------+
-- |       1 | Buyer      | User      | buyer@test.com                        | student   | active    |
-- |       2 | Seller     | User      | seller@test.com                       | student   | active    |
-- |       3 | Vendor     | User      | vendor@test.com                       | vendor    | active    |
-- |       4 | Admin      | User      | admin@test.com                        | faculty   | active    |
-- |       5 | Developer  | User      | developer@test.com                    | student   | active    |
-- |       6 | Platform   | Admin     | admin@gordoncollege.edu.ph            | faculty   | active    |
-- |       7 | Ana        | Reyes     | ana.reyes@gordoncollege.edu.ph        | student   | active    |
-- |       8 | Ben        | Santos    | ben.santos@gordoncollege.edu.ph       | student   | active    |
-- |       9 | Carla      | Cruz      | carla.cruz@gordoncollege.edu.ph       | vendor    | active    |
-- |      10 | Dan        | Lim       | dan.lim@gordoncollege.edu.ph          | student   | active    |
-- |      11 | Pia        | Garcia    | pia.garcia@gordoncollege.edu.ph       | student   | pending   |
-- |      12 | Rico       | Tan       | rico.tan@gordoncollege.edu.ph         | student   | suspended |
-- |      13 | Rizal      | Print     | rizalprint.demo@gmail.com             | vendor    | pending   |
-- |      20 | John       | Jacobo    | 202510258@gordoncollege.edu.ph        | student   | pending   |
-- +---------+------------+-----------+---------------------------------------+-----------+-----------+


-- ---------------------------------------------------------------------
-- Part B Reports (R8 - R12)
-- ---------------------------------------------------------------------

-- R8. Most-saved products (count wishlist_items per product) [M:N INNER JOIN, COUNT, GROUP BY]
SELECT 
    p.product_id,
    p.name AS product_name,
    c.name AS category_name,
    COUNT(w.wishlist_item_id) AS total_saves
FROM products p
INNER JOIN categories c ON p.category_id = c.category_id
INNER JOIN wishlist_items w ON p.product_id = w.product_id
GROUP BY p.product_id, p.name, c.name
ORDER BY total_saves DESC, p.product_id ASC;

-- R9. Open reports per store, stores with 1 or more open reports [WHERE, GROUP BY, HAVING]
SELECT 
    s.store_id,
    s.store_name,
    COUNT(sr.report_id) AS open_reports_count
FROM stores s
INNER JOIN store_reports sr ON s.store_id = sr.store_id
WHERE sr.status = 'open'
GROUP BY s.store_id, s.store_name
HAVING open_reports_count >= 1
ORDER BY open_reports_count DESC;

-- R10. Unread messages per user (read_at IS NULL, not sent by that user) [INNER JOIN, WHERE, COUNT]
SELECT 
    u.user_id,
    CONCAT(u.first_name, ' ', u.last_name) AS recipient_name,
    COUNT(m.message_id) AS unread_messages_count
FROM users u
INNER JOIN conversations c ON (u.user_id = c.buyer_id OR u.user_id = (SELECT owner_user_id FROM stores WHERE store_id = c.store_id))
INNER JOIN messages m ON c.conversation_id = m.conversation_id
WHERE m.sender_id != u.user_id AND m.read_at IS NULL
GROUP BY u.user_id, u.first_name, u.last_name
ORDER BY unread_messages_count DESC;

-- R11. Times each voucher was used vs its usage_limit [LEFT JOIN, COUNT, GROUP BY]
SELECT 
    v.voucher_id,
    v.code AS voucher_code,
    v.title,
    v.discount_type,
    v.discount_value,
    v.usage_limit,
    COUNT(vr.redemption_id) AS times_used
FROM vouchers v
LEFT JOIN voucher_redemptions vr ON v.voucher_id = vr.voucher_id
GROUP BY v.voucher_id, v.code, v.title, v.discount_type, v.discount_value, v.usage_limit
ORDER BY times_used DESC, v.voucher_id ASC;

-- R12. Seller balance after payouts: SUM(store_transactions) - SUM(paid payout_requests) [subquery or 2 JOINs]
SELECT 
    s.store_id,
    s.store_name,
    COALESCE(st.total_earned, 0.00) AS total_sales_earned,
    COALESCE(pr.total_paid_out, 0.00) AS total_paid_out,
    (COALESCE(st.total_earned, 0.00) - COALESCE(pr.total_paid_out, 0.00)) AS net_remaining_balance
FROM stores s
LEFT JOIN (
    SELECT store_id, SUM(amount) AS total_earned
    FROM store_transactions
    GROUP BY store_id
) st ON s.store_id = st.store_id
LEFT JOIN (
    SELECT pm.store_id, SUM(prq.amount) AS total_paid_out
    FROM payment_methods pm
    INNER JOIN payout_requests prq ON pm.payment_method_id = prq.payment_method_id
    WHERE prq.status = 'paid'
    GROUP BY pm.store_id
) pr ON s.store_id = pr.store_id
ORDER BY s.store_id ASC;

-- R13. Flash deals running now
SELECT
    p.promotion_id,
    p.name AS promotion_name,
    s.store_name,
    pr.product_id,
    pr.name AS product_name,
    p.discount_percent,
    p.starts_at,
    p.ends_at
FROM promotions p
INNER JOIN promotion_products pp ON p.promotion_id = pp.promotion_id
INNER JOIN products pr ON pp.product_id = pr.product_id
INNER JOIN stores s ON p.store_id = s.store_id
WHERE NOW() BETWEEN p.starts_at AND p.ends_at
ORDER BY p.ends_at ASC;

-- R14. Vendor count per vendor type, including types without vendors
SELECT
    vt.vendor_type_id,
    vt.name AS vendor_type,
    COUNT(vp.store_id) AS vendor_count
FROM vendor_types vt
LEFT JOIN vendor_profiles vp ON vt.vendor_type_id = vp.vendor_type_id
GROUP BY vt.vendor_type_id, vt.name
ORDER BY vt.name ASC;

-- R15. Unread notifications per user
SELECT
    u.user_id,
    u.first_name,
    u.last_name,
    COUNT(n.notification_id) AS unread_notification_count
FROM notifications n
INNER JOIN users u ON n.user_id = u.user_id
WHERE n.is_read = 0
GROUP BY u.user_id, u.first_name, u.last_name
ORDER BY unread_notification_count DESC, u.user_id ASC;

-- R16. Return requests per status
SELECT
    status,
    COUNT(*) AS return_count
FROM order_returns
GROUP BY status
ORDER BY status ASC;

-- R17. Refunded amount per store (refund ledger rows are negative)
SELECT
    s.store_id,
    s.store_name,
    ROUND(-SUM(t.amount), 2) AS refunded_amount
FROM stores s
INNER JOIN store_transactions t ON s.store_id = t.store_id
WHERE t.type = 'refund'
GROUP BY s.store_id, s.store_name
ORDER BY refunded_amount DESC, s.store_id ASC;

-- R18. Platform fee recorded per store (10 free completed orders, then 5%)
SELECT
    s.store_id,
    s.store_name,
    ROUND(SUM(o.platform_fee_amount), 2) AS platform_fee_earned
FROM stores s
INNER JOIN orders o ON s.store_id = o.store_id
GROUP BY s.store_id, s.store_name
ORDER BY platform_fee_earned DESC, s.store_id ASC;

-- R19 (Dashboard R8). Store sales ranking & platform revenue share
-- Window functions: DENSE_RANK() OVER (ORDER BY ...) for tie-safe rankings and
-- SUM(total_sales) OVER () for platform-wide denominator without a self-join.
-- Uses indexes: orders(store_id, status), order_items(order_id).
WITH store_sales AS (
    SELECT
        s.store_id,
        s.store_name,
        SUM(oi.quantity * oi.unit_price) AS total_sales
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

-- R20 (Dashboard R9). Top-3 selling products per category
-- Window function: ROW_NUMBER() OVER (PARTITION BY category ORDER BY ...) ranks
-- products independently inside each category so the outer WHERE keeps top 3 per group.
-- Uses indexes: products(category_id), order_items(product_id, order_id), orders(status).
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

-- ---------------------------------------------------------------------
-- 4. UPDATE / DELETE demos (run one at a time, then explain the result)
-- ---------------------------------------------------------------------

-- 4.1 Price snapshot demonstration:
-- Before update: Product 1 has catalog price 120.00; Order 1 captured unit_price 120.00 at checkout.
UPDATE products SET price = 150.00 WHERE product_id = 1;

-- Verify: Catalog price is now 150.00, but order_items still preserves the agreed unit_price of 120.00 (3NF snapshot):
SELECT 
    p.product_id,
    p.name AS product_name,
    p.price AS current_catalog_price,
    oi.order_id,
    oi.unit_price AS historical_order_snapshot_price
FROM products p
INNER JOIN order_items oi ON p.product_id = oi.product_id
WHERE p.product_id = 1 AND oi.order_id = 1;

-- Expected result:
-- +------------+------------------------------+-----------------------+----------+---------------------------------+
-- | product_id | product_name                 | current_catalog_price | order_id | historical_order_snapshot_price |
-- +------------+------------------------------+-----------------------+----------+---------------------------------+
-- |          1 | Buds 2 Pro TWS Bluetooth 5.4 |                150.00 |        1 |                          120.00 |
-- +------------+------------------------------+-----------------------+----------+---------------------------------+

-- Revert catalog price back to 120.00 so sample data remains consistent:
UPDATE products SET price = 120.00 WHERE product_id = 1;

-- 4.2 Cancel an order:
-- Update status of order 5 to 'cancelled':
UPDATE orders SET status = 'cancelled' WHERE order_number = 'GC-2026-1107-0005';

-- Verify update:
SELECT order_id, order_number, status, payment_mode
FROM orders
WHERE order_number = 'GC-2026-1107-0005';

-- Expected result:
-- +----------+-------------------+-----------+--------------+
-- | order_id | order_number      | status    | payment_mode |
-- +----------+-------------------+-----------+--------------+
-- |        5 | GC-2026-1107-0005 | cancelled | cash         |
-- +----------+-------------------+-----------+--------------+

-- Revert status back to 'to_pay':
UPDATE orders SET status = 'to_pay' WHERE order_number = 'GC-2026-1107-0005';

-- 4.3 RESTRICT blocking a delete:
-- Attempting to delete a store that still has products, orders, and reviews referencing it:
-- DELETE FROM stores WHERE store_id = 1;
--
-- Expected MySQL Error:
-- ERROR 1451 (23000): Cannot delete or update a parent row: a foreign key constraint fails (`gcfy`.`products`, CONSTRAINT `fk_products_store` FOREIGN KEY (`store_id`) REFERENCES `stores` (`store_id`) ON UPDATE CASCADE ON DELETE RESTRICT)
--
-- Explanation:
-- ON DELETE RESTRICT guarantees referential integrity by actively rejecting deletions
-- of parent records that have existing child rows.


-- ---------------------------------------------------------------------
-- 5. SELF-CHECK: prove each kind of cardinality works (pure SQL, run one at a time)
--    Each statement below MUST FAIL with the error shown. If it succeeds, a constraint is missing.
-- ---------------------------------------------------------------------

-- PART A SELF-CHECKS:
-- 5.1 1:M, child needs a parent (FK NOT NULL):
-- Attempt to insert a product pointing to non-existent store_id = 999:
-- INSERT INTO products (store_id, category_id, name, price) VALUES (999, 1, 'Ghost Product', 99.00);
-- Expected Error:
-- ERROR 1452 (23000): Cannot add or update a child row: a foreign key constraint fails (`gcfy`.`products`, CONSTRAINT `fk_products_store` FOREIGN KEY (`store_id`) REFERENCES `stores` (`store_id`) ON UPDATE CASCADE ON DELETE RESTRICT)

-- 5.2 1:1 through UNIQUE:
-- Attempt to insert a 2nd store for user 14 who already owns store 1:
-- INSERT INTO stores (owner_user_id, store_name) VALUES (14, 'Duplicate Store for Daniel');
-- Expected Error:
-- ERROR 1062 (23000): Duplicate entry '14' for key 'owner_user_id'

-- 5.3 1:1 through UNIQUE:
-- Attempt to insert a 2nd cart for user 7 who already has cart 1:
-- INSERT INTO carts (user_id) VALUES (7);
-- Expected Error:
-- ERROR 1062 (23000): Duplicate entry '7' for key 'user_id'

-- 5.4 1:1 where PK is FK:
-- Attempt to insert a 2nd meetup_details row for order 1 (order_id is PRIMARY KEY):
-- INSERT INTO meetup_details (order_id, safe_zone_id) VALUES (1, 2);
-- Expected Error:
-- ERROR 1062 (23000): Duplicate entry '1' for key 'PRIMARY'

-- 5.5 ON DELETE RESTRICT:
-- Attempt to delete user 14 who owns store 1:
-- DELETE FROM users WHERE user_id = 14;
-- Expected Error:
-- ERROR 1451 (23000): Cannot delete or update a parent row: a foreign key constraint fails (`gcfy`.`stores`, CONSTRAINT `fk_stores_owner` FOREIGN KEY (`owner_user_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE ON DELETE RESTRICT)

-- 5.6 Self-reference:
-- Attempt to insert a category pointing to non-existent parent_id = 999:
-- INSERT INTO categories (parent_id, name, kind) VALUES (999, 'Invalid Category', 'merchandise');
-- Expected Error:
-- ERROR 1452 (23000): Cannot add or update a child row: a foreign key constraint fails (`gcfy`.`categories`, CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`category_id`) ON UPDATE CASCADE ON DELETE RESTRICT)

-- 5.7 M:N through a junction:
-- Query demonstrating how junction table order_items bridges orders and products:
SELECT 
    o.order_number,
    p.product_id,
    p.name AS product_name,
    oi.quantity,
    oi.unit_price,
    ROUND(oi.quantity * oi.unit_price, 2) AS line_subtotal
FROM order_items oi
INNER JOIN orders o ON oi.order_id = o.order_id
INNER JOIN products p ON oi.product_id = p.product_id
ORDER BY o.order_id ASC, p.product_id ASC;

-- PART B SELF-CHECKS:
-- 5.8 Part B Cardinality & Integrity proofs:
-- a. 1:1 through UNIQUE (order_id in voucher_redemptions):
-- Attempt to insert a 2nd voucher redemption for order 1:
-- INSERT INTO voucher_redemptions (redemption_id, voucher_id, order_id, discount_amount) VALUES (99, 1, 1, 10.00);
-- Expected Error:
-- ERROR 1062 (23000): Duplicate entry '1' for key 'order_id'

-- b. 1:1 through PK = FK (user_preferences):
-- Attempt to insert a 2nd user_preferences row for user 1:
-- INSERT INTO user_preferences (user_id, notify_orders, notify_low_stock) VALUES (1, 1, 1);
-- Expected Error:
-- ERROR 1062 (23000): Duplicate entry '1' for key 'PRIMARY'

-- c. UNIQUE code (vouchers.code):
-- Attempt to insert a 2nd voucher with code 'GCFY10':
-- INSERT INTO vouchers (voucher_id, code, title, discount_type, discount_value) VALUES (99, 'GCFY10', 'Dupe Promo', 'percent', 10.00);
-- Expected Error:
-- ERROR 1062 (23000): Duplicate entry 'GCFY10' for key 'code'

-- d. 1:M, child needs a parent (FK NOT NULL):
-- Attempt to insert a message with non-existent conversation_id = 999:
-- INSERT INTO messages (message_id, conversation_id, sender_id, body) VALUES (99, 999, 1, 'Ghost message');
-- Expected Error:
-- ERROR 1452 (23000): Cannot add or update a child row: a foreign key constraint fails (`gcfy`.`messages`, CONSTRAINT `fk_msg_conversation` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`conversation_id`) ON UPDATE CASCADE ON DELETE RESTRICT)

-- e. ON DELETE RESTRICT (tags used in product_tags):
-- Attempt to delete tag 1 ('School Supplies') which is used by product 2:
-- DELETE FROM tags WHERE tag_id = 1;
-- Expected Error:
-- ERROR 1451 (23000): Cannot delete or update a parent row: a foreign key constraint fails (`gcfy`.`product_tags`, CONSTRAINT `fk_pt_tag` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`tag_id`) ON UPDATE CASCADE ON DELETE RESTRICT)

-- f. Self M:N (user_blocks):
-- Show who blocked whom by joining users table twice:
SELECT 
    ub.block_id,
    b1.user_id AS blocker_id,
    CONCAT(b1.first_name, ' ', b1.last_name) AS blocker_name,
    b2.user_id AS blocked_id,
    CONCAT(b2.first_name, ' ', b2.last_name) AS blocked_name,
    ub.created_at AS blocked_at
FROM user_blocks ub
INNER JOIN users b1 ON ub.blocker_id = b1.user_id
INNER JOIN users b2 ON ub.blocked_id = b2.user_id
ORDER BY ub.block_id ASC;

-- ---------------------------------------------------------------------
-- 5.9 Table Counts & Constraint Counts
-- ---------------------------------------------------------------------

-- Count Part A core tables alone (Expected: 18 tables):
SELECT COUNT(*) AS total_core_tables 
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'gcfy' AND TABLE_NAME IN (
    'campuses','colleges','departments','vendor_types','categories',
    'campus_safe_zones','users','stores','vendor_profiles','products','product_images',
    'carts','cart_items','orders','order_items','meetup_details','reviews','store_transactions'
);

-- Count ALL tables across Parts A, B and C (Expected: exactly 40 tables):
SELECT COUNT(*) AS total_database_tables 
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'gcfy' AND TABLE_NAME IN (
    'campuses','colleges','departments','vendor_types','categories',
    'campus_safe_zones','users','stores','vendor_profiles','products','product_images',
    'carts','cart_items','orders','order_items','meetup_details','reviews','store_transactions',
    'tags','product_tags','wishlist_items','store_contacts','store_images','payment_methods',
    'payout_requests','promotions','promotion_products','vouchers','voucher_redemptions',
    'conversations','messages','user_blocks','notifications','user_preferences',
    'store_reports','support_tickets','organizations','organization_events','college_services',
    'order_returns'
);

-- Count referential constraints (foreign keys) across the entire database (Expected: exactly 63 foreign keys):
SELECT COUNT(*) AS total_foreign_keys 
FROM information_schema.REFERENTIAL_CONSTRAINTS 
WHERE CONSTRAINT_SCHEMA = 'gcfy';

-- Re-enable foreign key checks for strict integrity enforcement
SET FOREIGN_KEY_CHECKS = 1;
