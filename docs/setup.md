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
`php.ini`: `mbstring`, `openssl`, `pdo_mysql`, `curl`, `fileinfo`, `zip`. For tests also enable `pdo_sqlite`.
Remove the `;` at the start of the `extension=` line, then open a new terminal.

## 3. `SQLSTATE[HY000] [2002] Connection refused` or `Unknown database 'gcfy'`

MySQL is not running, or the database does not exist.

1. Start MySQL (XAMPP Control Panel > Start MySQL).
2. Create the database:
   ```
   CREATE DATABASE gcfy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Check `.env`: `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=gcfy`, `DB_USERNAME=root`, empty `DB_PASSWORD`.
4. Run `php artisan config:clear`, then `php artisan migrate`.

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

## Still stuck?

- After changing `.env`, run `php artisan config:clear`.
- Read the last lines of `storage/logs/laravel.log`.
- Ask in the team chat with the full error text, not a screenshot of part of it.
