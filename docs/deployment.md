# Deployment Guide (Railway: app + MySQL)

**Live site:** https://www.gcmarketplace.tech (bare `gcmarketplace.tech` forwards to it)
**Backup link:** https://gcfy-app-production.up.railway.app
**Deployed:** 2026-11-27, from branch `deploy/railway` (latest `main` + the deploy commit).

Why Railway: the final-project guidelines ask for a PHP host with MySQL (or a compatible DBMS),
online during the presentation, with the database and all major features working. Vercel is
not allowed. Railway runs our PHP 8.4 Laravel app and a real MySQL 9 database in one project,
and the trial ($5 credit, 30 days, no card) covers the presentation. Free PHP hosts such as
InfinityFree have no shell, so `gcfy.sql`, migrations and `storage:link` cannot run there.

## 1. What is in the Railway project `gcfy-marketplace`

| Service | What it is |
|---|---|
| `gcfy-app` | Our Laravel app, built from the root `Dockerfile` (FrankenPHP + PHP 8.4). Public domain above. |
| `MySQL` | Railway's MySQL database. Private network only (no public port). |
| `gcfy-app-volume` | Persistent disk mounted at `/app/server/storage/app/public` (uploaded photos survive redeploys). |

## 2. How a deploy works

1. `Dockerfile` (repo root) builds in three stages: Composer packages, Vite/Tailwind assets, then the PHP runtime.
   It is built from the repo root because the migration reads `database/schema/gcfy.sql`.
2. On every start, `server/docker/start.sh` runs:
   - `config:cache` and `view:cache` (no `route:cache`: some routes are closures)
   - `migrate --force`: the **first** boot creates all 40 tables from `gcfy.sql`; later boots say "Nothing to migrate"
   - `gcfy:seed-if-empty`: loads the demo data **only** when the `users` table is empty, so redeploys never duplicate or wipe data
   - `storage:link`, then starts FrankenPHP on Railway's `$PORT`

## 3. Variables on `gcfy-app` (names only, never commit values)

| Group | Variables |
|---|---|
| App | `APP_NAME`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` (generated, sealed in Railway), `APP_URL`, `ASSET_URL` |
| Database | `DB_CONNECTION=mysql`, `DB_HOST/PORT/DATABASE/USERNAME/PASSWORD` as references to `${{MySQL.MYSQL...}}` |
| Runtime | `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`, `FILESYSTEM_DISK=local`, `LOG_CHANNEL=stderr`, `DEBUGBAR_ENABLED=false` |
| Mail | `MAIL_MAILER` (`log` until Brevo is set, then `brevo`), `BREVO_API_KEY`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` |
| AI helpbot | `AI_PROVIDERS`, `AI_TIMEOUT`, `GEMINI_API_KEY`, `GEMINI_URL`, `GEMINI_MODELS`, `GEMINI_REASONING_EFFORT` |
| Google Sign-In | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI=https://www.gcmarketplace.tech/auth/google/callback` |

Railway blocks outgoing SMTP on Trial/Hobby plans, so e-mail goes through Brevo's HTTPS API
(`MAIL_MAILER=brevo`, transport registered in `AppServiceProvider`). Gmail SMTP will not work there.

## 4. Redeploying

From the repo root, with the Railway CLI logged in and the folder linked (`railway link`):

```sh
railway up --service gcfy-app --detach     # upload the working tree and build
railway logs --deployment --service gcfy-app   # startup log (migrations, seeding)
railway logs --http --service gcfy-app         # request log
```

Changing a variable (`railway variable set KEY=value --service gcfy-app`) also redeploys.

## 5. Checks done on the live site (2026-11-27)

- First boot: 40 tables created from `gcfy.sql`, all seeders ran; redeploy kept the data.
- Pages, CSS/JS bundles and images load over HTTPS; session cookies are `secure` + `httponly`.
- Headless Chrome: Buy Now → checkout (quantity 2) → order placed with a tracking number and meet-up slot; no JS errors.
- Link crawl as guest, buyer, seller, vendor and admin.

## 6. Before the presentation

- Demo accounts use the password `password` and the site is public. Change them after the presentation, or right away if you prefer.
- Test orders by `buyer@test.com` from the checks above can be cancelled in My Purchases.
- If the Railway trial runs out, the Hobby plan ($5/month) keeps the site online.
