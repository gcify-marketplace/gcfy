# Deployment Guide (Railway + TiDB Cloud)

> Hosting is subject to change. Every host detail lives in environment variables, so
> moving to another host means changing variables, not code.
> This guide is a **preparation checklist**. Nothing has been deployed yet.

Sources checked when this was written: Railway Laravel guide (docs.railway.com/guides/laravel),
Railpack PHP docs (railpack.com/languages/php), TiDB foreign key docs (docs.pingcap.com/tidb/stable/foreign-key).
Re-check them before deploying, because both platforms change often.

## 1. Railway service setup

| Setting | Value |
|---|---|
| Root Directory (Service > Settings) | `server` |
| Builder | Railpack (Railway detects Laravel from the `artisan` file) |
| Build command | `npm ci && npm run build` |
| Pre-deploy command | `php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache` |

Notes:

- Railpack already installs Composer packages and runs the Laravel cache commands on its own.
  It also runs migrations on start unless `RAILPACK_SKIP_MIGRATIONS=true`.
  We run migrations in the pre-deploy command instead, so **set `RAILPACK_SKIP_MIGRATIONS=true`**
  to avoid running them twice.
- Only one service gets a public domain (Service > Settings > Networking > Generate Domain).
- The app trusts the Railway proxy (`bootstrap/app.php`) and forces https links when
  `APP_ENV=production` (`AppServiceProvider`).

## 2. Production variables (placeholders only)

Never commit real values. Set them in Railway > Variables.

```
APP_NAME=GCfy
APP_ENV=production
APP_DEBUG=false
APP_KEY=<run: php artisan key:generate --show>
APP_URL=https://<your-railway-domain>

LOG_CHANNEL=stderr
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local          # change after the image storage decision, see decisions.md

DB_CONNECTION=mysql
DB_HOST=<tidb-host>
DB_PORT=4000
DB_DATABASE=<database-name>
DB_USERNAME=<tidb-user>
DB_PASSWORD=<tidb-password>
MYSQL_ATTR_SSL_CA=<path-to-ca-file-on-the-server>

MAIL_MAILER=<provider decision pending>
MAIL_HOST=<smtp-host>
MAIL_PORT=<smtp-port>
MAIL_USERNAME=<smtp-user>
MAIL_PASSWORD=<smtp-password>
MAIL_FROM_ADDRESS=<no-reply address>
MAIL_FROM_NAME=GCfy

RAILPACK_SKIP_MIGRATIONS=true
```

Mail matters for this project: students must verify their school email, so
`MAIL_MAILER=log` (the local setting) will **not** work in production.

## 3. TiDB Cloud connection

- TiDB listens on port **4000** (not 3306).
- Public connections are TLS and are limited to the cluster's IP access list. Add Railway's
  outbound address, or allow access as the TiDB console describes for your cluster tier.
- In the TiDB Cloud console: **Connect** > connection type **Public** > download the **CA cert**.
- `config/database.php` already reads the CA path from `MYSQL_ATTR_SSL_CA` (no hardcoded paths).
  Leave it empty locally.
- The CA file must exist on the Railway container. Options (team decision, see decisions.md):
  keep it in a Railway variable and write it to disk at start, or use a system CA bundle path
  if TiDB's certificate chains to it. **Do not commit the certificate** (`*.pem` is ignored).

## 4. Foreign key check on TiDB

TiDB documents foreign keys as generally available from v8.5.0 and turned on by default
(`foreign_key_checks = ON`). Foreign keys created before v6.6.0 do nothing. Confirm it on our
actual cluster before we design the schema around it.

**Rules:** only run this against a database the team approves, with credentials supplied by a
team member at that time. Never write the credentials into the repo. Use a throwaway database.

Steps (run in a MySQL client connected to TiDB with TLS):

```sql
SELECT VERSION();
SHOW VARIABLES LIKE 'foreign_key_checks';   -- expect ON

CREATE TABLE fk_scratch_parent (
  id INT PRIMARY KEY
);
CREATE TABLE fk_scratch_child (
  id INT PRIMARY KEY,
  parent_id INT NOT NULL,
  CONSTRAINT fk_scratch_child_parent
    FOREIGN KEY (parent_id) REFERENCES fk_scratch_parent (id)
    ON DELETE RESTRICT
);

-- Test 1: child with a missing parent. EXPECT AN ERROR.
INSERT INTO fk_scratch_child (id, parent_id) VALUES (1, 999);

-- Test 2: delete a parent that has a child. EXPECT AN ERROR.
INSERT INTO fk_scratch_parent (id) VALUES (1);
INSERT INTO fk_scratch_child (id, parent_id) VALUES (2, 1);
DELETE FROM fk_scratch_parent WHERE id = 1;

-- Clean up (child first)
DROP TABLE fk_scratch_child;
DROP TABLE fk_scratch_parent;
```

Result:

- Both tests fail with a foreign key error: TiDB enforces foreign keys. Keep TiDB.
- Either test succeeds: foreign keys are not enforced. Use the fallback in decisions.md.

Record the TiDB version and the result in decisions.md.

## 5. Deploy checklist

1. Foreign key check passed (or fallback chosen).
2. Image storage decision made and coded.
3. Mail provider chosen, and a real verification email received.
4. Variables from section 2 set in Railway.
5. First deploy: watch the pre-deploy logs for migration errors.
6. Open the Railway domain, register with a school email, and complete verification.
