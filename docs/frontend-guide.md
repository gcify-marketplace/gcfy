# Frontend Guide for the Team

For students who are new to Laravel. Read this once, then copy the sample files.

## 1. How the pieces fit together

You write the same three things you know from a normal website, just in different places:

| You know | In GCfy | Where it lives |
|---|---|---|
| HTML | **Blade** (`.blade.php`, HTML plus `{{ $variable }}` and `@foreach`) | `server/resources/views/` |
| CSS | **Tailwind** (small classes in your HTML, like `bg-brand text-white p-4`) | classes in views, config in `server/tailwind.config.js` |
| JavaScript | **Alpine.js** (small behaviors in HTML, like `x-data` and `@click`) | in views, shared parts in `server/resources/js/alpine/` |

**Vite** builds the CSS and JS. Keep `npm run dev` running while you work, and the browser
updates when you save.

## 2. First-day setup

Follow the README "Getting Started". Then:

1. Terminal 1 (in `server/`): `npm run dev`
2. Terminal 2 (in `server/`): `php artisan serve`
3. Open `http://127.0.0.1:8000` (home) and `http://127.0.0.1:8000/catalog` (sample page).

If something breaks, see [setup.md](setup.md).

## 3. The sample files (copy these)

| File | What it teaches |
|---|---|
| `resources/views/layouts/main.blade.php` | The site shell (header, brand color, `@vite`). Every page uses it. |
| `resources/views/home.blade.php` | A page using the layout, with an Alpine toggle. |
| `resources/views/catalog/index.blade.php` | **The page template.** Sample data, a grid, and an Alpine filter. |
| `resources/views/components/ui/button.blade.php` | A reusable component with options (`variant`, `href`). |
| `resources/views/components/listing/listing-card.blade.php` | A component that shows one product. |
| `resources/js/alpine/toggle.js` | A reusable Alpine component. |

How to make a new page:

1. Create `resources/views/<area>/<name>.blade.php`. Start it with `<x-main-layout>` and end it with `</x-main-layout>`.
2. Add a line in `routes/web.php`: `Route::view('/url', 'area.name')->name('area.name');`
   (The backend lead will replace this with a controller later. Ask before adding any logic.)
3. Open the URL in the browser.

How to make a component: create `resources/views/components/<group>/<name>.blade.php`, then use it as
`<x-group.name />`. Put anything used twice into a component.

## 4. Rules so we do not clash

- **Colors:** use `brand` (Gordon green) such as `bg-brand`, `text-brand`, `border-brand`. Do not
  type hex codes in views.
- **Folders:** pages go in the area folders (`catalog`, `seller`, `orders`, `messages`, `admin`).
  Small shared pieces go in `components/ui`, `components/listing` and `components/order`.
- **Do not edit** `app/`, `routes/` (except adding a `Route::view` line), `database/` or `config/`.
  Those belong to the backend and database teams.
- **Do not edit** the Breeze files (`auth/`, `profile/`, `layouts/app.blade.php`) without asking.
  Restyle them in a separate branch.
- **Sample data:** use a plain PHP array at the top of the view (see the catalog). Use the same field names
  the ERD will use, so the backend can swap in real data.
- **Mobile first:** design for a phone first, then add `sm:`, `md:`, `lg:` for larger screens.
- **Install nothing new** (no new npm or composer packages) without asking the team first.

## 5. Tailwind in 2 minutes

```html
<div class="p-4 bg-white rounded-lg shadow-sm">   <!-- padding, background, rounded corners, shadow -->
  <h2 class="text-xl font-bold text-brand">Title</h2>
  <p class="mt-2 text-gray-600">Text</p>          <!-- mt = margin top -->
</div>
```

- Spacing: `p-4` padding, `m-4` margin, `gap-4` space between grid items. The number is the size.
- Layout: `flex`, `grid grid-cols-3`, `items-center`, `justify-between`.
- Responsive: `sm:grid-cols-2 lg:grid-cols-3` means 2 columns on tablets, 3 on laptops.
- Look up any class at tailwindcss.com/docs (we use Tailwind **3**, so make sure the docs version matches).

## 6. Alpine in 2 minutes

```html
<div x-data="{ open: false }">
  <button @click="open = !open">Menu</button>
  <ul x-show="open" x-cloak>...</ul>
</div>
```

- `x-data` holds the state. `@click` reacts to clicks. `x-show` shows or hides. `x-text` prints a value.
- If you copy the same `x-data` into three places, move it to `resources/js/alpine/<name>.js`, register
  it in `resources/js/app.js` (see `toggle`), and use `x-data="name"`.
- Docs: alpinejs.dev

## 7. Daily Git flow

```
git checkout main
git pull
git checkout -b feature/catalog-filters       # one branch per task
# ... work, save, check in the browser ...
git add .
git commit -m "feat: add catalog category filter"
git push -u origin feature/catalog-filters
```

Then open a pull request on GitHub into `main`, fill in the template, and ask a teammate to review.
Before you push, run these from `server/`:

```
php artisan test
vendor/bin/pint
npm run build
```

CI runs the same checks. If it fails, read the message and fix the files it names.

## 8. Suggested order of work and who does what

1. Layout shell: header, footer, mobile menu (`layouts/main.blade.php`)
2. UI components: button, input, badge, card, alert
3. Home page
4. Catalog page (start from the sample)
5. Listing detail page
6. Restyle login and register
7. Seller pages (dashboard, create listing form)
8. Buyer pages (cart, orders, messages)
9. Admin pages

Split by page so two people never edit the same file. Agree on who owns the layout and shared
components first, because everyone depends on them.

## 9. Mobile-first pass (overview)

The frontend has been adjusted to 320–768px widths; tablet is 768–1024px; desktop (lg+) is unchanged unless noted.

- `html` has `-webkit-text-size-adjust: 100%`. `body` uses `overflow-x: clip` as a safety net; it should not be relied on to hide real overflow.
- Fixed/sticky UI at the bottom respects `env(safe-area-inset-bottom)` (`.safe-bottom`).
- Buttons and cards use `.btn-lift` / `.card-lift` for their hover/press motion.
- Horizontal scrollers use `.snap-carousel` or `.edge-fade` (and `scrollbar-hide`); do not add raw `[mask-image:linear-gradient(...)]`.
- Default body text is 15–16px; tap targets are at least 44px; icons are 20–24px.
- Inputs use `font-size: 16px` (or larger) so iOS does not zoom on focus.
- Desktop layout and copy are untouched.

## 10. Role model and the `?as=` developer override

The frontend has six effective roles (not a DB role column yet — see mock data in `app/Models/User.php`):

`guest`, `buyer`, `seller`, `vendor`, `admin`, `developer`

(`"creator"` is not a role today; `"vendor/partner"` is the same as `vendor`.)

- `developer` is the only account allowed to preview the other roles via `?as=<role>`.
  It mirrors the header/account menu.
- For non-developers, `?as=` is ignored.
- The resolution is implemented once (`app/Support/RoleResolver.php`) and injected into
  `components.layout.header` and `components.layout.role-switcher` by
  `App\View\Composers\RoleComposer` (see `App\Providers\AppServiceProvider`).
- Change the two call sites together; don’t reimplement the mapping somewhere else.

## 11. Shared utilities (quick reference)

- `.btn-lift`, `.card-lift` — hover/press lift motion; respects `prefers-reduced-motion`.
- `.edge-fade` — linear mask for horizontal scrollers (left/right fade).
- `.scrollbar-hide` — hide scrollbar on mobile carousels.
- `.safe-top`, `.safe-bottom`, `.safe-left`, `.safe-right` — `env(safe-area-inset-*)` padding.
- `Alpine.data('reveal')` (`resources/js/alpine/reveal.js`) — scroll-reveal; never on an element that owns a full-bleed background.
- `Alpine.data('typewriterOnce')` (`resources/js/alpine/typewriterOnce.js`) — one-shot typewriter for a heading prefix.
- `Alpine.store('support')` — `search`, `category`, `matches(text)` for support-page search/filter.

## 12. Component map (where the important pieces live)

- Layout: `resources/views/components/layouts/{base,app,guest,main,seller,vendor}.blade.php` (`app` is the Breeze auth layout; `main` wraps the marketplace chrome; `seller`/`vendor` are the dashboard shell).
- Header/navigation: `resources/views/components/layout/header.blade.php` (dark bar, dropdowns, account menu, drawer on `lg:hidden`).
- Footer: `resources/views/components/layout/footer.blade.php` — uses `config('nav_links.*')` groups.
- Drawer/sidebar: `resources/views/components/layout/bottom-bar.blade.php` (mobile-only bottom tab bar), `components/layout/toast.blade.php` (sidebar footer toast).
- UI primitives: `resources/views/components/ui/*.blade.php` (modal, empty-state, status-badge, spinner, etc.).
- Landing: `resources/views/components/landing/*.blade.php` (hero, partner-row, brand-banner, feature-strip, vendor-showcase, flash-deals, how-it-works, stats).
- Products/orders: `resources/views/components/products/*.blade.php`, `components/products/deal-card.blade.php` (flash deal mock — backend replaces).
- Seller/vendor dashboards: `resources/views/seller/*.blade.php` and `resources/views/vendor/*.blade.php`.
- Support pages: `resources/views/support/{help-center,customer-support,contact}.blade.php` (data from `config/support.php`).
- Organization directory: `resources/views/organization/{index,show}.blade.php` (data via `app/Repositories/OrganizationRepository.php`).
- Auth: `resources/views/auth/*.blade.php` + `App\Http\Controllers\Auth\*` (Breeze).

