# GCIFY backend plan

Written 2026-11-10 for John Paul (backend, Platform Administration) and Jarell (database).
Baseline: `main` at `99dc36b` (= `origin/main` after `git fetch --all`). Tests on that commit: 155 passed (`php artisan test`).
Design source: `gcify_core_draft.sql` (18 tables, instructor-approved). It is only in `Downloads/gcify-claude-code-export/database/`; the repo's `database/schema/` is still empty.

---

## 1. Catch-up: what changed in the last 2 weeks

`git log --all --since="2 weeks ago"`: 130 commits. Files touched per author and area (non-merge commits):

| Author | Pages (views) | Components | Routes | Controllers | Migrations | Models | Tests | Images | Other |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| Elijah Josh V. Opriasa (97 commits) | 142 | 237 | 12 | 19 | 0 | 2 | 35 | 77 | mock data 18, JS/CSS 28, docs 13 |
| Raccooncon (19) | 20 | 18 | 5 | 0 | 0 | 0 | 0 | 49 | |
| John Paul Jacobo (10) | 5 | 1 | 1 | 5 | 12 | 10 | 19 | 0 | seeders 9, docs 5 |
| copilot-swe-agent[bot] (4) | 1 | 1 | 1 | 4 | 0 | 0 | 3 | 0 | Pint fixes |

What that means:

- **Frontend (Elijah, merged to `main` as PR #18 `99dc36b`):** full seller hub (orders, promotions, messages, reviews, payout, settings), full vendor hub (dashboard, products, inventory, orders, payouts, promotions, reviews, messages, store and user settings), vendor directory (`/vendors`), organizations pages, support pages, a mobile-first pass, a shared `x-ui.select` component, and a `RoleResolver` + `RoleComposer` for the header.
- **Roles on `main` are fake:** `app/Models/User.php` maps 5 demo emails to roles (`buyer@test.com`, `seller@test.com`, `vendor@test.com`, `admin@test.com`, `developer@test.com`), and `DatabaseSeeder` creates those accounts. About 43 references in 8 test files depend on them.
- **Backend (John, branch `feature/users-table-pk`):** `user_id` PK, lookup tables, core-draft `users` columns, admin users page. It is pushed to GitHub but **not merged into `main`**, and its history has every commit twice (old copies from before the co-author line was removed, plus a merge, `1b152a9`). `main` has moved so far that merging it would conflict in `User.php`, the register view, the header, the seeder and the tests. **Plan: don't merge it; re-apply its work on the new `backend` branch.**
- **Migrations on `main`:** still only Laravel's 3 defaults. No domain tables, and `User` is the only model.

## 2. Pages and the backend they need

63 pages and 101 components in `server/resources/views`. "Mock" = a class in `app/Support/Mock/`; "inline" = a hard-coded `@php` array in the Blade file; "static" = fixed text.

| Page(s) | Data shown now | Source now | Backend needed (route → controller → model → table) |
| --- | --- | --- | --- |
| `landing/index` (`/`) | categories, vendors, flash deals, stats, steps | Mock `MockLanding` | `LandingController` → `Category`, `Store`, `Product` → `categories`, `stores`, `products` (stats = COUNTs) |
| `products/index` (`/products`) | product grid: name, price, image, category, rating, seller | Mock `MockProducts::all` | `ProductController@index` → `Product` + `Store` + `ProductImage` → `products`, `stores`, `product_images`, `categories` |
| `products/show` (`/products/{id}`) | product detail, seller card, related, buy/owner buttons | Mock `MockProducts`, `MockSellers` + `ViewerState` | `ProductController@show` → same + `User` (owner), `Department` |
| `products/vendor-show` | vendor product (ids 101+) | Mock `MockVendors::products` | same `products` table (vendor stores) |
| `vendors/index`, `vendors/products` | vendor directory | Mock `MockVendors` | `VendorController` → `Store` + `VendorProfile` + `VendorType` |
| `vendor/show` (`/vendor/{id}`) | storefront | Mock `MockVendors` | `VendorController@show` → `stores`, `vendor_profiles`, `products` |
| `vendor/*` (10 hub pages) | vendor dashboard, products, orders, payouts, ... | inline | vendor-approved middleware + `stores`, `products`, `orders`, `store_transactions` |
| `seller/*` (9 hub pages) | seller dashboard, listings, orders, payout, ... | Mock `MockSellerListings` + inline | seller = owns a `stores` row; `products`, `orders`, `store_transactions` |
| `cart/index`, `products/cart` | cart lines grouped by seller | Mock `MockCart` + inline | `CartController` → `Cart`, `CartItem` → `carts`, `cart_items` |
| `checkout/index` | order summary, meet-up spots, payment options | Mock `MockOrder` | `CheckoutController@store` → `orders`, `order_items`, `meetup_details`, `campus_safe_zones` |
| `profile/edit`, `profile/show` (`/u/{id}`) | own profile, listings, purchases, chat | Mock `MockProducts`, `MockSellers` + inline | `ProfileController` → `User`, `Store`, `Product`, `Order` |
| `organization/index`, `organization/show` | orgs, events | inline + `OrganizationController` (own repository) | no table in the core draft (see conflicts) |
| `auth/*` (6) | login, register, verify, reset | static | Breeze controllers + `users` |
| `about/*` (9), `support/*` (3), `dev/empty-state`, `dashboard` | text pages, contact form | static / inline | none (support form only sends mail) |
| `layouts/*` (5) | shell, notifications bell | Mock `MockNotifications` | notifications table (not in core draft) |

Components (101), grouped:

| Folder | Components | Data |
| --- | --- | --- |
| `products/` (15) | breadcrumb, category-cards, cta-buyer/guest/owner, deal-card, listing-card, listing-form-modal, meetup-location, page-banner, product-card, product-filters, product-toolbar, reviews, vendor-product-card | from page props; `reviews` and `meetup-location` have inline placeholders → `reviews`, `campus_safe_zones` |
| `landing/` (12) | brand-banner, campus-map, category-grid, feature-strip, flash-deals, hero, how-it-works, partner-row, sell-cta, stats, vendor-icon, vendor-showcase | page props; `vendor-showcase` uses `MockLanding::meetups` |
| `cart/` (3), `checkout/` (2) | cart-item, mini-cart, suggestion-card, option-radio, step-card | `mini-cart` reads `MockCart::items` → `cart_items` |
| `layout/` (5), `layouts/` (2), `dashboard/` (1) | header, footer, bottom-bar, notifications, role-switcher, base, vendor, shell | header role via `RoleComposer`; `notifications` reads `MockNotifications` |
| `seller/` (9), `vendor/` (1) | data-table, filter-bar, page-header, pagination, search-input, section-heading, select, stat-card, toast, store-status | page props |
| `chat/` (4), `messaging/` (1), `profile/` (2) | bubble, composer, header, inbox, messenger, chat-window, order-card | inline (messages: not in core draft) |
| `ui/` (17), root (15), `about/` (5), `auth/` (2), `organization/` (3), `support/` (2) | buttons, inputs, modals, rating, badges, Breeze bits, page sections | presentational, no backend |

## 3. Schema: built vs `gcify_core_draft.sql`

| Table | On `main` | On `feature/users-table-pk` | Notes |
| --- | --- | --- | --- |
| users | Different | Done | `main`: Laravel default (`id`, `name`). Branch: `user_id`, `first_name`, `last_name` + all draft columns |
| campuses, colleges, departments | Missing | Done | |
| vendor_types, categories, campus_safe_zones | Missing | Missing | |
| stores, vendor_profiles | Missing | Missing | |
| products, product_images | Missing | Missing | |
| carts, cart_items | Missing | Missing | |
| orders, order_items, meetup_details | Missing | Missing | |
| reviews, store_transactions | Missing | Missing | |
| Laravel tables (sessions, cache, jobs, password_reset_tokens) | Present | Present | framework tables, kept as Laravel needs them |

Summary: on `main`, 0 of 18 done, 1 different, 17 missing.

---

## 4. Tonight's demo slice

Goal for tomorrow: the mockup looks the same, but these parts come from MySQL.

| # | Item | What it proves |
| --- | --- | --- |
| a | Migrations + seeders for the 11 tables the catalog needs (`campuses`, `colleges`, `departments`, `users` changes, `vendor_types`, `categories`, `campus_safe_zones`, `stores`, `vendor_profiles`, `products`, `product_images`). Seed data = the draft's sample rows **plus the 12 products and 6 sellers the mockup already shows**, so the pages look the same. | The design runs on real MySQL with table-named PKs and RESTRICT FKs |
| a2 | *(if time)* The other 7 tables as migrations only (`carts`, `cart_items`, `orders`, `order_items`, `meetup_details`, `reviews`, `store_transactions`) | The full 18-table schema runs |
| b | Register + login: students/faculty need `@gordoncollege.edu.ph` and become `active` after email verification; vendors may use any email and stay `pending` until an admin approves; `suspended` can't log in | The registration rule works |
| c | `/products` and `/products/{id}` read from the database (same array shape as today, so the views don't change) | Catalog shows real data |
| d | `/admin/users` (admin only): list, search, filter; **Approve** (pending vendor → active) and **Suspend / Activate** | Platform Administration works |

**Needs your OK before Phase 3: the `users` primary key.** `main`'s `0001_01_01_000000_create_users_table.php` uses `$table->id()` and `name`. Options:

- **A (recommended):** edit that migration to `user_id` + `first_name`/`last_name`, as on `feature/users-table-pk`. Cleanest for the defense. Everyone runs `php artisan migrate:fresh --seed` once. Your rules say I must ask before changing a migration on `main`.
- **B:** leave it alone and add a new migration that renames `id → user_id` and splits `name`. No existing file changes, but the `users` story becomes "created, then renamed", and the key stays BIGINT instead of INT.

**Bridges so the frontend keeps working (no view edits):**

- `$user->name` = first + last name (read-only accessor).
- `$user->role`: the 5 `@test.com` demo accounts keep their mapped role (dev tooling and 43 test references depend on it). For every other account: `is_admin = 1` → `admin`; `user_type = vendor` → `vendor`; owns a store → `seller`; otherwise `buyer`.
- `ownedVendorId()` = the vendor's `store_id` (demo map kept as a fallback for `vendor@test.com`).
- `ProductController` builds the same array the views read now (`id, name, title, price, image, category, tag, condition, seller, seller_id, seller_title, rating, ...`) from the models.

---

## 5. Jarell: database tasks (parent-first order)

Folder: `server/database/`. Every migration: `increments('x_id')`, explicit FK columns, `->cascadeOnUpdate()->restrictOnDelete()`, status columns `string(20)` with values in a comment, money `decimal(10,2)`. Every model sets `protected $primaryKey`.

Done-check for every migration: `php artisan migrate:fresh` runs with no error, and `SHOW CREATE TABLE <table>` shows the PK and FK names from the draft.

| # | File | Contents | Done-check (in addition to the above) |
| --- | --- | --- | --- |
| 1 | `migrations/0001_01_01_000000_create_users_table.php` (option A) | `user_id`, `first_name`, `last_name`, `email` (190) | `User::first()->user_id` works |
| 2 | `migrations/2026_11_10_000001_create_campuses_table.php` | `campus_id`, `name` UNIQUE | 2 rows after seeding |
| 3 | `…_000002_create_colleges_table.php` | `college_id`, `code` UNIQUE, `name`, `description`, `banner_path` | |
| 4 | `…_000003_create_departments_table.php` | `department_id`, FK `college_id` | inserting a department with a missing college fails (error 1452) |
| 5 | `…_000004_add_school_columns_to_users_table.php` | `username`, `student_id_number`, `phone`, `user_type`, `year_level`, `bio`, `profile_photo_path`, FK `campus_id`, FK `department_id`, `is_admin`, `status` | `users` matches the draft column list |
| 6 | `…_000005_create_vendor_types_table.php` | `vendor_type_id`, `name` UNIQUE | |
| 7 | `…_000006_create_categories_table.php` | `category_id`, self-FK `parent_id` (nullable), `name` UNIQUE, `kind` | a subcategory points to its parent |
| 8 | `…_000007_create_campus_safe_zones_table.php` | `safe_zone_id`, FK `campus_id`, `name`, `is_active` | |
| 9 | `…_000008_create_stores_table.php` | `store_id`, FK `owner_user_id` UNIQUE (1:1), `store_name`, `description`, FK `default_meetup_zone_id`, `status`, timestamps | a second store for the same user fails |
| 10 | `…_000009_create_vendor_profiles_table.php` | `store_id` PK + FK (1:1), `company_name`, `business_address`, FK `vendor_type_id` | |
| 11 | `…_000010_create_products_table.php` | all draft columns (FKs `store_id`, `category_id`, `meetup_zone_id`) | deleting a store that has products fails (error 1451) |
| 12 | `…_000011_create_product_images_table.php` | `image_id`, FK `product_id`, `path`, `is_primary`, `sort_order` | |
| 13–19 | `…_000012` to `…_000018`: `carts`, `cart_items`, `orders`, `order_items`, `meetup_details`, `reviews`, `store_transactions` | as in the draft | (planned next, or a2 tonight) |
| S1 | `seeders/LookupSeeder.php` | campuses, colleges, departments, vendor types, the frontend's 4 categories (Tech Items, School Supplies, School Uniform, School Books), safe zones | row counts match |
| S2 | `seeders/UserSeeder.php` | 1 admin, draft users Ana/Ben/Carla/Dan, the 5 `@test.com` demo accounts, 1 pending vendor, 1 suspended user | can log in as each |
| S3 | `seeders/CatalogSeeder.php` | stores for the mockup's 6 sellers + Carla's vendor store (+ `vendor_profiles`); the 12 mockup products with their existing image paths | `/products` shows 12 products |
| F1 | `factories/StoreFactory.php`, `ProductFactory.php`, `CategoryFactory.php` | for tests | used by feature tests |
| M | Models: `Campus`, `College`, `Department`, `VendorType`, `Category`, `CampusSafeZone`, `Store`, `VendorProfile`, `Product`, `ProductImage` | `$primaryKey`, `$timestamps` where the draft has none, relationships: `User hasOne Store`, `Store belongsTo User (owner_user_id)`, `Store hasMany Product`, `Store hasOne VendorProfile`, `Product belongsTo Store/Category`, `Product hasMany ProductImage`, `Category belongsTo/hasMany Category (parent_id)` | a test reads each relationship |

Tonight's reality: if Jarell can't do these tonight, John + Claude build them and Jarell reviews the PR against the draft tomorrow.

## 6. John: backend tasks

| # | Task | Files | Done-check |
| --- | --- | --- | --- |
| J1 | `User` model: `$primaryKey`, fillable (no `is_admin`/`status`), casts, relations, `name`/`role` accessors, `ownedVendorId()`, `isAdmin()` | `app/Models/User.php` | existing 155 tests still pass |
| J2 | Replace `->id` on users with `->user_id` / `getKey()` | `ProfileController`, `ViewerState`, `ProfileUpdateRequest`, tests that create users with a fixed `id` | grep shows no `user()->id` |
| J3 | Register rule | `RegisterRequest` (first/last name, `user_type`; school email required unless `vendor`), `RegisteredUserController` (status `pending`), `register.blade.php` (add 2 name fields + type select only) | tests: gmail student rejected, gmail vendor accepted as `pending` |
| J4 | Status rules | `app/Listeners/ActivateVerifiedUser.php` (student/faculty pending → active on verification; vendors untouched), `LoginRequest` (block `suspended`) | tests for each case |
| J5 | Middleware | `app/Http/Middleware/EnsureUserIsAdmin.php` (`admin`), `EnsureVendorApproved.php` (`vendor.approved`), aliases in `bootstrap/app.php`; `vendor.approved` on the `/vendor/*` hub group in `routes/web.php` | student → 403 on `/admin`; pending vendor → "awaiting approval" page |
| J6 | Admin users page | `routes/admin.php`, `Admin/UserController` (index, approve, updateStatus), `UpdateUserStatusRequest`, `resources/views/admin/users/index.blade.php`, header "Admin Dashboard" link | approve and suspend work in the browser |
| J7 | Catalog from DB | `ProductController@index/show` + `app/Support/ProductPresenter.php` (model → the array the views already read) | `/products` and `/products/1` load, data comes from MySQL |

## 7. Can show tomorrow vs planned next

| Can show tomorrow (if tonight goes to plan) | Planned next |
| --- | --- |
| Schema for users, lookups, stores, catalog running on MySQL with table-named PKs and RESTRICT FKs (`SHOW CREATE TABLE`) | Cart, checkout, orders, meetup details (one order per store, `unit_price` snapshot, stock decrement) |
| Register: school-email rule; vendor with gmail lands as `pending` | Order status flow `to_pay → pending_meetup → completed / cancelled` |
| Login blocks suspended accounts | Reviews (ratings on product pages would then be real) |
| `/products` and `/products/{id}` from MySQL | `store_transactions` ledger, seller/vendor payouts |
| Admin: list, search, approve vendors, suspend/activate users | Seller and vendor hubs, vendor directory, profile pages on real data |
| *(if a2 done)* all 18 tables run | Admin dashboard from reports R1–R7; product, review and safe-zone moderation |

## 8. Conflicts between the frontend and the schema

| Frontend expects | Core draft has | Plan |
| --- | --- | --- |
| `users.id`, `users.name` | `user_id`, `first_name` + `last_name` | option A + `name` accessor |
| `role` = buyer / seller / vendor / admin / **developer**, from an email map | `is_admin`, `user_type`, seller = owns a store; no "developer" | computed `role`; demo map kept only for the 5 demo accounts (dev tool) |
| one register form, school email for everyone | vendors may use any email, `pending` until approved | add `user_type` select; conditional rule |
| `rating`, `rating_qty`, `qty_sold`, `seller_reviews` numbers | derived from `reviews` / `order_items` (no stored counts, 3NF) | tonight these show 0 because there are no orders or reviews yet; real after Phase "reviews" **(the mockup's numbers will drop to 0)** |
| `condition` labels "Good", "Like new", "Brand New" | `item_condition` codes `brand_new`, `like_new`, `annotated_good`, `heavily_used` | store codes, map to labels in the presenter ("Good" → `annotated_good` [check with team]) |
| `tag` (e.g. "Tech Items") | `course_code_tag` (e.g. CCS102) | `tag` shows category name for now |
| product `status` "active" / "Sold" | `draft / active / reserved / sold / archived` | map |
| vendor products as a separate list (ids 101+, `MockVendors`) | one `products` table for all stores | stays mock tonight; same table later |
| prices as whole pesos | `DECIMAL(10,2)` | DECIMAL; views already use `number_format` |
| cart `variation`; flash-deal `original_price`, end time | not in draft | not tonight; needs a decision |
| delivery/courier, shipping fee, "GC discount"; payment Cash / GCash / Card | meet-up only; `payment_mode f2f / online` | **open decision**: placeholders, not decided here |
| organizations, events, messages, notifications | not in the 18 tables | out of scope for the core design; later |
| platform fee % | `platform_fee_amount` (placeholder 0.00) | **open decision**: stays 0.00 |

## 9. Notes

- Your local MySQL still has the schema from `feature/users-table-pk` (last `migrate:fresh` was on that branch), so `main`'s code may error locally until Phase 3 runs `migrate:fresh --seed` **[unverified]**.
- Old branch `feature/users-table-pk`: leave it as is tonight; delete it after `backend` is merged (needs your OK).
