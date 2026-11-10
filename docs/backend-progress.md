# Backend progress and to-do list

The shared tracker for the GCIFY backend (John Paul with Jarell).
Update it after every step: tick the box, add the commit, move the "Next up" pointer.

**Legend:** `[x]` done · `[ ]` to do · `[~]` started · `[?]` waiting on a decision

**Branch in progress:** `backend` (from `main` 99dc36b; replaces `feature/users-table-pk`, whose clean commits were cherry-picked in)
**Next up:** Jarell builds the 14 remaining tables + models + CatalogSeeder (`docs/JARELL_HANDOFF.md`); then John switches `/products` to the database. Plan: `docs/BACKEND_PLAN.md`
**Last updated:** 2026-11-10

---

## Where the project stands (short version)

- The frontend (Elijah, Raccooncon) is far ahead: most pages are built, but they show **mock data** from `server/app/Support/Mock/`.
- The backend is now **started**: `users` + 3 lookup tables follow the core draft. Everything else still needs to be built.
- Full review from 2026-11-09: `gcify-claude-code-export/docs/STATUS_REVIEW.md` (the export folder is now in John's Downloads).

| Module | Status |
| --- | --- |
| Accounts and auth | Mostly done: school email (register + profile), core-draft users columns, status rules. Missing: kick out already-logged-in suspended users |
| Platform Administration (John) | Started: admin gate + user account management (list, search, filter, suspend/activate) |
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
4. Test logins (password `password` for all, local only): `admin@gordoncollege.edu.ph` (admin), `ana.reyes@gordoncollege.edu.ph` (student), `carla.cruz@...` (vendor), `rico.tan@...` (suspended, cannot log in)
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
- [x] `users.status` (agreed 2026-11-10): students/faculty need the school email and become active after verification; outside vendors may use any email and stay pending until an admin approves; admins can suspend/activate
- [?] Payment options: the UI shows Cash / GCash / Card; the draft has `f2f | online`
- [?] Real money or only a recorded payment status
- [?] Platform fee % (placeholder 0.00, after a store's first 10 completed orders) and where the setting is stored
- [?] Delivery/courier + shipping fee + "GC discount" (in the UI, not in the draft)
- [?] Product variations (e.g. "Black", "Medium"; in the UI, not in the draft)
- [?] Cart stored in tables (`carts`, `cart_items`, as in the draft) or in the session
- [?] Who writes migrations: John + Jarell, or a "database team" (README says the latter)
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

## Phase 2: Platform Administration, part 1 (John's module)

- [x] `admin` middleware: only `is_admin = 1` can open `/admin/*` (`EnsureUserIsAdmin`)
- [x] Seed an admin account + the draft's sample users (Ana, Ben, Carla, Dan) + one pending, one suspended
- [x] Admin users page `/admin/users`: list, search by name/email, filter by status, totals per status (GROUP BY)
- [x] Suspend / activate a user (`users.status`); can't change yourself or another admin
- [x] Navbar "Admin Dashboard" link now goes to `/admin/users` (`header.blade.php`)
- [x] Tests: `AdminUsersTest` (12 tests)
- [x] Approve pending vendors on `/admin/users` (`e30f5d4`)
- [x] `vendor.approved` middleware on the Vendor Hub (`05011c9`)
- [ ] Log out a user who is suspended while already logged in (middleware on every request)
- [ ] Admin dashboard home page (summary cards; later the R1–R7 reports)

## Phase 3: Stores and catalog (tables: Jarell, see docs/JARELL_HANDOFF.md; wiring: John)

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

- [ ] Tell Elijah: the navbar "Admin Dashboard" link is now wired, and the register page now has First Name, Last Name and an account type dropdown (may need restyling)
- [ ] Ask Elijah/Raccooncon about the 23 unmerged commits on `feature/seller-dashboard-optimization` (checkout `store()` stub, `VendorController`) before we touch those controllers
- [ ] Confirm with Jarell how we split Phases 3–5
- [ ] Export the current Lucidchart as JSON for comparison

---

## Progress log

| Date | Commit | What changed |
| --- | --- | --- |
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
