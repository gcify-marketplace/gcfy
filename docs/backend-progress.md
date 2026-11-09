# Backend progress and to-do list

The shared tracker for the GCIFY backend (John Paul with Jarell).
Update it after every step: tick the box, add the commit, move the "Next up" pointer.

**Legend:** `[x]` done · `[ ]` to do · `[~]` started · `[?]` waiting on a decision

**Branch in progress:** `feature/users-table-pk` (not pushed yet)
**Next up:** decide what `status = 'pending'` means, then Phase 2 (admin slice)
**Last updated:** 2026-11-09

---

## Where the project stands (short version)

- The frontend (Elijah, Raccooncon) is far ahead: most pages are built, but they show **mock data** from `server/app/Support/Mock/`.
- The backend is now **started**: `users` + 3 lookup tables follow the core draft. Everything else still needs to be built.
- Full review from 2026-11-09: `gcify-claude-code-export/docs/STATUS_REVIEW.md` (the export folder is now in John's Downloads).

| Module | Status |
| --- | --- |
| Accounts and auth | Partial: school email on register + profile, core-draft users columns. Missing: status check on login |
| Platform Administration (John) | Not started: next phase |
| Stores and vendors | Not started |
| Catalog | Not started (UI on mock data) |
| Cart and checkout | Not started (UI on mock data) |
| Order status flow | Not started |
| Reviews | Not started |
| store_transactions ledger | Not started |

---

## Running it locally (from `server/`)

1. Start XAMPP → MySQL.
2. Terminal 1: `npm run dev` (CSS/JS, auto-refreshes the browser)
3. Terminal 2: `php artisan serve`, then open `http://127.0.0.1:8000`
4. Test login: `test.user@gordoncollege.edu.ph` / `password` (local seed account only)
5. After pulling schema changes: `php artisan migrate:fresh --seed` (rebuilds tables; deletes local data)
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
- [?] What `users.status = 'pending'` means: waiting for email verification, or waiting for admin approval?
- [?] Payment options: the UI shows Cash / GCash / Card; the draft has `f2f | online`
- [?] Real money or only a recorded payment status
- [?] Platform fee % (placeholder 0.00, after a store's first 10 completed orders) and where the setting is stored
- [?] Delivery/courier + shipping fee + "GC discount" (in the UI, not in the draft)
- [?] Product variations (e.g. "Black", "Medium"; in the UI, not in the draft)
- [?] Cart stored in tables (`carts`, `cart_items`, as in the draft) or in the session
- [?] Who writes migrations: John + Jarell, or a "database team" (README says the latter)
- [?] Image storage (team `docs/decisions.md` #9) and production DB host (#8)

## Phase 1: Foundation and users

- [x] `users` PK is `user_id` (`1a95cf5`)
- [x] School-email rule on profile update, not just register (`1a95cf5`)
- [x] Lookup tables `campuses`, `colleges`, `departments` + models + relationships (`8aaffe8`)
- [x] Core-draft `users` columns: `first_name`, `last_name`, `user_type`, `status`, `is_admin`, `campus_id`, `department_id`, ... (`8aaffe8`)
- [x] Register and profile forms use first/last name; register asks for `user_type` (`8aaffe8`)
- [x] `LookupSeeder` with the draft's sample rows (`8aaffe8`)
- [x] Tests: `UserSchemaTest` (relationships, FK check, accessors, admin can't be set from a form)
- [x] Run `php artisan migrate:fresh --seed` on local XAMPP MySQL (MariaDB 10.4.32): all 7 migrations OK, first real MySQL run of our schema — 2026-11-09
- [x] Local dev setup running: Laravel on `http://127.0.0.1:8000`, Vite on `5173`; all main pages return 200 — 2026-11-09
- [?] Make `status` mean something (depends on the Phase 0 decision), then block `suspended` users at login

## Phase 2: Platform Administration, part 1 (John's module)

- [ ] `admin` middleware: only `is_admin = 1` can open `/admin/*`
- [ ] Seed one admin account for testing
- [ ] Admin users page: list and search users (`routes/admin.php`, `Admin/UserController`, `resources/views/admin/`)
- [ ] Suspend / activate a user (`users.status`)
- [ ] Wire the navbar "Admin Dashboard" link (`header.blade.php`, currently `href="#"`); tell Elijah
- [ ] Tests for all of the above

## Phase 3: Stores and catalog (possibly Jarell)

- [ ] Tables: `vendor_types`, `campus_safe_zones`, `categories`, `stores`, `vendor_profiles`, `products`, `product_images`
- [ ] Models + relationships (`User hasOne Store`, `Store hasMany Product`, `Category` self-reference, ...)
- [ ] Seller check: a seller is a user who owns a `stores` row (replaces the session-only seller mode in `routes/seller.php`)
- [ ] Create / edit / archive a listing (wire `listing-form-modal`)
- [ ] Replace `MockProducts`, `MockSellers`, `MockCatalog`, `MockSellerListings`
- [ ] Admin: vendor/store verification, product and category moderation, safe-zone management

## Phase 4: Cart, checkout and orders

- [ ] Tables: `carts`, `cart_items`, `orders`, `order_items`, `meetup_details`
- [ ] Add to cart / update quantity / remove (replace `MockCart`)
- [ ] Checkout: **one order per store**, `unit_price` snapshot, stock decrement, `meetup_details`, clear the cart, all in one DB transaction
- [ ] Recompute totals on the server (never trust the browser's Alpine totals)
- [ ] Order status flow: `to_pay → pending_meetup → completed` or `cancelled`
- [ ] Buyer "My purchases" and seller "Orders" pages (replace `MockOrder`)
- [ ] Admin: order and meet-up oversight

## Phase 5: After the order

- [ ] `reviews`: rating 1–5, one review per order, seller reply
- [ ] `store_transactions` ledger: sale (+), fee (−), payout (−); balance = SUM
- [ ] Admin: review moderation, fee and trial settings
- [ ] Admin dashboard from reports R1–R7

## Phase 6: Wrap-up

- [ ] Delete `app/Support/Mock/` and the DEV-only `?as=` overrides
- [ ] Put the final SQL and ERD in `database/schema/` and `database/erd/` (both empty now)
- [ ] Update ERD / flowchart to match the migrations
- [ ] Open the PR; teammates run `php artisan migrate:fresh --seed` after merging

---

## Team coordination

- [ ] Tell Elijah: the register page now has First Name, Last Name and an account type dropdown (may need restyling)
- [ ] Ask Elijah/Raccooncon about the 23 unmerged commits on `feature/seller-dashboard-optimization` (checkout `store()` stub, `VendorController`) before we touch those controllers
- [ ] Confirm with Jarell how we split Phases 3–5
- [ ] Export the current Lucidchart as JSON for comparison

---

## Progress log

| Date | Commit | What changed |
| --- | --- | --- |
| 2026-11-09 | — | Full status review written (`STATUS_REVIEW.md`) |
| 2026-11-09 | `1a95cf5` | `users.user_id` PK; school email enforced on profile update |
| 2026-11-09 | `8aaffe8` | Lookup tables, core-draft users columns, first/last name forms, seeder, tests (85 passing) |
| 2026-11-09 | `6b18b5a` | This tracker added |
| 2026-11-09 | — | Local setup: `migrate:fresh --seed` on MariaDB 10.4.32 (all OK), dev servers running |
