# Database work for Jarell: the hand-written SQL script

From John Paul. For our Fundamentals of Database Systems subject, the database is written **by hand in SQL**, in the style taught in class. That script is what we present and what gets graded.

- **Your file:** `database/schema/gcfy.sql` (repo root, not `server/`). It already has the plan, the table order, one worked example, and a TODO for every part you write.
- **Design source:** `gcify_core_draft.sql`, our agreed 18-table design. Column lists come from there.
- **You do not need any Laravel files.** The website has its own copy of the tables; it is not part of the subject or the grading.

---

## What your script must cover (the whole process)

| # | Part | What it shows the instructor | Where in `gcfy.sql` |
| --- | --- | --- | --- |
| 1 | **Design and cardinality** | All 18 entities, all 28 relationships (1:1, 1:M, M:N through junction tables, self-reference), Crow's Foot reading, 1NF–3NF notes | top section "DESIGN FIRST" (already listed; you must be able to explain every line) |
| 2 | **DDL** | `CREATE TABLE` for all 18 tables: PKs named per table, FKs with the same name as the PK they point to, `NOT NULL`, `DEFAULT`, inline `UNIQUE`, `ON UPDATE CASCADE ON DELETE RESTRICT` | sections 0 and 1 |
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
| **8. UPDATE / DELETE + self-check** | Sections 4 and 5 | Every "must fail" statement fails with the right error number | "Script finished" |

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

## After you finish

1. Your script is the one we present for the subject (DDL, DML, queries, cardinality).
2. **Optional, last step only:** John runs `php artisan gcfy:check-schema` once against your tables. It just confirms your hand-written tables are the same as the website's, so both agree. It is a safety check, not part of your work.
3. To get the website's own data back on your laptop afterwards: in `server/`, run `php artisan migrate:fresh --seed`.

Known small difference you should keep on purpose: `users.user_type` needs `DEFAULT 'student'` (the website relies on it). Everything else follows the draft.
