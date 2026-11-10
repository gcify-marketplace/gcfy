# Setup Troubleshooting (for beginners)

Run all commands from the `server` folder unless told otherwise. Windows users: use PowerShell
or Git Bash.

## 1. `'php' is not recognized` or `composer: command not found`

PHP and Composer are not on your PATH. Install PHP **8.4 or newer** and Composer, then open a **new**
terminal and check:

```
php -v
composer -V
```

With XAMPP, the bundled PHP may be too old. If `php -v` shows less than 8.4, install a newer PHP
and put its folder first on your PATH.

## 2. `Your PHP version does not satisfy the requirement` / `composer install` fails

Your PHP is older than 8.4. Check `php -v`. Also check that these extensions are enabled in
`php.ini`: `mbstring`, `openssl`, `pdo_mysql`, `curl`, `fileinfo`, `zip`. (The tests also use MySQL: database `gcfy_test`, see section 6.)
Remove the `;` at the start of the `extension=` line, then open a new terminal.

## 3. `SQLSTATE[HY000] [2002] Connection refused` or `Unknown database 'gcfy'`

MySQL is not running, or the database does not exist.

1. Start MySQL (XAMPP Control Panel > Start MySQL).
2. Create the database:
   ```
   CREATE DATABASE gcfy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Check `.env`: `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=gcfy`, `DB_USERNAME=root`, empty `DB_PASSWORD`.
4. Run `php artisan config:clear`, then `php artisan migrate:fresh --seed`.

## 4. `No application encryption key has been specified` or a blank page

You have no `.env` or no key. Run:

```
cp .env.example .env        # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

## 5. `Vite manifest not found` or the page has no styling

The frontend has not been built. Run `npm install`, then either
`npm run dev` (keep it running while you work) or `npm run build` once.
If `npm run dev` is running but styles are missing, make sure `php artisan serve` is open in a
different terminal.

## 6. Tests fail with `Unknown database 'gcfy_test'` or "Tests refused to run"

The tests use their own MySQL database, `gcfy_test` (set in `phpunit.xml`), so they never touch your `gcfy` data.

1. Start MySQL, then create it once:
   ```
   CREATE DATABASE gcfy_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. "Tests refused to run with a cached config": run `php artisan config:clear`, then `php artisan test` again.

## 7. Where do the tables come from?

From Jarell's hand-written SQL script, `database/schema/gcfy.sql` (39 tables). The migration
`2026_11_11_000001_create_gcfy_tables_from_sql` runs its DROP + CREATE TABLE sections. To change a table, edit
that script, then everyone runs `php artisan migrate:fresh --seed` (this rebuilds the tables and deletes local data).

## Still stuck?

- After changing `.env`, run `php artisan config:clear`.
- Read the last lines of `storage/logs/laravel.log`.
- Ask in the team chat with the full error text, not a screenshot of part of it.
