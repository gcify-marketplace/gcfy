# Database work for Jarell: the hand-written SQL script

From John Paul. For our Fundamentals of Database Systems subject, the database is written **by hand in SQL**, in the style taught in class. That script is what we present and what gets graded.

- **Your file:** `database/schema/gcfy.sql` (repo root, not `server/`). It already has the plan, the table order, one worked example, and a TODO for every part you write.
- **The whole database is 39 tables and 61 foreign keys**, in two parts:
  - **Part A, 18 core tables** (1.1–1.18). Column lists come from `gcify_core_draft.sql`, our agreed design.
  - **Part B, 21 frontend tables** (1.19–1.39). Things the current frontend pages show or save that Part A has no place for (chat, notifications, wishlist, promotions, vouchers, payouts, reports, organizations). Their column lists are written in `gcfy.sql` itself, above each TODO. John tested this design on MariaDB: 39 tables, 61 FKs, all constraints behave.
- **You do not need any Laravel files.** The website has its own copy of the tables; it is not part of the subject or the grading.

---

## What your script must cover (the whole process)

| # | Part | What it shows the instructor | Where in `gcfy.sql` |
| --- | --- | --- | --- |
| 1 | **Design and cardinality** | All 39 entities, all 61 relationships (1:1, 1:M, M:N through junction tables, self-reference, self M:N), Crow's Foot reading, 1NF–3NF notes | top section "DESIGN FIRST" Part A and Part B (already listed; you must be able to explain every line) |
| 2 | **DDL** | `CREATE TABLE` for all 39 tables: PKs named per table, FKs with the same name as the PK they point to, `NOT NULL`, `DEFAULT`, inline `UNIQUE`, `ON UPDATE CASCADE ON DELETE RESTRICT` | sections 0 and 1 |
| 3 | **DML** | `INSERT` sample data in parent-first order | section 2 |
| 4 | **Queries** | R1–R7 reports: `INNER JOIN`, `LEFT JOIN`, `WHERE`, `GROUP BY`, `HAVING`, `ORDER BY`, `COUNT`, `SUM`, `AVG`, `ROUND` | section 3 |
| 5 | **Changes** | `UPDATE` and `DELETE` demos (price snapshot, cancel an order, RESTRICT blocking a delete) | section 4 |
| 6 | **Proof the constraints work** | statements that must fail with errors 1452, 1062, 1451, one for each kind of cardinality | section 5 |

Course rules: use only what was taught. No `KEY` / `UNIQUE KEY`, `CHECK`, `ENUM`, views, `ON DELETE CASCADE` / `SET NULL`.

---

## When to work on it (order and check-ins)

Work top to bottom. After each part, message John so he knows where you are.

| Step | What | Done when | Tell John |
| --- | --- | --- | --- |
| **0. Setup** (15 min) | Start XAMPP → MySQL; open phpMyAdmin → database `gcfy` → **SQL** tab | You can run `SELECT 1;` | — |
| **1. Design** | Read the "DESIGN FIRST" block. For each of the 28 lines, say out loud: which is the parent, which is the child, is it 1:1 / 1:M / M:N / self, and why the FK is NULL or NOT NULL | You can explain all 28 without looking | "Design understood" + any questions |
| **2. Lookup tables** | `colleges`, `departments`, `vendor_types`, `categories`, `campus_safe_zones` (campuses is already written) | Paste the whole file, click Go: no red error | "Lookups done" |
| **3. People and stores** | `users`, `stores`, `vendor_profiles` | Same | |
| **4. Catalog** | `products`, `product_images` | Same | "Catalog tables done" |
| **5. Buying** | `carts`, `cart_items`, `orders`, `order_items`, `meetup_details`, `reviews`, `store_transactions` | Same, and the self-check counts in section 5 say **18 tables, 28 FKs** | "All 18 tables done" |
| **6. Sample data** | `INSERT`s for every table (parents first). Use the draft's people: Ana, Ben, Carla, Dan | No error 1452 | |
| **7. Reports** | R1–R7, with the expected result written under each | Each query returns what you expected | "Reports done" |
| **8. UPDATE / DELETE + self-check** | Sections 4 and 5 | Every "must fail" statement fails with the right error number | "Part A finished" |
| **9. Part B design** | Read "PART B" in DESIGN FIRST (#29–#61) and the table below | You can explain all 33 lines, including the self M:N (`user_blocks`) | "Part B design understood" |
| **10. B1 + B2** | `tags`, `product_tags`, `wishlist_items`, `store_contacts`, `store_images`, `payment_methods`, `payout_requests`, `promotions`, `promotion_products`, `vouchers`, `voucher_redemptions` | Whole file runs, no red error | "B1, B2 done" |
| **11. B3–B5** | `conversations`, `messages`, `user_blocks`, `notifications`, `user_preferences`, `store_reports`, `support_tickets`, `organizations`, `organization_events`, `college_services` | Counts say **39 tables, 61 FKs** | "All 39 tables done" |
| **12. Part B data + R8–R12** | 2–3 sample rows per Part B table, then reports R8–R12 | Each query returns what you expected | |
| **13. Part B self-check** | The Part B lines in section 5 | Each fails with the right error | "Script finished" |

Parts A and B can be presented separately. **Part A is the priority**: the website already runs on it. Part B is what lets us replace the mock pages next.

**Golden rules**
- One table at a time: write it, run the **whole file**, fix errors, then the next. The file drops and re-creates everything each run, so running it again is always safe.
- Parents before children, both in `CREATE TABLE` and in `INSERT`.
- If the same error comes back 3 times, stop and send John the whole red message.

---

## Worked example: a table with foreign keys

`campuses` (no FK) is already in the file. Here is the pattern for a child table, using `departments` → `colleges` (1:M):

```sql
CREATE TABLE departments (
  department_id INT AUTO_INCREMENT PRIMARY KEY,      -- PK named after the table
  college_id    INT NOT NULL,                        -- FK: same name as the PK it points to
  name          VARCHAR(150) NOT NULL,
  CONSTRAINT fk_departments_college FOREIGN KEY (college_id)
    REFERENCES colleges (college_id) ON UPDATE CASCADE ON DELETE RESTRICT
);
```

- `college_id` is **NOT NULL**, so every department belongs to exactly one college (Crow's Foot `||` on the college side).
- A college can have many departments (`o<` on the department side). That's the 1:M.

The other patterns you'll need:

| Relationship | How to write it | Example in our design |
| --- | --- | --- |
| 1:M, optional parent | FK column `NULL` | `users.campus_id INT NULL` |
| 1:1 through UNIQUE | FK column `NOT NULL UNIQUE` | `stores.owner_user_id INT NOT NULL UNIQUE` |
| 1:1 where the PK is also the FK | `store_id INT PRIMARY KEY` + `CONSTRAINT fk_vp_store FOREIGN KEY (store_id) ...` | `vendor_profiles`, `meetup_details` |
| M:N | a junction table with its own PK and two FKs | `order_items (order_id, product_id, quantity, unit_price)` |
| Self-reference | FK to the same table, `NULL` for top-level rows | `categories.parent_id` → `categories.category_id` |
| Role names for FKs to `users` | descriptive FK name, still pointing to `users.user_id` | `stores.owner_user_id`, `orders.buyer_id`, `reviews.reviewer_id` |

Column types: `INT`, `VARCHAR(n)`, `DECIMAL(10,2)` for money, `TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP`. Status columns: `VARCHAR(20)` with the allowed values in a comment (e.g. `-- to_pay | pending_meetup | completed | cancelled`).

---

## Part B: which frontend page needs each table

John reviewed every page in `server/resources/views` and the mock data in `server/app/Support/Mock`. These are the parts that show or save data with no place in the 18 core tables.

| Group | Table | Page(s) that need it | What it stores |
| --- | --- | --- | --- |
| B1 Catalog | `tags`, `product_tags` | Listing form ("main tag", "additional tags"), product page tag | Tags; M:N with products |
| | `wishlist_items` | Vendor products page heart ("Save to wishlist", today in the browser only) | Saved products; M:N users ↔ products |
| B2 Store + money | `store_contacts` | Vendor page contacts, vendor Store Settings (Facebook, Instagram, 2nd contact) | One row per contact |
| | `store_images` | Store Settings logo + banner upload, vendor page showcase photos | Logo / banner / showcase paths |
| | `payment_methods` | Seller Settings and Store Settings (GCash / Maya / bank account) | Where payouts go |
| | `payout_requests` | Seller "Payout", vendor "Payouts" | Requests and their status; admin who paid it |
| | `promotions`, `promotion_products` | Seller "Promotions" (% off chosen products, for a duration) | Discounts; M:N with products |
| | `vouchers`, `voucher_redemptions` | Vendor "Promotions" (code, min purchase, usage limit), cart promo code box (`GCFY10`) | Codes; which order used which code |
| B3 Communication | `conversations`, `messages` | Seller and vendor "Messages", product page "Message seller" | Chat threads and messages |
| | `user_blocks` | Chat "Block" | Who blocked whom |
| | `notifications` | Header bell (today `MockNotifications`) | Per-user notifications, read / unread |
| | `user_preferences` | Vendor User Settings switches, profile banner color | Notification settings; 1:1 with users |
| B4 Moderation | `store_reports` | Vendor page "Report" | Reports for the admin to resolve |
| | `support_tickets` | Support > Contact form | Messages to the GCfy team (guests too) |
| B5 Organizations | `organizations`, `organization_events`, `college_services` | `/organizations` pages (today a JSON file) | Org profile, events, services per college |

**Already covered by Part A, no new table:**
- avatar → `users.profile_photo_path`
- "Rate this vendor" → `reviews` (one per completed order)
- seller reply to a review → `reviews.seller_reply`
- flash-deal "original price" → `products.price`, with the discount from `promotions`

**Not designed yet, waiting on a team decision** (shown in the UI, but don't add tables for them):
- product variations ("Black", "Medium")
- delivery / courier and the shipping fee
- card payments, and which payment methods each listing accepts
- the platform fee % setting
- a custom meet-up address on a listing

Help-center articles and the blog stay static pages.

---

## When you're stuck

| You see | It usually means | Fix |
| --- | --- | --- |
| `#1005 ... errno: 150 "Foreign key constraint is incorrectly formed"` | The parent table doesn't exist yet, or the FK and PK types differ (e.g. INT vs VARCHAR) | Create the parent first; make both columns `INT` |
| `#1452 Cannot add or update a child row` | An `INSERT` uses a parent id that doesn't exist yet | Insert the parent row first, or fix the id |
| `#1062 Duplicate entry` | A `UNIQUE` or PK value was used twice | Change the value (or it's your self-check working!) |
| `#1451 Cannot delete or update a parent row` | Deleting a parent that still has children (RESTRICT) | Expected in the self-check; otherwise delete the children first |
| `#1050 Table already exists` | The DROP section didn't run | Run the whole file, not just one part |
| `#1064 You have an error in your SQL syntax` | A missing comma, bracket, or quote near the shown text | Look just before the text MySQL quotes |

---

## Your script is now the website's database (since 2026-11-11)

John checked your script: 0 errors, 39 tables, 61 FKs, and 18/18 core tables match. The website now builds its tables **from your file**: `php artisan migrate:fresh --seed` runs your sections 0 (DROP) and 1 (CREATE TABLE) exactly as you wrote them. Your sample data, reports and self-checks (sections 2-5) stay yours; the website adds its own demo data.

**Keep these two lines exactly as they are**, they tell the website where your table definitions start and end:
- `USE gcfy;`
- the heading `-- 2. SAMPLE DATA ...`

**When you change a table:** edit `gcfy.sql`, push it, and tell John and the team. Everyone then runs `php artisan migrate:fresh --seed`. Run `php artisan test` first if you can: the tests use your tables too.

Tip: save the file as "UTF-8" without BOM (VS Code: bottom bar → encoding → *Save with Encoding* → UTF-8). The website handles the BOM, but the mysql command line does not.

## After you finish (first version, done)

1. Your script is the one we present for the subject (DDL, DML, queries, cardinality).
2. **Optional, last step only:** John runs `php artisan gcfy:check-schema` once against your tables. It just confirms your hand-written tables are the same as the website's, so both agree. It is a safety check, not part of your work. It only checks Part A: the website doesn't have Part B yet. Your script becomes the source for Part B when John wires those pages.
3. To get the website's own data back on your laptop afterwards: in `server/`, run `php artisan migrate:fresh --seed`.

Known small difference you should keep on purpose: `users.user_type` needs `DEFAULT 'student'` (the website relies on it). Everything else follows the draft.

## Round 3 (2026-11-25): mock data is now in the database

The website no longer has any hard-coded data (`server/app/Support/Mock/` is deleted). Every page
reads your tables. **No new tables were needed.** Please mirror the rows below in `gcfy.sql`
section 2 (sample data) so your script and the website show the same demo, and make the
small changes in section 1. Priority order:

### 1. Section 1 (table changes), small

| Table | Change | Why |
|---|---|---|
| `orders` | `payment_mode` `DEFAULT 'f2f'` → `DEFAULT 'cash'`; values are now `cash` or `gcash` | Team decision: payment is cash at the meet-up or GCash. Update the 6 sample orders (`'f2f'` → `'cash'`) and any report that groups by `payment_mode` |
| `vendor_types` | (no change) but add 5 rows in section 2 | The vendor directory filters by vendor type |

### 2. Section 2 (sample data), rows to add

The exact values are in `server/database/seeders/data/vendor_directory.php` (vendors and products)
and the seeders named below. Keep the ids so the links keep working.

| Table | Rows | Source file |
|---|---|---|
| `vendor_types` | `2nd Hand Items`, `Digital Products and Services`, `Electronics and Computer Parts`, `School-Partnered Vendors`, `School Books` | `VendorDirectorySeeder` |
| `users` | 8 vendor owners (`user_type = 'vendor'`, `status = 'active'`), e.g. Mia Santos, Dianne Cruz, Marco Reyes. The first directory vendor belongs to the `vendor@test.com` demo account | `vendor_directory.php` → `contacts[0]` |
| `stores` | ids **7–15**: GC MarketPlace, Gordon College Bookstore, Digital Design Hub, Campus Tech Gear, GC Print & Copy, Student Thrift Shop, EduStore Supplies, Creative Prints, Gadget Rescue | `vendor_directory.php` → `vendors` |
| `vendor_profiles` | one per store above (`company_name` = store name, `business_address`, `vendor_type_id`) | same |
| `store_images` | per store: 1 `logo`, 1 `banner`, 2–3 `showcase` (paths under `public/images/...`) | same |
| `store_contacts` | per store: `phone` rows (label = the person's name) + 1 `email` row | same |
| `products` | ids **101, 102, 201, 202, … 602** (12 vendor products), `course_code_tag` = the main tag (e.g. `Printing & Document`) | `vendor_directory.php` → `products` |
| `product_images` | 1 primary image per product above | same |
| `promotions` + `promotion_products` | 4 running promotions = the landing "Flash Deals" (stores 4, 5, 3, 2; 30/25/20/15 %; products 4, 9, 3, 10). Use `ends_at` far in the future in your script | `PromotionSeeder` |
| `notifications` | 5 bell items for `buyer@test.com` | `NotificationSeeder` |
| `payment_methods` | at least one `gcash` row per store, e.g. `(2, 'gcash', 'EduStore Hub', '09171234567', 1)`. Buyers who pick GCash see this number in My Purchases | (new, no seeder yet) |

### 3. Reports you could add (for the subject)

- Flash deals running now: `promotions` ⨝ `promotion_products` ⨝ `products` `WHERE NOW() BETWEEN starts_at AND ends_at`.
- Vendors per vendor type: `vendor_types` ⨝ `vendor_profiles` `GROUP BY`.
- Unread notifications per user: `notifications WHERE is_read = 0 GROUP BY user_id`.

### 4. Still open (team decisions, nothing to do yet)

- Platform fee % → negative `fee` rows in `store_transactions`.
- "Reserved" products: there's no column for it; today a reserved item is shown as in stock (1 left). If the team wants the label, we'd add `products.status = 'reserved'` (no new table).

### 5. Organizations page (added 2026-11-25, needed before it can use your tables)

The organization pages (`/organizations/{slug}`) still read `storage/app/organizations.json`
(`OrganizationRepository`, from Elijah's frontend). Your `organizations`, `organization_events` and
`college_services` tables already have the rows (`OrganizationSeeder`), but the page also lets an admin
upload a cover image and give each event a description and a thumbnail. Please add, then John switches
the repository to your tables:

| Table | Column to add |
|---|---|
| `organizations` | `cover_image VARCHAR(255) NULL` |
| `organization_events` | `description VARCHAR(500) NULL`, `thumbnail_path VARCHAR(255) NULL` |

**Done 2026-11-26 (Part C, see below):** John added these columns as `cover_path` (not `cover_image`) plus the
two event columns, and the organization pages now read your tables.

## Round 4 (2026-11-26): Part C, 1 table + 3 columns added to `gcfy.sql`

For the final modules (Returns & Refunds, organization pages) John added a small **Part C** to your script,
in your style. **40 tables / 63 FKs** now. Please read it so you can explain it; change anything you like.

| What | Where in `gcfy.sql` | Why |
|---|---|---|
| `order_returns` table (1.40) | after `college_services`; DROP list; sample row 2.40 | A buyer asks to return a completed order; the seller (or an admin) approves / rejects, then marks it refunded |
| `organizations.cover_path` | inside 1.37 | Cover photo on the org page |
| `organization_events.description`, `thumbnail_path` | inside 1.38 | Event card text and photo |

`order_returns` design (cardinality lines #62 and #63 in DESIGN FIRST):

- `order_id` is **NOT NULL UNIQUE**: 1:1 with `orders` (one return request per order), like `voucher_redemptions.order_id`.
- `resolved_by` -> `users` (NULL until the seller or an admin decides), like `store_reports.resolved_by`.
- Status: `requested -> approved -> refunded`, or `requested -> rejected` (VARCHAR(20) with the values in a comment).
- `refund_amount` is a **snapshot on purpose** (what was actually refunded), like `order_items.unit_price`.
- The money itself is **not** stored here: a refund adds a negative `refund` row to `store_transactions`
  (and a positive `fee_reversal` row when a platform fee had been charged). Balances stay derived (3NF).

Other values the website now writes (no column changes):

- `orders.status` can be `refunded` (after a return is refunded).
- `orders.platform_fee_amount`: 0.00 for a store's first 10 completed orders, then 5% of the order total
  (team decision 2026-11-26), with a negative `fee` row in `store_transactions`.
- `users.status` can be `closed` (the owner deleted an account that has history; the rows stay because of RESTRICT).
- `meetup_details.scheduled_at` and `notes` are now filled (buyer picks a date/time at checkout; either side can reschedule).

Report ideas for your R-section: returns per status (`GROUP BY status`), refunded amount per store
(`store_transactions WHERE type = 'refund'`), platform fee earned (`SUM(orders.platform_fee_amount)`).
