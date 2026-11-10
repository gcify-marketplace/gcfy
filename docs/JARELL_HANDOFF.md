# Database handoff for Jarell (tonight)

From John Paul. This is everything the backend needs from the database side for tomorrow's presentation.
Design source: `gcify_core_draft.sql` (18 tables). Full plan: `docs/BACKEND_PLAN.md`.

## 0. What already exists (don't redo)

On branch `backend` (pushed to GitHub):

| Done | Files |
| --- | --- |
| `users` with `user_id` PK, `first_name`, `last_name` + all draft columns (`user_type`, `status`, `is_admin`, `campus_id`, `department_id`, ...) | `server/database/migrations/0001_01_01_000000_create_users_table.php`, `2026_11_09_000004_add_school_columns_to_users_table.php` |
| `campuses`, `colleges`, `departments` + models `Campus`, `College`, `Department` | `2026_11_09_000001..000003_*.php`, `app/Models/` |
| `LookupSeeder` (2 campuses, 2 colleges, 2 departments) and `DatabaseSeeder` (demo accounts, admin, Ana/Ben/Carla/Dan, pending + suspended users, 1 pending vendor) | `server/database/seeders/` |

## 1. How to work

1. `git fetch` then `git switch backend`, then `git switch -c db/core-tables`.
2. Everything runs from `server/`.
3. Rules for every migration:
   - PK: `$table->increments('x_id');` (INT UNSIGNED, named after the table)
   - FK column: `$table->unsignedInteger('x_id');` (add `->nullable()` if the draft says NULL)
   - FK constraint, named like the draft:
     `$table->foreign('store_id', 'fk_products_store')->references('store_id')->on('stores')->cascadeOnUpdate()->restrictOnDelete();`
   - Never use `$table->id()` or `foreignId()->constrained()` (they assume `id`).
   - Money: `decimal('price', 10, 2)`. Status columns: `string('status', 20)` with the allowed values in a comment.
   - Timestamps exactly as the draft (e.g. `products` has `posted_at` + `updated_at`, `orders` has `placed_at`; lookup tables have none).
4. Every model: `protected $table`, `protected $primaryKey`, `public $timestamps = false;` when the table has no `created_at/updated_at`, and `protected $fillable`.
5. Check after each file: `php artisan migrate:fresh --seed` (local DB only), then `php artisan test`.
6. Open a PR from `db/core-tables` into `backend` (not into `main`). John reviews the code, you review John's backend PR.

## 2. Migrations (parent-first order)

File names: `server/database/migrations/2026_11_10_0000NN_create_<table>_table.php`.

| NN | Table | Columns (from the draft) | Done-check |
| --- | --- | --- | --- |
| 01 | `vendor_types` | `vendor_type_id` PK, `name` VARCHAR(100) UNIQUE | 2 rows seeded |
| 02 | `categories` | `category_id` PK, `parent_id` NULL FK → categories (`fk_categories_parent`), `name` VARCHAR(100) UNIQUE, `kind` VARCHAR(20) (merchandise / digital / essential / service) | a child category points to its parent |
| 03 | `campus_safe_zones` | `safe_zone_id` PK, `campus_id` FK → campuses (`fk_zone_campus`), `name` VARCHAR(120), `is_active` INT default 1 | 3 rows seeded |
| 04 | `stores` | `store_id` PK, `owner_user_id` UNIQUE FK → users.user_id (`fk_stores_owner`), `store_name` VARCHAR(150), `description` VARCHAR(500) NULL, `default_meetup_zone_id` NULL FK → campus_safe_zones (`fk_stores_zone`), `status` VARCHAR(20) default 'active' (active / paused / suspended), `created_at`, `updated_at` | a 2nd store for the same user fails (1:1) |
| 05 | `vendor_profiles` | `store_id` **PK and FK** → stores (`fk_vp_store`), `company_name` VARCHAR(150), `business_address` VARCHAR(255), `vendor_type_id` NULL FK → vendor_types (`fk_vp_type`) | use `$table->unsignedInteger('store_id')->primary();` |
| 06 | `products` | `product_id` PK, `store_id` FK (`fk_products_store`), `category_id` FK (`fk_products_category`), `name` VARCHAR(200), `description` VARCHAR(500) NULL, `price` DECIMAL(10,2), `product_type` VARCHAR(20) default 'physical', `stock_count` INT default 0, `low_stock_threshold` INT default 5, `trade_mode` VARCHAR(20) default 'sale', `item_condition` VARCHAR(20) NULL, `course_code_tag` VARCHAR(50) NULL, `campus_availability` VARCHAR(20) default 'main', `meetup_zone_id` NULL FK (`fk_products_zone`), `security_deposit_amount` DECIMAL(10,2) default 0, `status` VARCHAR(20) default 'active', `posted_at`, `updated_at` | deleting a store that has products fails (error 1451) |
| 07 | `product_images` | `image_id` PK, `product_id` FK (`fk_pi_product`), `path` VARCHAR(255), `is_primary` INT default 0, `sort_order` INT default 0 | |
| 08 | `carts` | `cart_id` PK, `user_id` UNIQUE FK → users (`fk_carts_user`), `updated_at` | 1:1 with users |
| 09 | `cart_items` | `cart_item_id` PK, `cart_id` FK (`fk_ci_cart`), `product_id` FK (`fk_ci_product`), `quantity` INT default 1, `added_at` | junction carts ↔ products |
| 10 | `orders` | `order_id` PK, `order_number` VARCHAR(40) UNIQUE, `buyer_id` FK → users.user_id (`fk_orders_buyer`), `store_id` FK (`fk_orders_store`), `status` VARCHAR(20) default 'to_pay' (to_pay / pending_meetup / completed / cancelled), `payment_mode` VARCHAR(20) default 'f2f' (**placeholder, still undecided**), `platform_fee_amount` DECIMAL(10,2) default 0.00 (**placeholder, fee % undecided**), `placed_at`, `completed_at` NULL | |
| 11 | `order_items` | `order_item_id` PK, `order_id` FK (`fk_oi_order`), `product_id` FK (`fk_oi_product`), `quantity` INT, `unit_price` DECIMAL(10,2), `security_deposit_amount` DECIMAL(10,2) default 0 | junction orders ↔ products |
| 12 | `meetup_details` | `order_id` **PK and FK** (`fk_md_order`), `premise_type` VARCHAR(20) default 'school_premise', `safe_zone_id` NULL FK (`fk_md_zone`), `street_name`, `building_name`, `floor_number`, `room_number` (all NULL), `off_campus_ack` INT default 0, `scheduled_at` NULL, `notes` VARCHAR(500) NULL | 1:1 with orders |
| 13 | `reviews` | `review_id` PK, `order_id` FK, `reviewer_id` FK → users.user_id, `store_id` FK, `product_id` NULL FK, `rating` INT, `comment` VARCHAR(500) NULL, `seller_reply` VARCHAR(500) NULL, `seller_replied_at` NULL, `created_at` | FK names `fk_reviews_order/_reviewer/_store/_product` |
| 14 | `store_transactions` | `transaction_id` PK, `store_id` FK (`fk_st_store`), `type` VARCHAR(20) (sale / fee / payout / adjustment), `order_id` NULL FK (`fk_st_order`), `description` VARCHAR(255), `amount` DECIMAL(10,2) signed, `transacted_at` | |

Done-check for the whole set: `php artisan migrate:fresh` shows 21 migrations DONE, and `SHOW TABLES` lists the 18 core tables.

## 3. Models (exact relationship names, because the backend code calls these)

| Model (`app/Models/`) | `$primaryKey` | Relationships (method name → type) |
| --- | --- | --- |
| `VendorType` | `vendor_type_id` | `vendorProfiles()` hasMany |
| `Category` | `category_id` | `parent()` belongsTo Category (`parent_id`), `children()` hasMany Category (`parent_id`), `products()` hasMany |
| `CampusSafeZone` (`$table = 'campus_safe_zones'`) | `safe_zone_id` | `campus()` belongsTo |
| `Store` | `store_id` | `owner()` belongsTo User (`owner_user_id` → `user_id`), `products()` hasMany, `vendorProfile()` hasOne, `defaultMeetupZone()` belongsTo CampusSafeZone, `reviews()` hasMany, `transactions()` hasMany StoreTransaction |
| `VendorProfile` | `store_id` (`public $incrementing = false;`) | `store()` belongsTo, `vendorType()` belongsTo |
| `Product` | `product_id` | `store()` belongsTo, `category()` belongsTo, `images()` hasMany ProductImage (order by `sort_order`), `meetupZone()` belongsTo CampusSafeZone, `reviews()` hasMany |
| `ProductImage` | `image_id` | `product()` belongsTo |
| `Cart` | `cart_id` | `user()` belongsTo, `items()` hasMany CartItem |
| `CartItem` | `cart_item_id` | `cart()`, `product()` belongsTo |
| `Order` | `order_id` | `buyer()` belongsTo User (`buyer_id`), `store()` belongsTo, `items()` hasMany OrderItem, `meetup()` hasOne MeetupDetail, `review()` hasOne |
| `OrderItem` | `order_item_id` | `order()`, `product()` belongsTo |
| `MeetupDetail` (`$table = 'meetup_details'`) | `order_id` (not incrementing) | `order()`, `safeZone()` belongsTo |
| `Review` | `review_id` | `order()`, `reviewer()` (User, `reviewer_id`), `store()`, `product()` belongsTo |
| `StoreTransaction` | `transaction_id` | `store()`, `order()` belongsTo |
| `User` (exists: add these two) | `user_id` | `store()` hasOne Store (`owner_user_id`, `user_id`), `cart()` hasOne Cart |

Custom timestamp names: in `Product`, set `const CREATED_AT = 'posted_at';`. Where a table has only one timestamp, set `public $timestamps = false;` and let the DB default fill it.

## 4. Seeders (what tomorrow's pages must show)

Add to `LookupSeeder`:
- `vendor_types`: Printing, Food (draft).
- `categories` (these names match the frontend): Tech Items (merchandise), School Supplies (essential), School Uniform (merchandise), School Books (merchandise).
- `campus_safe_zones`: Library Lobby (Main), Student Center (Main), Annex Guard House (Annex) (draft).

New `CatalogSeeder` (called from `DatabaseSeeder` after the users), copying the mockup so the pages look the same:

Sellers: one user + one store each (password `password`, status active).

| Mock seller id | Store name | Owner (user) | Type |
| --- | --- | --- | --- |
| 1 | Daniel Nacionales | Daniel Nacionales, CCS student (department 1) | student |
| 2 | EduStore Hub | vendor account + `vendor_profiles` row | vendor |
| 3 | Uniform Center | vendor account + `vendor_profiles` row | vendor |
| 4 | Bookish Corner | vendor account + `vendor_profiles` row | vendor |
| 5 | Gadget World | vendor account + `vendor_profiles` row | vendor |
| 6 | Campus Thrift | student | student |

Products (`stock_count` 10 unless you want variety; `item_condition`: New → `brand_new`, Like new → `like_new`, Good → `annotated_good` [confirm with the team]). Each with one `product_images` row (`is_primary` = 1) using the path shown; products 11 and 12 have no image yet.

| # | Name | Category | Price | Store (mock seller) | Condition | Image path |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | Buds 2 Pro TWS Bluetooth 5.4 | Tech Items | 120.00 | 1 | Good | /images/productList/product-card/buds.jpg |
| 2 | Premium Hardbound Notebook | School Supplies | 45.00 | 2 | Like new | /images/productList/product-card/notebook.jpg |
| 3 | Official School Blazer | School Uniform | 850.00 | 3 | Good | /images/productList/product-card/blazer.jpg |
| 4 | Advanced Organic Chemistry | School Books | 1200.00 | 4 | Good | /images/productList/product-card/chemistry.jpg |
| 5 | Mechanical Pencil Set | School Supplies | 25.00 | 2 | New | /images/productList/product-card/pencil.jpg |
| 6 | Wireless Optical Mouse | Tech Items | 350.00 | 5 | Good | /images/productList/product-card/mouse.jpg |
| 7 | White Laboratory Gown | School Uniform | 450.00 | 3 | New | /images/productList/product-card/gown.jpg |
| 8 | Calculus Early Transcendentals | School Books | 1500.00 | 4 | Good | /images/productList/product-card/calculus.jpg |
| 9 | Portable Power Bank 10k | Tech Items | 600.00 | 5 | New | /images/productList/product-card/powerbank.jpg |
| 10 | Scientific Calculator FX-991 | School Supplies | 1100.00 | 2 | Good | /images/productList/product-card/calculator.jpg |
| 11 | Ergonomic Laptop Stand | Tech Items | 750.00 | 5 | New | (none) |
| 12 | Architectural Drafting Set | School Supplies | 1800.00 | 2 | Good | (none) |

Descriptions: copy them from `server/app/Support/Mock/MockProducts.php`.

Optional but great for the presentation: a few sample `orders` + `order_items` (status `completed`) and `reviews` for products 1–3, so the ratings and "sold" counts are real instead of 0, and the draft reports R1–R7 return rows.

## 5. Factories (for tests)

`server/database/factories/StoreFactory.php`, `ProductFactory.php`, `CategoryFactory.php`. Done-check: `Product::factory()->create()` works in `php artisan tinker` (it should create its store, owner and category).

## 6. When you're done

- [ ] `php artisan migrate:fresh --seed` → no errors
- [ ] `php artisan test` → all pass
- [ ] PR `db/core-tables` → `backend`, and tell John. He then switches `/products` and `/products/{id}` to these tables.
