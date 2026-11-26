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

## 11. Mobile-first pass landed (frontend)

Front-end now works at 320/360/375/390/430/768 mobile widths. Desktop was kept otherwise untouched.

- Foundations and safe-area insets added in `resources/css/app.css` (`@layer base`, `.snap-carousel`, `.edge-fade`,
  `.scrollbar-hide`, `env(safe-area-inset-*)`). `html` has no user-selectable text-size adjustment (`-webkit-text-size-adjust: 100%`).

## 12. Phase 1 consolidations (now)

- `.btn-lift` and `.card-lift` replace duplicated Alpine class bundles on lift/press targets.
- Raw mask-image gradients in `feature-strip` and `flash-deals` were replaced with `.edge-fade`.
- Footer “Help” column renamed from a duplicated “Support” heading (Help Center / Customer Support / Contact Us).
  The other desktop “Support” column was untouched per team decision.
- Shared link data for footer/about-sidebar moved to `config/nav_links.php`, grouped by key. Each surface selects its own groups.

## 13. Role resolution centralized (Phase 2)

- The `?as=` developer-override resolution is implemented once (`app/Support/RoleResolver.php`) and injected via a view composer (`app/View/Composers/RoleComposer.php`) into `components.layout.header` and `components.layout.role-switcher`.
- Behavior is identical on both surfaces (verified by rendering each with a developer account and `?as=` for each supported role; non-developers ignore the override).
- `components.layout.role-switcher` previously used a slightly different mapping for `?as=seller`; it now uses the same mapping as the header.

## 14. Documentation refresh for handoff (Phase 4)

- `docs/data-contract.md` now contains a **TODO(backend) registry** mapping every integration point to its file and line.
- `docs/frontend-guide.md` has been updated with the mobile-first component map and role summary.

## 15. Explicitly deferred / intentionally left as-is

- Vendor showcase vs seller products: not merged. They share idea but differ in markup, actions and icons.
- No consolidation of toast systems: `components/seller/toast.blade.php` (event broadcast) vs `components/layout/notifications.blade.php` (inbox snapshot) are different features.
- The `/products` 2-column mobile grid, `login.blade.php` 320px overflow blur, `text-[10px]` / `text-xs` sweep, `min-h-screen` usage and `overflow-x: clip` on body are all out of scope for this cleanup; they are documented here as known gaps and should be addressed deliberately later.
- Reveal.js distance/duration option left unchanged because the Tailwind breakpoint override already shortens the mobile distance enough and matches Motion design tokens.
- `@can('manage-organizations')` in `organization/show.blade.php` is the correct gate for organization admin actions; don’t touch it.
- `overflow-x: clip` on body is a safety net only, not a fix for real overflow causes; real overflow causes should be fixed in their own phase.

## 16. Known gaps (added in select-migration phase)

- esources/views/vendor/store-settings.blade.php uses the same id="business-campus" in two separate contexts (lines 244 and 253). It is invalid HTML (duplicate ids) and should be reconciled when the form is restructured.
- esources/views/seller/promotions.blade.php has the option value "All Categories" and the option label "All School Supplies" — ambiguous copy; content was intentionally left unchanged.
- components/ui/select.blade.php does not accept size yet (already declared but unused); compact size support is pending a real consumer.
- components/ui/select.blade.php contains a MutationObserver that watches the native select; if options are rendered dynamically via <template x-for>, the panel refreshes from the DOM, which is simple but O(n) per option change. Fine for small lists; if a backend feeds hundreds of options, swap to a Virtual list or server-side search.
- The .ui-select-panel uses position: fixed to escape modals; this means a scrollable modal with the panel open will leave the panel floating. A scroll listener could close the panel on modal scroll, or panel could flip up. Left as-is because the modal UX already allows Esc to close.

## 17. Account links are built separately on three surfaces (frontend, known gap)

- The account links are assembled in three independent places: the desktop dropdown (`$accountMenu`) and the mobile drawer in `components/layout/header.blade.php`, plus the mobile bottom bar in `components/layout/bottom-bar.blade.php`. There is no shared role-aware partial; a future backend-driven nav should replace all three together, not add a fourth variant.
- `RoleComposer` is registered only for `components.layout.header` and `components.layout.role-switcher`; it does not reach the bottom bar. The bottom bar therefore calls the existing `RoleResolver::effectiveRole()` directly for its vendor-only Account target. No new role-resolution logic was introduced.
- Vendor-only tweaks are deliberate: Profile was removed from the vendor desktop dropdown and mobile drawer (it redirected back to `/vendor/1`), and the bottom-bar Account tab now goes straight to the storefront. Guest, buyer, seller and admin menus are unchanged.

## 18. Vendor bell uses the shared notifications component (frontend, known gap)

- The Vendor Hub top bar now uses `components/layout/notifications` with `tone="light"`, matching the seller hub and marketplace bells: same mock inbox, same badge, same open/close behavior. The old hardcoded anchor to `/profile?tab=notifications` (and its manual badge) is gone. The shared component was not changed.
- `components/dashboard/shell.blade.php` keeps the `unreadCount` prop and its TODO(backend), but the prop is now unused: the shared component derives its own count from `MockNotifications` (3 unread of 7). The old vendor dashboard hardcoded `unreadCount=0`, so no badge appeared even though mock unread items existed.
- Known gap: the vendor drawer bell in `components/layout/header.blade.php` still links to `/profile?tab=notifications`. For vendors, `ProfileController@edit` redirects that URL to `/vendor/1`, so vendors have no "view all notifications" page. Buyers and sellers do have a real Notification tab there, though its cards are still placeholder data. A vendor notifications destination is needed when the backend lands; no "View all notifications" link was added.

## 19. GC Campus Helpbot (now answered by the server, see below)

- New widget on Customer Support and Help Center only (not Contact Us): a floating launcher plus a "Chat with Helpbot" button in the "Still need direct assistance?" card. It opens on a distinct `open-helpbot` event; the messenger dock and its `open-chat` event were not touched.
- The launcher and panel are teleported to `<body>` because the about-page card uses `backdrop-filter` (`backdrop-blur-sm`), which makes `position: fixed` descendants relative to the card instead of the viewport. The Alpine scope stays in place for the page-scoped styles and window listeners.
- Back-to-top stacking is page-scoped: `layouts/base.blade.php` now reads `var(--back-to-top-bottom, <previous value>)`. Only helpbot pages push the variable; all other pages keep the previous 72px mobile offset. On helpbot pages the launcher sits at the bottom-right and back-to-top is lifted above it (12px gap on mobile, 24px on desktop).
- Known gap, not fixed: the messenger dock's minimized bubbles (`bottom-24 right-3 z-[75]`) can overlap the helpbot launcher (`z-[55]`) on mobile, the same way they already overlap back-to-top. Fixing that belongs to the messenger dock, which this task intentionally leaves alone.
- Known gap, not fixed: "Live Help Desk is Active" on Customer Support is a static claim that implies live staff. It predates the helpbot and was left unchanged.
- Update 2026-11-25: the helpbot is no longer a mock. `POST /support/helpbot` answers from the FAQ and safety rules first, then Google Gemini (free tier), then a keyword fallback (`HelpbotController`, `AiChatClient`; check with `php artisan gcfy:helpbot-test`). Originally: the bot was a local mock (`MockSupportBot` + `helpbot.js`) with no third-party API call. The proposed request/response contract and privacy/rate-limit notes are in `docs/data-contract.md` under "Support chatbot".
- The panel is non-modal on desktop (`aria-modal="false"`), so there is no focus trap and the page stays scrollable behind it. Mobile uses a full-height `100dvh` sheet with `.safe-bottom`; Esc, the X button, and the CS button all work, and focus returns to the launcher on close.
