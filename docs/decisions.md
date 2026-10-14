# Decisions Log

Short records of choices and why we made them. Add new entries at the bottom.

## 1. One Laravel app, no separate client (setup)

Laravel serves the frontend with Blade, Tailwind and Alpine. There is no `client/` folder and no
SPA. Simple to run, simple to explain.

## 2. Tailwind 3 stays (setup)

The project was scaffolded with Tailwind 3 (`tailwind.config.js` + PostCSS). The brand color
`brand` (#0B5D34, Gordon College green) is in `theme.extend.colors`. Use it like `bg-brand`
or `text-brand`.
`package.json` also lists `@tailwindcss/vite` (a Tailwind 4 plugin) that is **not used**.
Do not mix Tailwind 3 and 4 styles. It can be removed later with `npm uninstall @tailwindcss/vite`.

## 3. PHP requirement raised to 8.4 (setup)

`composer.json` said `^8.3`, but the locked Symfony 8 packages need PHP 8.4.1 or newer.
We changed the requirement to `^8.4` so the file tells the truth, and CI uses PHP 8.4.

## 4. Only the school email can register (setup)

`RegisterRequest` lowercases the email and requires it to end with `@gordoncollege.edu.ph`.
`User` implements `MustVerifyEmail`, so the `verified` middleware blocks unverified accounts.
The default Breeze registration test was changed to use a school email for the same reason.
`ends_with` only checks the text, so email verification is what proves ownership of the address.

## 5. Role route files (setup)

`routes/buyer.php`, `seller.php` and `admin.php` are loaded from `routes/web.php`. Each is an
empty `auth` + `verified` group. Seller and admin groups use the `seller.` and `admin.` URL
prefix and route-name prefix. Real role checks (policies or middleware) come with the ERD.

## 6. Local dev tools on Windows (setup)

The team machine used XAMPP, whose PHP was 8.2 (too old). PHP 8.4 and Composer were installed
into `C:\php`. XAMPP's MariaDB 10.4 is used as the local database. MariaDB is close to MySQL but not
identical, so test on the real target (TiDB) before release.

## 7. Railway runs migrations in pre-deploy (deployment prep)

Railpack can run migrations by itself at start. We run `php artisan migrate --force` in the
pre-deploy command instead and set `RAILPACK_SKIP_MIGRATIONS=true`, so it only happens once and
a failed migration stops the deploy.

## 8. TiDB and InnoDB (deployment prep)

TiDB is MySQL compatible but is **not** InnoDB. TiDB reports InnoDB metadata for
compatibility, but stores data its own way. Local development uses InnoDB (MariaDB/MySQL).
Behavior can differ (locks, speed, some features). TiDB documents foreign keys as generally
available from v8.5.0, but we confirm on our own cluster with the checklist in
`docs/deployment.md`.

**Fallback if foreign keys fail on TiDB:** add a MySQL service inside the same Railway project
and point the `DB_*` variables to it. No code change is needed, because the host is in env.

**Decision pending:** database host after the foreign key check.

## 9. Product image storage: PENDING (needs a team decision)

Railway's filesystem is ephemeral. Files saved to `storage/` disappear on every deploy.
Product image uploads need one of these:

| Option | Pros | Cons |
|---|---|---|
| Railway volume | Simple. Files stay on disk, so Laravel's `public` disk works with little change. | Tied to one service and region. Costs per GB. Harder to scale. |
| Object storage (S3 compatible, e.g. Cloudflare R2, AWS S3, or a Railway bucket) | Built for files. Survives redeploys and host changes. Works with Laravel's `s3` disk. | Needs another account and keys. Slightly more setup. |

Recommendation: object storage, because it keeps the app host-independent (our plan may change).
**Do not write upload code until the team picks.**

## 10. Mail provider for production: PENDING

Local development logs emails (`MAIL_MAILER=log`). Production must send real verification
emails. The team needs to pick an SMTP provider (for example Brevo, Mailgun, Resend or Gmail
SMTP with an app password for a demo). Note that school mail servers may filter new senders,
so test delivery to a real `@gordoncollege.edu.ph` inbox.
