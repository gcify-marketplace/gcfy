# Backend progress and to-do list

The shared tracker for the GCIFY backend (John Paul with Jarell).
Update it after every step: tick the box, add the commit, move the "Next up" pointer.

**Legend:** `[x]` done · `[ ]` to do · `[~]` started · `[?]` waiting on a decision

**Branch in progress:** `backend` (from `main` 99dc36b; replaces `feature/users-table-pk`, whose clean commits were cherry-picked in)
**Next up:** open the PR `backend` -> `main`; after merging everyone runs `php artisan migrate:fresh --seed` (Part C changed the schema). Then deployment (`docs/deployment.md`). Page-by-page status: "Final modules" table below.
**Last updated:** 2026-11-26

---

## Where the project stands (short version)

- **The database is Jarell's `database/schema/gcfy.sql`**: 39 tables, 61 FKs (all `ON UPDATE CASCADE ON DELETE RESTRICT`), models for every table.
- **No mock data left** (2026-11-25): `app/Support/Mock/` is deleted. Marketplace, cart, checkout, orders, Seller Hub, vendor directory + vendor pages, landing page (vendors, flash deals, stats, meet-ups), `/catalog` and the notifications bell all read the database. Landing copy and picture tiles live in `config/landing.php`.
- **Payment mode decided**: cash or GCash (`orders.payment_mode`). GCash buyers see the store's GCash account in My Purchases.
- **GC Campus Helpbot** answers from the server (`POST /support/helpbot`): FAQ and safety rules first, then **Google Gemini** (`gemini-3.5-flash`, free tier, about 2 s per answer, remembers the conversation), then the keyword fallback. Check with `php artisan gcfy:helpbot-test`.
- Still static (Blade views with sample text, no mock class): seller promotions / messages / settings pages and the vendor hub pages (`/vendor/dashboard` …). Their tables exist; wiring them is the next step.
- Full review from 2026-11-09: `gcify-claude-code-export/docs/STATUS_REVIEW.md` (the export folder is now in John's Downloads).

| Module | Status |
| --- | --- |
| Accounts and auth | Done: school email (students/faculty), email verification (real Gmail sending), vendors pending until approved, suspended users blocked at login and logged out mid-session |
| Platform Administration (John) | Mostly done: admin gate, `/admin` dashboard (summary cards + R1–R7 report tables), users (approve/suspend/activate), orders oversight |
| Stores and vendors | Partial: tables + data, vendor-approved gate. Seller Hub on real data (dashboard, products, inventory, orders, reviews, payout ledger); vendor hub pages still mock |
| Catalog | Done: `/products`, `/products/{id}`, `/u/{id}`, My Listings, create / edit / mark sold / archive a listing |
| Cart and checkout | Done: cart saved in DB; checkout = one order per store, price snapshot, stock decrement, meetup details, one transaction |
| Order status flow | Done: to_pay → pending_meetup → completed / cancelled, from the buyer purchases tab, the seller Orders page and the admin page |
| Reviews | Done on the product page (form + list + average). Seller reply form still to do |
| store_transactions ledger | Partial: sale row on completion. Fee rows wait for the fee % decision; payouts not built |

---

## Final modules (2026-11-26): end-to-end status per module

| Module | Status | Where |
| --- | --- | --- |
| User Identity & Behavior | Done: school-email register + verification, vendor approval, suspend / close account (deleted when no history, otherwise `status = closed`), profile photo + banner, notifications tab, chats tab, **wishlist saved in `wishlist_items`** (hearts + profile tab), login `?redirect=` back to the page | `AccountService`, `WishlistService`, profile tabs |
| Attention Engineering / Campaigns | Done: seller promotions (% off listings, Flash Deals on home), store promo codes (Vendor Hub), **platform campaign codes by admins** (`/admin/vouchers`, `vouchers.store_id NULL`), notification bell | `PromotionService`, `VoucherService`, `Admin\MarketplaceController` |
| Merchant / Store / Products / Catalog | Done: stores, listings CRUD + photos, vendor directory, **server-side search `?q=`** (name, description, course code, category, store, tag), **admin categories + listing moderation** (`/admin/catalog`), organizations **on the database** | `ProductController@index`, `OrganizationRepository` |
| Warehouse / Inventory & Supply Chain | Done: stock per listing, decrement at checkout, back on cancel / refund, low-stock bell, CSV bulk stock update + template | `VendorHub`, `InventoryImportService` |
| Promo-Coupons & Shopping Cart | Done: cart in DB, promo codes checked on the server, selected-lines checkout, one order per store | `CartService`, `VoucherService` |
| Payments & Order & Scheduling | Done: cash / GCash recorded, order flow `to_pay -> pending_meetup -> completed`, buyer "Order received", **platform fee 5% after 10 free orders** (`orders.platform_fee_amount` + `fee` ledger rows), payouts, **meet-up date/time at checkout + reschedule** | `FeeService`, `MeetupService`, `config/gcfy.php` |
| Logistics / Delivery / Last mile | Done (meet-up only, decided 2026-11-26): campus safe zones (**admin can add / hide**), scheduled hand-off, order tracking timeline on both sides, no shipping fee (checkout says "Free campus meet-up") | `MeetupService`, `OrderPresenter::timeline` |
| Returns & Refunds | Done: buyer asks within 7 days of completion, seller approves / rejects (note), item returned -> refunded: `refund` + `fee_reversal` ledger rows, stock back, `orders.status = refunded`; admins decide disputes at `/admin/returns` | `ReturnService`, table `order_returns` (Part C) |
| Customer Support | Done: contact form -> `support_tickets` (guests too), admin inbox `/admin/support` (answer by e-mail + bell, close), "Your support tickets" on the Contact page, help-center guide pages `/support/articles/{slug}`, Gemini helpbot, Report Seller -> `/admin/reports` | `SupportService`, `Admin\CustomerCareController` |
| System Admin & Lifecycle | Done: admin dashboard (R1–R7 + platform fees, open returns, open tickets), users (approve / suspend / activate, `closed` filter), orders, payouts, reports, returns, support, catalog, promo codes | `routes/admin.php` |

Still outside the code (team / deployment): real e-mail sending needs the project Gmail App Password in each `.env`; image storage on the cloud host; deployment itself (`docs/deployment.md`); demo accounts and the developer-only `?as=` preview stay for the presentation (local only).

---
## Running it locally (from `server/`)

1. Start XAMPP → MySQL.
2. Terminal 1: `npm run dev` (CSS/JS, auto-refreshes the browser)
3. Terminal 2: `php artisan serve`, then open `http://127.0.0.1:8000`
4. Test logins (password `password` for all, local only): `admin@gordoncollege.edu.ph` (admin), `ana.reyes@gordoncollege.edu.ph` (student), `carla.cruz@...` (vendor), `rico.tan@...` (suspended, cannot log in)
5. After pulling schema changes: `php artisan migrate:fresh --seed` (rebuilds the tables from Jarell's `gcfy.sql`; deletes local data). Tests need a `gcfy_test` database once: `CREATE DATABASE gcfy_test;`
6. Verification emails go to `storage/logs/laravel.log` (`MAIL_MAILER=log`)

---

## Rules we follow (decided)

- **PKs are named after the table** (`user_id`, `store_id`, ...), and an FK uses the same name as the PK it points to. Instructor rule. Decided 2026-11-09.
- **Follow John's core draft** (`gcify_core_draft.sql`, instructor-approved) when it disagrees with the frontend. Keep teammates' pages working with small "bridges" (e.g. `$user->name`, `$user->role` accessors) instead of rewriting them.
- FKs: `ON UPDATE CASCADE ON DELETE RESTRICT`. Money: `DECIMAL(10,2)`. Status columns: `VARCHAR(20)` with allowed values in a comment.
- Laravel's own tables (`sessions`, `cache`, `jobs`, `password_reset_tokens`) stay as Laravel needs them.
- Work on a feature branch, never straight on `main`. Every step gets tests, and `php artisan test` + `vendor/bin/pint --test` must pass.

---

## Phase 0: Decisions

- [x] PK naming: table-named (`user_id`) — 2026-11-09
- [x] Name columns: `first_name` + `last_name` (core draft) — 2026-11-09
- [x] `users.status` (agreed 2026-11-10): students/faculty need the school email and become active after verification; outside vendors may use any email and stay pending until an admin approves; admins can suspend/activate
- [?] Payment options: the UI shows Cash / GCash / Card; the draft has `f2f | online`
- [?] Real money or only a recorded payment status
- [x] Platform fee (2026-11-26): 5% of each completed order after a store's first 10 completed orders; set in `config/gcfy.php` (`GCFY_PLATFORM_FEE_PERCENT`, `GCFY_FEE_FREE_ORDERS`)
- [x] Delivery (2026-11-26): meet-up only, no courier or shipping fee; the buyer picks a safe zone + date/time, either side reschedules
- [x] Returns & refunds + organization columns (2026-11-26): small Part C in `gcfy.sql` (`order_returns`, 3 nullable columns), 40 tables / 63 FKs
- [?] Product variations (e.g. "Black", "Medium"; in the UI, not in the draft)
- [?] Cart stored in tables (`carts`, `cart_items`, as in the draft) or in the session
- [x] Who writes the schema: Jarell, in `database/schema/gcfy.sql` (the website runs it). Keep the `USE gcfy;` line and the `-- 2. SAMPLE DATA` heading
- [?] Image storage (team `docs/decisions.md` #9) and production DB host (#8)

## Phase 1: Foundation and users

- [x] `users` PK is `user_id` (`4e22a66`)
- [x] School-email rule on profile update, not just register (`4e22a66`)
- [x] Lookup tables `campuses`, `colleges`, `departments` + models + relationships (`00b9c25`)
- [x] Core-draft `users` columns: `first_name`, `last_name`, `user_type`, `status`, `is_admin`, `campus_id`, `department_id`, ... (`00b9c25`)
- [x] Register and profile forms use first/last name; register asks for `user_type` (`00b9c25`)
- [x] `LookupSeeder` with the draft's sample rows (`00b9c25`)
- [x] Tests: `UserSchemaTest` (relationships, FK check, accessors, admin can't be set from a form)
- [x] Run `php artisan migrate:fresh --seed` on local XAMPP MySQL (MariaDB 10.4.32): all 7 migrations OK, first real MySQL run of our schema — 2026-11-09
- [x] Local dev setup running: Laravel on `http://127.0.0.1:8000`, Vite on `5173`; all main pages return 200 — 2026-11-09
- [x] Pending → active on email verification; suspended users blocked at login
- [x] Email verification flow fixed: register → "Verify your email" page (shows the address, resend, link expiry, spam tip) → click the link → "Email verified" page (vendors: "waiting for admin approval"). Unverified login goes to the verify page; opening the link while logged out works after logging in. GCfy-worded email. `RegistrationFlowTest` (10 tests); checked live on the local server
- [?] Real email sending: code is ready; needs a project Gmail account + App Password in each `.env` (steps in `.env.example`). Until then `MAIL_MAILER=log` writes the email to `storage/logs/laravel.log`

## Phase 2: Platform Administration, part 1 (John's module)

- [x] `admin` middleware: only `is_admin = 1` can open `/admin/*` (`EnsureUserIsAdmin`)
- [x] Seed an admin account + the draft's sample users (Ana, Ben, Carla, Dan) + one pending, one suspended
- [x] Admin users page `/admin/users`: list, search by name/email, filter by status, totals per status (GROUP BY)
- [x] Suspend / activate a user (`users.status`); can't change yourself or another admin
- [x] Navbar "Admin Dashboard" link now goes to `/admin/users` (`header.blade.php`)
- [x] Tests: `AdminUsersTest` (12 tests)
- [x] Approve pending vendors on `/admin/users` (`e30f5d4`)
- [x] `vendor.approved` middleware on the Vendor Hub (`05011c9`)
- [x] Log out a user who is suspended while already logged in (`LogOutSuspendedUser` on every web request, `SuspendedSessionTest`)
- [x] Admin dashboard `/admin`: summary cards + 7 report tables, styled with the frontend's own `x-seller.page-header` / `x-seller.stat-card` (same look as the vendor dashboard). The queries are R1–R7 as hand-written SQL in `app/Services/AdminReports.php` (shown from the code in the demo, not on the page); shared Dashboard / Users / Orders tabs; navbar link points here. Swap in Jarell's final R1–R7 SQL when ready

## Phase 3: Stores and catalog (built by John + Claude on 2026-11-10; Jarell reviews, see docs/JARELL_HANDOFF.md)

- [x] Tables: `vendor_types`, `campus_safe_zones`, `categories`, `stores`, `vendor_profiles`, `products`, `product_images` (`ff49d97`)
- [x] Models + relationships (`User hasOne Store`, `Store hasMany Product`, `Category` self-reference, ...) (`ff49d97`)
- [x] CatalogSeeder: the mockup's 6 sellers and 12 products as real rows (`ff49d97`)
- [x] `/products`, `/products/{id}`, `/u/{id}`, My Listings read from the database via `ProductPresenter` (`d28485e`)
- [x] Seller check: every Seller Hub page shows only the logged-in user's own store (`$user->store`); no store = empty pages, and the first listing opens a store. Seller mode stays a session switch (frontend design)
- [x] Create / edit a listing from the modal (FormData + photo upload to `storage/listings`), mark as sold, "Delete" = archive (orders keep pointing to it, RESTRICT). First listing opens a store named after the user. Pending/suspended accounts cannot post (`ListingService`, `ListingController`, `ListingTest`). Not stored yet: additional tags (Part B), payment methods + custom meet-up address (team decisions)
- [~] Replace mocks: `MockSellerListings` no longer used (file kept until you OK deleting it); still to do: `MockVendors` (vendor directory + products 101+), `MockLanding`, `MockCatalog`
- [ ] Admin: vendor/store verification, product and category moderation, safe-zone management

## Phase 4: Cart, checkout and orders

- [x] Tables: `carts`, `cart_items`, `orders`, `order_items`, `meetup_details` (`411e967`)
- [x] Add to cart / update quantity / remove saved in the DB (`b739951`)
- [x] Checkout: **one order per store**, `unit_price` snapshot, stock decrement, `meetup_details`, clear the cart, all in one DB transaction (`429a17a`)
- [x] Totals recomputed on the server (`429a17a`)
- [x] Order status flow: `to_pay → pending_meetup → completed` or `cancelled` (`4e99b8c`)
- [x] Admin: order and meet-up oversight, `/admin/orders` (`4e99b8c`)
- [x] Buyer "My Purchases" (profile, cancel while To Pay) and seller "Order Management" (confirm meet-up, mark completed, cancel) on real data via `OrderPresenter` (`OrderPagesTest`)
- [x] Payment mode (decided 2026-11-25): `orders.payment_mode` = `cash` | `gcash`; GCash orders show the store's default GCash account (`payment_methods`) in My Purchases; seller Orders page counts Cash / GCash
- [?] Platform fee: still 0.00 until the team decides the %

## Phase 5: After the order

- [x] Tables `reviews`, `store_transactions` + sample data; ratings/sold counts on product pages are derived (`411e967`)
- [x] Ledger: a `sale` row is added when an order is completed (`4e99b8c`)
- [x] Review form on the product page: rating 1–5, comment, only buyers with a completed order, one review per order; average + breakdown computed from `reviews` (`ReviewService`, `ProductReviewTest`). Seller reply is shown; the seller reply form is in the seller hub "Reviews" (still mock)
- [ ] Ledger: fee rows (after the fee % decision) and payouts
- [ ] Admin: review moderation, fee and trial settings
- [x] Admin reports R1–R7 on `/admin` (`AdminDashboardTest`)

## Phase 6: Wrap-up

- [ ] Delete `app/Support/Mock/` and the DEV-only `?as=` overrides
- [x] Hand-written SQL script `database/schema/gcfy.sql` by Jarell (`2f9a93b`, 2026-11-11): checked in a throwaway MariaDB database — runs with 0 errors, **39 tables / 61 FKs, all CASCADE/RESTRICT**, sample rows in every table, R1–R12 run, and `gcfy:check-schema` says **18/18 core tables match the website**. Tip for Jarell: the file is saved with a UTF-8 BOM; phpMyAdmin is fine with it, the mysql command line is not (save as "UTF-8" without BOM). ERD in `database/erd/` still to do
- [x] Part B design: 21 more tables the current frontend needs (chat, notifications, wishlist, tags, promotions, vouchers, payouts, payment methods, store contacts/images, reports, support tickets, organizations), 33 more FKs, so **39 tables / 61 FKs** in total. Column lists in `gcfy.sql` 1.19–1.39, page-by-page reasons in `docs/JARELL_HANDOFF.md` "Part B". Tested on MariaDB 10.4: all 61 FKs CASCADE/RESTRICT, UNIQUE / PK=FK / RESTRICT checks fail as expected
- [x] **Jarell's script is the website's database source** (2026-11-11): migration `2026_11_11_000001_create_gcfy_tables_from_sql` runs sections 0+1 of `database/schema/gcfy.sql` (`App\Support\GcfySchema`); the 18 old table migrations are deleted; Laravel keeps only its own tables (sessions, password resets, cache, jobs). Tests run on MySQL `gcfy_test` (guard refuses any non-`_test` database or a cached config); CI uses a MariaDB service. Models for all 21 Part B tables + relations (`Store::paymentMethods`, `Product::tags`, `User::preference`, `User::gcfyNotifications` — not `notifications()`, Laravel uses that name). `GcfySchemaTest`: 39 tables, 61 FKs, models work. 284 tests passing
- [ ] Next: Part B features page by page (promotions + vouchers, messages, settings + payment methods, payout requests, notifications bell, wishlist, vendor reports + admin moderation, contact form, organizations)
- [ ] Update ERD / flowchart to match the migrations
- [ ] Open the PR; teammates run `php artisan migrate:fresh --seed` after merging

---

## Frontend ↔ backend map (checked 2026-11-10)

Frontend state: every teammate branch (`feature/seller-dashboard-optimization`, `frontend/phase-2.0-push`, `organization-page`) is already merged into `main`, and `backend` contains all of `main`. So the table below is the current frontend.

**Legend:** **Real** = reads/saves MySQL · **Mock** = `app/Support/Mock/*` or data typed in the view · **Static** = content page, no data needed

| Page / part | Route | Status | What's still needed (backend side) |
| --- | --- | --- | --- |
| Product list, product page | `/products`, `/products/{id}` | Real | Products 101+ still come from `MockVendors` |
| Seller profile, My Listings | `/u/{id}` | Real | Banner color + avatar not saved (needs 2 columns, `ProfileController`) |
| Cart, Add to Cart, mini-cart | `/cart` | Real | Voucher codes are client-side only |
| Checkout | `/checkout` | Real | — |
| Admin: dashboard, users, orders | `/admin`, `/admin/users`, `/admin/orders` | Real | — |
| Register / login / profile edit | `/register`, `/login`, `/profile` | Real | Guest `?redirect=` back to the product page |
| Buyer purchases | `/profile?tab=purchases` | Real | — |
| Seller Hub | `/seller/dashboard`, `products`, `inventory`, `orders`, `reviews`, `payout` | Real | `promotions`, `messages`, `settings` need Part B tables; payout *requests* need `payout_requests` |
| Vendor hub (10 pages) | `/vendor/*` | Mock (gate is Real) | Same as seller hub, for vendor stores |
| Vendor directory + vendor page | `/vendors`, `/vendor/{id}` | Mock (`MockVendors`) | Read `stores` + `vendor_profiles` |
| Landing page | `/` | Mock (`MockLanding`) | Featured products/vendors from the DB |
| Catalog | `/catalog` | Mock (`MockCatalog`) | Same query as `/products` |
| Listing create/edit modal | (modal) | Real | Additional tags and payment methods not stored yet |
| Product reviews | (product page) | Real | Seller reply form (seller hub) |
| Notifications bell | (header) | Mock (`MockNotifications`) | Part B table `notifications` |
| Chat / messages | `/seller/messages`, `/vendor/messages` | Mock | Part B `conversations`, `messages`, `user_blocks` |
| Organizations | `/organizations/*` | Mock (`OrganizationRepository`) | Part B `organizations`, `organization_events`, `college_services` |
| Promotions, vouchers, cart promo code | `/seller/promotions`, `/vendor/promotions`, `/cart` | Mock | Part B `promotions`, `promotion_products`, `vouchers`, `voucher_redemptions` |
| Payouts, payment methods | `/seller/payout`, `/vendor/payouts`, settings pages | Mock | Part B `payment_methods`, `payout_requests` |
| Store settings (contacts, logo, banner) | `/vendor/store-settings`, `/vendor/{id}` | Mock | Part B `store_contacts`, `store_images` |
| Wishlist heart, report vendor, contact form | `/vendors/products`, `/vendor/{id}`, `/support/contact` | Mock | Part B `wishlist_items`, `store_reports`, `support_tickets` |
| About, legal, support, blog | various | Static | — |

### Frontend changes to tell Elijah / Raccooncon about

- [ ] Navbar "Admin Dashboard" now opens `/admin` (dashboard), with tabs to Users and Orders
- [ ] Register page has First Name, Last Name and an account type dropdown (may need restyling)
- [ ] Add to Cart, cart quantity/remove and checkout now really save. These `TODO(backend)` notes are out of date and can be removed: `cart/index.blade.php` lines 89, 227, 271; `components/cart/cart-item.blade.php` line 5; `components/products/cta-buyer.blade.php` line 37 (add-to-cart part)
- [ ] When we replace a mock page, we keep their markup and only swap the data (same array shape), so they don't need to change their views
- [ ] 2026-11-11 wiring (small markup additions only): profile "My Purchases" (real orders, To Meet Up filter, Cancel button), seller "Order Management" (real actions menu), product reviews (real form; shown only to buyers with a completed order), listing modal (Publish / Confirm Update now save; server errors show in the footer), product page (status banner; Mark as sold / Delete submit). New category "Digital Services" exists in the database
- [ ] Ask before building: payment options (Cash / GCash / Card vs `f2f | online`), courier/shipping fee, product variations; they're in the UI but not in the design
- [ ] 2026-11-25 TODO(backend) round (markup changes, all small):
  - Seller promotions modal: Discount is a number (% off) and Duration is two date fields (Starts / Ends); "Applicable products" lists the store's real categories
  - Seller settings: "Meet-up Campus" became "Default Meet-up Spot" (real campus safe zones); e-cash providers are GCash / Maya / Bank (no ShopeePay: `payment_methods.provider` is gcash | maya | bank); accounts show Default / Make default
  - Payout modal: picks one of your real e-cash accounts; minimum ₱100
  - Vendor promotions (promo codes): "Free shipping" type removed (no shipping in the core design)
  - Vendor products: SKU is read-only (product code GC-00101, no SKU column); Category is a dropdown; "Image URL" became a photo upload
  - Vendor inventory: Bulk Update Stock takes CSV only (no XLSX library) and "Download template" works
  - Vendor store settings: "Company Type" became "Vendor Type" (`vendor_types`; there is no legal company-type column)
  - Cart: Check Out links send the selected lines (`/checkout?items=...`); a "Remove code" link shows under an applied code
  - Chat bubbles: the "Dummy conversation — not saved" pill is gone; attach / photo buttons say "not available yet"
  - Shared helper `window.gcfyApi.send(method, url, body)` (resources/js/api.js) for every new form; use it for future fetch calls

---

## Team coordination

- [ ] Ask Elijah/Raccooncon about the 23 unmerged commits on `feature/seller-dashboard-optimization` (checkout `store()` stub, `VendorController`) before we touch those controllers
- [ ] Confirm with Jarell how we split Phases 3–5
- [ ] Export the current Lucidchart as JSON for comparison

---

## Progress log

| Date | Commit | What changed |
| --- | --- | --- |
| 2026-11-26 | see `git log` | Demo-day sweep: Buy Now really adds the item and opens checkout with only it selected (`POST /buy-now/{product}`, product + store pages); checkout quantity / Remove now reach the order; Profile > Settings is a real form (name, username, phone, program, year, campus, student ID, bio) + Change Password + Delete Account, header and public profile show the saved info; product page Mark as sold / Delete really save (were demo toasts); store page Add to Cart saves; product-card + button works; landing "TODO: image" boxes replaced; dead Attach / org buttons removed. Link crawl of ~750 pages as 5 roles: 0 broken links / server errors (405 tests) |
| 2026-11-26 | see `git log` | Final modules: platform fee (10 free orders, then 5%), meet-up date/time + reschedule + tracking timeline, buyer "Order received", Returns & Refunds (Part C `order_returns`), support tickets + admin inbox + guide pages, wishlist in DB, server-side search, login `?redirect=`, organizations on the database, admin catalog / safe zones / listing moderation / platform promo codes, account close, profile notifications + messages tabs; fixed Vendor Orders fake KPI numbers and the seller Orders payment filter (394 tests, headless Chrome 62 + 3 pages with 0 JS errors) |
| 2026-11-25 | `b50d9bf` | Full test round: 375 automated tests, 83-step end-to-end run on a fresh `gcfy_e2e` database, headless Chrome on 44 pages (0 JS errors after fixes). Fixed: Vendor Orders Alpine break, reviews `freshId`, Add New Product button scope, relative upload image paths |
| 2026-11-25 | `7908e92` | Vendor Hub on real data (dashboard, products + photo upload, inventory + CSV import / template, orders status buttons, reviews reply, payouts, store settings, user settings); order / low-stock bells follow user_preferences; `/products?vendor=` filter (372 tests, live smoke test: all pages 200) |
| 2026-11-25 | `820ad30` | Chat on real data: `conversations` / `messages` / `user_blocks`; Seller Hub + Vendor Hub inboxes, Message Seller opens the chat dock, 5-second polling, read / unread / block saved (362 tests) |
| 2026-11-25 | `8351531` | Promo codes: cart box checks codes on the server, checkout saves `voucher_redemptions` (order total = subtotal - discount), Vendor Hub Promotions manages the store's `vouchers`, `GCFY10` / `GCMARKET20` seeded; checkout orders only the selected cart lines; real cart suggestions (357 tests) |
| 2026-11-25 | `ece0588` | Seller Hub settings / payment methods / payout requests (+ `/admin/payouts`), seller promotions (promo price on product page, cart and checkout), Report Seller -> `store_reports` (+ `/admin/reports`), profile banner color + photo saved (350 tests) |
| 2026-11-25 | `f4fb4a8` | Jarell's revert of the FrontPhase2-polish merge recorded but not applied (team kept Elijah's helpbot UI / mobile polish); `backend` ready for the PR into `main` (327 tests, Pint clean) |
| 2026-11-25 | see `git log` | Helpbot fully on Google Gemini (`AI_PROVIDERS="gemini"` default, `.env.example` = Gemini setup); OpenRouter kept only as an optional commented-out backup |
| 2026-11-25 | see `git log` | Helpbot AI moved from OpenRouter (account refused every model call) to Google Gemini: `AiChatClient`, `AI_*` settings, per-model fallback; tested live through `/support/helpbot` |
| 2026-11-25 | see `git log` | Mock data moved to the database (vendor directory: `VendorDirectorySeeder` + `VendorPresenter`; landing: `LandingPresenter` + `PromotionSeeder`; bell: `NotificationService` + read/dismiss routes; `/catalog`); payment mode cash / GCash; Helpbot on OpenRouter; Jarell round 3 in `JARELL_HANDOFF.md` (323 tests passing) |
| 2026-11-25 | `e0abb04` | Jarell merged Elijah's `FrontPhase2-polish` (helpbot UI, mobile polish, organizations repository) into `backend` (311 tests passing) |
| 2026-11-09 | — | Full status review written (`STATUS_REVIEW.md`) |
| 2026-11-09 | `4e22a66` | `users.user_id` PK; school email enforced on profile update |
| 2026-11-09 | `00b9c25` | Lookup tables, core-draft users columns, first/last name forms, seeder, tests (85 passing) |
| 2026-11-09 | `d887705` | This tracker added |
| 2026-11-09 | `987390f` | Local setup: `migrate:fresh --seed` on MariaDB 10.4.32 (all OK), dev servers running |
| 2026-11-09 | see `git log` | Phase 2 part 1: status rules, admin gate, admin users page, sample accounts (97 tests passing) |
| 2026-11-10 | `08a36f7` | Backend plan (`docs/BACKEND_PLAN.md`) |
| 2026-11-10 | `08403d5`..`d0514fe` | `feature/users-table-pk` work cherry-picked onto `backend` (merged with `main`'s demo accounts, header menu, register styling) |
| 2026-11-10 | `a89dfd2` | Agreed rule: vendors may use any email and stay `pending`; students/faculty need the school email and become active on verification |
| 2026-11-10 | `e30f5d4` | Admin can Approve pending accounts (vendor approval) |
| 2026-11-10 | `05011c9` | `vendor.approved` middleware: unapproved vendors see a waiting page instead of the Vendor Hub (185 tests passing) |
| 2026-11-10 | (this commit) | Jarell's database handoff (`docs/JARELL_HANDOFF.md`) |
| 2026-11-10 | see `git log` | Local build fixed: `npm install` (missing `@alpinejs/collapse` from main), `composer install`, `storage:link`; Pint clean; LookupSeeder idempotent; smoke test of 55 GET routes x 8 accounts: 0 server errors |
| 2026-11-10 | `ff49d97` | Catalog tables + models + CatalogSeeder (the mockup's sellers and products as real rows) |
| 2026-11-10 | `d28485e` | Product pages, seller profiles and My Listings read from MySQL |
| 2026-11-10 | `411e967` | Buying tables: all 18 core tables, 28 FKs; sample orders, reviews, ledger; derived ratings/sold |
| 2026-11-10 | `b739951` | Cart saved in the database (add / quantity / remove) |
| 2026-11-10 | `429a17a` | Checkout places real orders: one per store, price snapshot, stock decrement, one transaction |
| 2026-11-10 | `4e99b8c` | Order status flow + `/admin/orders` with orders-by-status and sales-per-store reports (219 tests passing) |
| 2026-11-10 | (this commit) | SQL-first database work for Jarell: `database/schema/gcfy.sql` starter (28-relationship cardinality map, self-check), `gcfy:check-schema` safety check; users/stores timestamps now match the draft (`DEFAULT CURRENT_TIMESTAMP`). The draft's DDL ran on MariaDB with 0 errors and matches 17/18 tables |
| 2026-11-11 | (this commit) | Website now built from Jarell's `gcfy.sql` (39 tables); tests on MySQL `gcfy_test`; Part B models |
| 2026-11-11 | `6f7c010` | Jarell's SQL script verified: 0 errors, 39 tables / 61 FKs, 18/18 core tables match |
| 2026-11-11 | `fc588db` | Seller Hub on real data: dashboard (14-day sales chart, top categories/products, activity, recent orders), products (archive), inventory (save stock), reviews (seller reply), payout (ledger) — `SellerHub`, `SellerHubTest` (279 tests passing) |
| 2026-11-10 | `26e05e3` | Email verification flow: verify page after register/login, success page, GCfy email text, Gmail SMTP steps in `.env.example` (241 tests passing) |
| 2026-11-10 | `a400392` | Part B database design for Jarell: 21 frontend tables / 33 FKs (39 / 61 total), tested on MariaDB; handoff steps 9–13 |
| 2026-11-10 | `fc14df7`, `11e0639` | Admin dashboard `/admin`: summary cards + R1–R7 hand-written SQL reports with "Show SQL"; shared admin tabs; frontend ↔ backend map added to this tracker (231 tests passing) |
| 2026-11-28 | (this commit) | Messaging + profiles to the C2C standard: unified inbox `/messages` (All / Buying / Selling, `ChatService::allInbox`, rows carry `side` + `profileUrl`), person page `/people/{user}` (joined date, completed orders, reviews, own store; no phone/e-mail; Message button only for a store with a shared order or chat), fixed "View Buyer Profile" opening a store when user_id = store_id (`/u/{id}` is stores only, old user links redirect). Header, profile and Hub links to the inbox. `UnifiedInboxAndPeopleTest` (453 tests passing) |
| 2026-11-28 | (this commit) | Messaging finished: real emoji picker (5 groups + recent, inserts at the caret), no dead attach buttons, auto-growing box with 1000-character counter, Enter/Shift+Enter with input-method keyboard guard, line breaks kept, emoji-only messages shown big, day dividers (Today/Yesterday/date), times in Philippine time (`gcfy.display_timezone`), no jump-to-bottom while reading back, server text cleaning (`ChatService::clean`), dock title menu (View store / Open in Messages). `ChatPolishTest` (460 tests passing) |
| 2026-11-28 | (this commit) | Profile pictures everywhere: `App\Support\Avatar` (person photo; store = vendor logo or owner photo) + `<x-ui.avatar>` / `<x-ui.avatar-js>` with initials fallback. Shown on product cards (grid + listing), product page seller, product/hub reviews, chat list/thread/dock, profile chats, main header (own photo), landing vendor chip. `AvatarDisplayTest` (465 tests passing) |
| 2026-11-28 | (this commit) | Bell with two tabs like Shopee: Notifications | Messages (`ChatService::recent`, 3 light queries: newest 8 chats, Buying/Selling tag, last message, unread count; badge = notifications + unread chats; opens on Messages when only chats are new). Chat alerts left out of the Notifications tab. Removed the duplicate profile Messages tab (old `?tab=messages` links redirect to `/messages`) and the account-menu Messages item. `BellMessagesTabTest`; updated an outdated admin dashboard assertion after the teammate redesign (468 tests passing) |
