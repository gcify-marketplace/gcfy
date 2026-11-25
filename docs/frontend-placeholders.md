# Frontend placeholders (TODO(manual))

Rule: prefer empty placeholders over invented data. Anything real — text, images, logo,
URLs — is filled in **by hand by the team**. When a view contains a placeholder, add a line
here and keep a `{{-- TODO(manual): ... --}}` comment next to it in the Blade file.

| # | Placeholder | Where | Marker in code | Needs from the team |
|---|---|---|---|---|
| 1 | GCfy logo image | `server/resources/views/components/site/navbar.blade.php` (brand link) | `TODO(manual): replace the text with the GCfy logo image` | Logo file + where it is served from |
| 2 | "Organizations" nav link | navbar (desktop + mobile menu) | `href="#"` | Orgs page URL (page not built) |
| 3 | "Vendors" nav link | navbar (desktop + mobile menu) | `href="#"` | Vendors page URL (page not built) |
| 4 | "About Us" nav link | navbar (desktop + mobile menu) | `href="#"` | About page URL (page not built) |
| 5 | Cart icon + mobile "Cart" link | navbar (desktop right group + mobile menu) | `href="#"` | Cart page/route from backend; count badge later |
| 6 | Seller / Vendor Dashboard links in user dropdown | navbar (inside `@auth` dropdown) | `ROLE-CONDITIONAL (later)` comment | A `role` field on `User` (backend) |
| 7 | "Contact Support" footer link | `server/resources/views/components/site/footer.blade.php` | `TODO(manual): real URLs once these pages exist` | Support page/e-mail address |
| 8 | "Terms and Agreement" footer link | `server/resources/views/components/site/footer.blade.php` | same `TODO(manual)` comment | Terms page URL |
| 19 | Footer social links (TikTok, GitHub, LinkedIn, Instagram, Facebook, Google) | `server/resources/views/components/site/footer.blade.php` | `href="#"` placeholders with aria-labels | Real profile URLs for each platform |
| 9 | Reset Password modal content (intro, contact e-mail, steps list, closing paragraph) | `server/resources/views/components/auth-reset-modal.blade.php` | `TODO(manual): real password-reset instructions copy` | Final text from the mockup, entered in the `@php` block at the top of the file. Currently bracketed placeholders |
| 10 | Login heading wording | `server/resources/views/auth/login.blade.php` | `TODO(manual): confirm the exact heading wording shown in the mockup` | Placeholder "Welcome Back" - replace with the mockup's exact heading |
| 11 | Social provider icons ("or continue with") | `server/resources/views/auth/login.blade.php` | `TODO(manual): replace the three placeholder icons with the real provider icons from the mockup` | Real provider icons; currently three neutral inline SVGs, visual only (no OAuth, not links) |
| 12 | Privacy Statement / Terms of Service URLs | `server/resources/views/auth/login.blade.php` | `TODO(manual): replace # with the real ... URLs` | Links currently `href="#"` |
| 13 | Login email field sample text | `server/resources/views/auth/login.blade.php` (email input) | not added yet | The mockup shows an example email; awaiting approval before adding a `placeholder` attr (Rule 4) |
| 14 | Reset modal header icon | `server/resources/views/components/auth-reset-modal.blade.php` | inline placeholder SVG (lock) in header | Real icon from the mockup, if different |
| 15 | Login intro paragraph ("Access the Gordon College marketplace...") | `server/resources/views/auth/login.blade.php` | none yet, add a TODO(manual) comment | Hardcoded from the mockup; confirm the final wording |
| 16 | Mission and Vision text | `server/resources/views/components/auth-branding.blade.php` | none yet, add a TODO(manual) comment | Hardcoded from the mockup; confirm the final wording, or move to a config file later |
| 17 | Terms notice sentence + checkbox | `server/resources/views/auth/login.blade.php` | none yet | Decision: is the checkbox required? It has no `name`, so it submits nothing today |
| 18 | Left-panel carousel dots | `server/resources/views/components/auth-branding.blade.php` | none | Decorative or a real Mission/Vision slider? Undecided |

| 19 | Event card recap copy | `server/resources/views/organization/show.blade.php` | `TODO(manual): per-event recap copy` | Per-event recap text from each organization; currently reads "Recap pending for this event." |

Not placeholders (working data): "Products" → `route('products.index')`; Profile / Dashboard /
Log out / Log in / Register → real Breeze routes; footer © year is `date('Y')`.

## Landing (navbar + hero) — placeholders

| File | Variable | Placeholder text | What goes here |
|---|---|---|---|
| components/site/navbar.blade.php | $navItems | [Products], [Organizations], [Vendors], [About Us] | Main navigation labels |
| components/site/navbar.blade.php | $navItems children | [Category 1], [Org 1], etc. | Dropdown item labels |
| components/site/navbar.blade.php | $searchPlaceholder | [Search products, services...] | Search input ghost text |
| components/site/navbar.blade.php | aria-label | [Main navigation], [Search placeholder] | Accessibility labels |
| components/site/navbar.blade.php | buttons | Log in, Register | Auth action labels |
| components/site/navbar.blade.php | auth icons | [Notifications], [Cart] | Icon labels |
| components/site/navbar.blade.php | auth dropdown | [Profile], [Dashboard], [Logout] | User menu labels |
| components/landing/hero.blade.php | typewriter words | [CAMPUS, COMMUNITY, COLLEGE] | Cycling outlined word in the H1 |
| components/landing/hero.blade.php | $paragraphLines | [Paragraph line 1...3] | Hero description text |
| components/landing/hero.blade.php | $primaryCta | [Primary CTA] | Main button label |
| components/landing/hero.blade.php | $secondaryCta | [Secondary CTA] | Secondary button label |

## Landing (partner-row + brand-banner) — placeholders

| File | Variable | Placeholder text | What goes here |
|---|---|---|---|
| partner-row.blade.php | $heading | [Section heading] | Main heading for the partner row section |
| partner-row.blade.php | $linkLabel | [Explore link label] | Link text for the explore action |
## Landing (feature-strip) — placeholders

| File | Variable | Placeholder text | What goes here |
|---|---|---|---|
| components/landing/feature-strip.blade.php | $items (4) | [Strip item 5] removed | Marquee item labels (icons are shield/pin/headset/flag); star item removed |
| components/landing/feature-strip.blade.php | $ariaLabel | [Strip aria-label] | Accessible name for the decorative strip |
## Landing (campus-map) — placeholders

| File | Variable | Placeholder text | What goes here |
|---|---|---|---|
| components/landing/campus-map.blade.php | $satelliteMap | olongapoGift.gif | Animated satellite map (now wired to existing file) |
## Category grid section (components/landing/category-grid.blade.php)

| What | Status | Where |
|---|---|---|
| 4 category photos (portrait 2:3) | Done (Gc_UNIF, Tech_Items, NursingBook, SchoolSupplies) | public/images/landingPage/shops-whats-avail/ (Gc_UNIF.png, Tech_Items.png, NursingBook.png, SchoolSupplies.png) |
| Category array (title, description, cta, slug, image) | Dummy data in @php | swap for controller-provided $categories |
| Card links go to products.index with ?category=<slug> | Placeholder, backend not wired | backend decides real slugs/filters |
| Copy check: "College Unif", "Browse Book", "Browse Supply" | Pending team confirmation | same component |
## Vendor showcase (components/landing/vendor-showcase.blade.php, vendor-icon.blade.php)
| What | Status | Where |
|---|---|---|
| Aerial photo of Olongapo (landscape, dim background) | TODO(manual): image | public/images/landingPage/vendors-aerial.jpg |
| Vendor list, categories, initials | Dummy data in @php | swap for controller-provided $vendors |
| "Visit storefront" and "Become a GCfy partner" links | href="#" placeholders | need vendor profile and partner routes (backend lead) |
| "Meet on campus" codes (#GC2046 to #GC2050) | Placeholder codes copied from the frame | team to confirm what the codes mean |
| Selected-state mismatch in the frame | Frame shows Rizal selected but FixIt in the preview | built as one synced selection, default is the first vendor |
## Flash deals (components/landing/flash-deals.blade.php, components/listing/deal-card.blade.php)
| What | Status | Where |
|---|---|---|
| 4 product photos (square) | TODO(manual): image | public/images/landingPage/deal-textbook.jpg, deal-lamp.jpg, deal-laptop.jpg, deal-calculator.jpg |
| Deals array (title, price, original price, seller, timer) | Dummy data in @php | swap for controller-provided $deals with a real ends_at |
| Countdown | Relative to page load (dummy) | needs a real ends_at from the backend |
| Card links and "List a Discounted Flash Deal" link | products.index / "#" placeholders | need listing and seller-create routes (backend lead) |
| Dropped from the Figma frame on purpose | Window frame, top gradient line, 3 header pills, boxed CTA, footer strip, line-icon product art | design decision: simpler Shopify-style layout; confirm with the designer |

## Landing (sell-cta) — placeholders
| What | Status | Where |
|---|---|---|
| Background image (olongapoSection.jpg) | Wired (untracked asset) | public/images/landingPage/olongapoSection.jpg |
| "Start Selling" link target | @auth -> "#" else register | needs seller listing-create route |

## Landing (how-it-works) — placeholders
| What | Status | Where |
|---|---|---|
| Step screenshots (3) | TODO(manual): image | public/images/landingPage/how-step-1.jpg, how-step-2.jpg, how-step-3.jpg |
| Step copy (titles/descriptions) | Dummy data in @php | swap for final Figma copy |
| Bottom CTA button targets | register / products.index | backend routes for listing creation |

## Landing (stats) — placeholders
| What | Status | Where |
|---|---|---|
| Counts (500+, 1,200, 10) | Dummy data in @php | replace with real counts from backend |
| Section heading "Update Status" | TODO(manual): confirm wording | component file |
---

## Mock layer removal plan (Step 9)

### 1. View/Page -> Controller -> Mock -> Real replacement

| View/Page | Controller | Mock class used | Real replacement (Eloquent) | Status |
|---|---|---|---|---|
| `/` (landing) | `LandingController@index` | `MockLanding` | Eloquent queries for categories/vendors/deals/stats/steps | mock |
| `/products` | `ProductController@index` | `MockProducts` | `Product::all()` / paginated query | mock |
| `/products/{id}` | `ProductController@show` | `MockProducts`, `MockSellers` | `Product::findOrFail($id)` + seller relation | mock |
| `/cart` | `CartController@index` | `MockCart` | Session/cart persistence | mock |
| `/checkout` | `CheckoutController@index` | `MockOrder` | `Order` + `MeetupLocation` | mock |
| `/catalog` | `CatalogController@index` | `MockCatalog` | `Listing::all()` / filtered query | mock |
| `/vendors` + `/vendor/{id}` | `VendorController` | `MockVendors` | Real vendor records query | mock |
| `/vendors/products` | `VendorController@products` | `MockVendors::products()` | Real product records + inventory | mock |
| `/profile` (own) | `ProfileController@edit` | `MockProducts` (my listings) | `auth()->user()->listings` | mock |
| `/u/{id}` (public) | `ProfileController@show` | `MockSellers`, `MockProducts` | `User::findOrFail($id)` + listings | mock |

### 2. How to remove the mock layer

1. Replace each `Mock*` call in controllers with the real query returning the same shape from `docs/data-contract.md`.
2. Delete `app/Support/Mock/`.
3. Delete the DEV ONLY override block in `app/Support/ViewerState.php`.
4. Delete `/dev` routes and `resources/views/dev/`.
5. Run final checks.

### 3. Viewer states

Product pages support three states:
- `guest`: not authenticated.
- `buyer`: authenticated, viewer id != seller id.
- `owner`: authenticated, viewer id == seller id (ownership, not a role column).

Dev switcher (local only): append `?as=guest|buyer|owner` to `/products/{id}`.

### 4. TODO checklist (from grep TODO/MOCK in app, resources, routes)

- [ ] `app/Support/Mock/*` - all classes carry `// MOCK: remove when backend provides real data`
- [ ] `resources/views/profile/edit.blade.php` - TODO(manual): persist banner color
- [ ] `resources/views/profile/edit.blade.php` - TODO(manual): upload selected file to backend
- [ ] `resources/views/profile/edit.blade.php` - TODO: backend orders for the purchases section
- [ ] `resources/views/profile/edit.blade.php` - TODO(manual): replace with conversations from controller
- [ ] `resources/views/profile/edit.blade.php` - TODO(manual): backend scheduled job deletes messages older than 30 days
- [ ] `resources/views/about/cookie-settings.blade.php` - TODO: persist server-side
- [ ] `resources/views/about/copyright.blade.php` - TODO(manual): confirm placeholder email
- [ ] `resources/views/auth/login.blade.php` - TODO(manual): heading wording
- [ ] `resources/views/auth/login.blade.php` - TODO(manual): provider icons
- [ ] `resources/views/auth/login.blade.php` - TODO(manual): Privacy/Terms URLs
- [ ] `resources/views/components/site/navbar.blade.php` - TODO(manual): size (x3)
- [ ] `resources/views/components/site/footer.blade.php` - TODO(manual): logo missing
- [ ] `resources/views/components/site/footer.blade.php` - TODO(manual): footer tagline copy
- [ ] `resources/views/components/landing/campus-map.blade.php` - TODO(manual): color (x2), images (x2)
- [ ] `resources/views/components/landing/brand-banner.blade.php` - TODO(manual): image (x2)
- [ ] `resources/views/components/landing/category-grid.blade.php` - TODO(manual): image
- [ ] `resources/views/components/landing/feature-strip.blade.php` - TODO(manual): color (x12)
- [ ] `resources/views/components/landing/flash-deals.blade.php` - TODO(backend): seller listing-create route
- [ ] `resources/views/components/landing/how-it-works.blade.php` - TODO(manual): steps copy/images
- [ ] `resources/views/components/landing/how-it-works.blade.php` - TODO(manual): image
- [ ] `resources/views/components/landing/hero.blade.php` - TODO(manual): size (x3), export `public/videos/hero.mp4` (1920px, under ~4 MB) and `public/images/hero-poster.jpg`
- [ ] `resources/views/components/landing/partner-row.blade.php` - TODO(manual): image (x3)
- [ ] `resources/views/components/landing/stats.blade.php` - TODO(manual): replace dummy counts
- [ ] `resources/views/components/landing/vendor-showcase.blade.php` - TODO(manual): image
- [ ] `resources/views/components/landing/vendor-showcase.blade.php` - TODO(backend): vendor profile route
- [ ] `resources/views/components/landing/vendor-showcase.blade.php` - TODO(backend): partner link target
- [ ] `resources/views/components/products/cta-buyer.blade.php` - TODO(backend): wire endpoints
- [ ] `resources/views/components/products/cta-guest.blade.php` - TODO(backend): routes
- [ ] `resources/views/components/products/cta-owner.blade.php` - TODO: backend routes
- [ ] `resources/views/components/products/deal-card.blade.php` - TODO(backend): link to listing page
- [ ] `resources/views/components/products/deal-card.blade.php` - TODO(manual): image
- [ ] `resources/views/components/products/product-card.blade.php` - TODO(manual): image (x2), star rating color
- [ ] `resources/views/components/products/product-overview.blade.php` - TODO(manual): image (x2)
- [ ] `resources/views/components/products/product-summary.blade.php` - TODO(manual): star rating color
- [ ] `resources/views/components/products/reviews.blade.php` - TODO(manual): image
- [ ] `resources/views/components/products/seller-account.blade.php` - TODO(manual): image
- [ ] `resources/views/landing/index.blade.php` - TODO(manual): confirm gradient hex

### 4b. Profile (`resources/views/profile/edit.blade.php`)

- [ ] Account Status rows (Account Contributor / Affiliation / Status) — TODO(manual): populate from backend User fields.
- [ ] Account Overview rows (Member Since / Total Purchases / Total Product Rated) — TODO(manual): populate from backend.
- [ ] General Information inputs (username, birthday, year level, age, phone, program) — TODO(manual): bind to User fields.
- [ ] My Purchases `$orders` array — TODO(manual): replace with `$orders` from controller.
- [ ] Notification pills counts (All/Promotion/Updates/Orders) — TODO(manual): replace with real counts.
- [ ] Notification cards (Promotion/Updates/Orders) — TODO(manual): replace with real notification data.
- [ ] Messages `$conversations` array — TODO(manual): replace with `$conversations` from controller.
- [ ] Avatar upload / banner color persistence — TODO(manual): wire to backend (ProfileController).

### 4c. Listing form modal (`resources/views/components/products/listing-form-modal.blade.php`)

- [ ] Create / update listing — TODO(backend): real POST endpoints plus server-side role + ownership
      authorization. Submit currently validates then shows a demo-only notice.
- [ ] Image uploads — TODO(backend): persist files. Currently local object URLs only; max size is
      hardcoded to 5MB per image (confirm), accepted types JPG/PNG/WEBP.
- [ ] Meet-up map — DONE (frontend): Google Maps embed (no API key) that pans to the chosen preset
      or a debounced custom address, plus a "Meet-up location (noted)" summary card. TODO(backend):
      persist the address with the listing.
- [ ] Payment methods — TODO(manual): confirm the supported set. "Load" is shown but disabled.
- [ ] Mark as sold / Delete — TODO(backend): confirm dialogs dispatch `open-mark-sold-confirmed`
      and `open-delete-listing-confirmed`, but no handler listens yet.
- [ ] Hardcoded seller test data — product 1 has `seller_id` 1. In local, while logged in, open
      `/products/1?as=seller` to preview the seller controls and edit modal. Remove with the mock layer.

### 4d. Cart + mini-cart (`resources/views/cart/index.blade.php`, `.../components/cart/*`)

- [ ] Add / remove / qty / select — TODO(backend): real cart endpoints; server must reject guests and
      reject a seller adding their **own** listing; hiding buttons is not security.
- [ ] Discount codes — TODO(backend): `GCFY10` (10%) is a demo stub; codes are never validated server-side.
- [ ] Checkout — TODO(backend): flow undecided; "Check Out" is a stub link to `checkout.index` and counts
      only selected lines once wired.
- [ ] Free shipping banner — removed intentionally (campus meet-up focus). Delivery note shows only for
      lines the seller offers delivery for; TODO(manual): campus delivery rules.
- [ ] Login return — guests see `login?redirect=<current page>` links (Add to Cart, Buy Now, cart icon);
      TODO(backend): honor the redirect (or Breeze `intended`) so login returns to the originating page.
- [ ] Error / empty previews — the cart page accepts `?preview=error` and `?preview=empty` (local only)
      to render the failed-update banner and the full-page empty state.
- [ ] Live cart — every page currently renders the static `MockCart::items()` snapshot in the navbar and
      on the cart page (newest-first mini-cart, 7 lines, mixed sellers, one sold line). Remove with the mock layer.

### 4e. Notifications (`resources/views/components/layout/notifications.blade.php`)

- [ ] Live inbox — TODO(backend): replace the static `MockNotifications::items()` snapshot with the real
      per-user inbox; server must authorize read/dismiss per user. "Mark all as read", row dismiss, and
      row-click-mark-read are local-only stubs.
- [ ] Mark-as-read on click — the row click marks the item read *before* navigating via a full page load,
      so the unread state resets to the mock data on the next page (frontend-only limitation).
- [ ] Delivery channel — this scaffold only covers the in-app bell panel. No e-mail/push hooks exist.
- [ ] Items are text-only by design (page copy: do not add thumbnails without a product decision).
- [ ] Cross-panel rule — opening the notifications panel closes the mini-cart (and vice versa) via the
      `notifications-opened` / `mini-cart-opened` window events.

### 4f. Seller Hub pages (`resources/views/seller/*.blade.php`, `resources/views/layouts/seller.blade.php`)

- [ ] Seller-mode flag — session flag `session('mode') === 'seller'`, toggled in the profile dropdown via
      `POST /seller/mode/{mode}` (`/seller/*` are `auth` + `verified` only; local-only `?as=seller` remains
      a separate dev override). The denial screen ("Sellers only") now has a **"Turn on seller mode" POST
      button** for verified students in buyer mode. TODO(backend): add a real `seller_mode` column + enforce
      it in middleware. Any verified user can flip into seller mode as of today — the account type must
      restrict this later.
- [ ] Static store KPIs — Total Sales / Orders / Customers / recent orders / sales chart are placeholder
      literals; TODO(manual): controller-provided data once order/payment backend lands.
- [ ] Listings/stock — `MockSellerListings::all()` returns static placeholder listings (single source for the
      three pages). `MockSellerListings::AVATARS` + `avatar()` give every product the same initials/color on
      Dashboard, Products, and Inventory; swap `avatar()` for real image lookup when images exist. Stepper/stock
      edits and "archive" are Alpine-local stubs with TODO.
- [ ] Date range — Dashboard chart, recent orders/activity are **static, spanning Oct 25 – Nov 7, 2026**
      (14 days, totals reconcile to ₱40,000 across KPIs, chart, donut). Swap point for real sales data is the
      `@php $sellerListings = ...` block at the top of each seller view; TODO(manual).
- [ ] Sidebar extras — Orders, Customers, Messages, Reviews, Analytics, Settings are **disabled "Soon"
      items** (not routable yet); they must not receive routes until those pages exist.
- [ ] Profile dropdown — "Seller Dashboard" appears in seller mode and links to `seller.dashboard`;
      "Switch to Seller/Buyer Mode" toggles `?as=seller|buyer` (local-only stub). TODO(backend): persist
      the mode server-side in middleware and replace the query param with a real toggle.
- [ ] Pagination — static "1 / Next disabled" markup (TODO(manual): wire real pagination).
- [ ] Chart / donut — hand-authored inline SVG conic-gradient and polyline; replace with a real chart when
      sales data exists.

### 5. Final check commands

```bash
php artisan test
vendor/bin/pint --test
npm run build
```

## Vendor profile page (/vendor/{1|2}) - dummy data and placeholders

| Item | Where | Marker | Needs |
|---|---|---|---|
| Vendor 1 identity: "GC MarketPlace" (2nd Hand Items), rating 4.5 | `server/app/Http/Controllers/VendorController.php` (dummyVendors) | inline DUMMY array | Real vendor records from backend |
| Vendor 2 identity: "Gordon College Bookstore" (School Books), rating 4.2 | same | same | same |
| Banner images (productListBanner.jpg) + local logos (LOGO/gc.png, LOGO/ccs.png, gcBuilding.png, gcSchool.jpg) | same + view | none | Real per-vendor banner/logo files |
| Showcase gallery images (vendor 1: gc.png, gcBuilding.png, gcSchool.jpg; vendor 2: gcBuilding.png, gcSchool.jpg) | same | none | Real facility/storefront photos |
| Meet-up address text + Google Maps embed/links | controller + view | none | Real address per vendor; embed allowed? |
| Seller contacts: Samantha Manalac (Morong, Bataan, +63903944856, email), secondary same person second number, vendor 2 contact Mia Santos (+63917111111) | controller | inline DUMMY | Real seller contact info (consent) |
| Product inventory rows (ids 1,2,5 and 8,10,6, prices, sold counts, 4.5/4.2 ratings) | controller | inline DUMMY | Real active inventory |
| "VIEW VENDOR OTHER PRODUCTS" link points to products.index?vendor=N (no vendor listing route yet) | view | `TODO(backend): vendor listing route` | Vendor's product listing route |
| Role actions (Message/Report/Rate/Suspend) are demo-only modals/toasts; nothing persists | `resources/views/vendor/show.blade.php` | `TODO(backend)` per modal | Message thread, report record, vendor rating storage (one per buyer per vendor) |
| "Edit Profile" / "Edit Contact" buttons (owner view) | view | placeholder link `href="#"` | Owner profile edit flow |
| "Suspend Vendor" (admin) panel and others | view | demo toast text | Admin moderation tooling |
| "Your listing" label + disabled actions on own page | view | inline | Owner listing management |
| Ownership rule: role `vendor` + id===1 = own store; vendor 2 = another vendor | controller | inline comment | Real vendor-user association |
| Unknown ids 404; only 1 and 2 exist | controller | `abort(404)` | Real 404 for deleted vendors |

## Global messenger dock (components/messaging/messenger.blade.php) � dummy data

| Item | Where | Marker | Needs |
|---|---|---|---|
| Dummy conversations: samantha (GC MarketPlace, 3 msgs), mia (Bookstore, 3 msgs), daniel (product seller 1, 3 msgs), edustore (seller 2, 2 msgs) | `resources/views/components/messaging/messenger.blade.php` | `Dummy conversation � not saved.` in the dock | Real thread data from backend; one thread per buyer/vendor |
| Outgoing messages are local-only (append to Alpine state) | same | same | Persist + sync; notification/unread badge on navbar later |
| Contact subtitle/initials ("GC MarketPlace � primary seller", "SM/MS/DN/EH") | same | inline DUMMY | Real display names, presence, avatars |
| Attach / image / emoji buttons are demos (emoji inserts from a tiny set; attach/image show a "demo only" note) | same | `notice` text "demo only." | Real file upload endpoint when backend exists |
| Message Vendor ID mapping: product seller_id 1 -> daniel, 2 -> edustore, fallback daniel (all other sellers land in daniel) | `resources/views/products/show.blade.php`, `components/products/cta-buyer.blade.php` | `$chatContact` map | Real vendor enrollment per seller, direct-chat lookup |
| Vendor page cards + header open the vendor chatKey (samantha for vendor 1, mia for vendor 2); secondary contact opens the same thread as primary (same person in dummy data) | `resources/views/vendor/show.blade.php` | `chatKey` on the dummy vendor array | Real per-seller threads (secondary seller = separate thread) |
| Like button / Send button toggle by input emptiness | same | inline | Icons/UX per final design |

## Demo accounts (role-tied sign-in)

One seeded demo account per role. Roles come from the demo email -> role map on the User model
(no users.role column yet); ownership of the dummy storefronts comes from the same map
(endor@test.com owns vendor 1). The developer account is the only one for which ?as= and
the dev role switcher produce an effect (admin behaviour is previewable through it).
Credentials are whatever DatabaseSeeder sets - see the seeder for the shared demo password.

| Email | Role | Owns | Notes |
|---|---|---|---|
| buyer@test.com | buyer | - | Lands on home |
| seller@test.com | seller | - | Lands on /seller/dashboard |
| vendor@test.com | vendor | vendor 1 (GC MarketPlace) | /profile redirects to /vendor/1 (owner view) |
| developer@test.com | developer | - | Lands on home; only account honoured by ?as= / dev switcher |
## Vendors directory (/vendors) - dummy data and placeholders

| Item | Where | Marker | Needs |
|---|---|---|---|
| Hero banner (image only, no text) | `resources/views/vendors/index.blade.php` | TODO(manual) in view | Real vendors banner from the team (current: `images/productList/productListBanner.jpg`) |
| Vendor logos 3-9 (Digital Design Hub, Campus Tech Gear, GC Print & Copy, Student Thrift Shop, EduStore Supplies, Creative Prints, Gadget Rescue) | `public/images/vendor/logo-{3..9}.png` | Auto-generated brand-green monograms | Real per-vendor logos; monograms are placeholders |
| Vendor 1 / 2 logos | `images/landingPage/LOGO/gc.png`, `images/landingPage/LOGO/ccs.png` | inline dummy array (MockVendors) | Real logos |
| Dummy identities: names, categories, ratings, review counts, addresses, phones, email, contacts, products assignment, tags (1 Clothes, 2 none, 3 Printing, 4 none, 5 Printing, 6 Clothes, 7 none, 8 Printing, 9 none) | `app/Support/Mock/MockVendors.php` | MOCK header + shared with /vendor/{id} | Real vendor records |
| Directory filter options (All, 2nd Hand Items, Digital Products and Services, Electronics and Computer Parts, School-Partnered Vendors, School Books) and quick tags (All Items, Printing, Clothes) | `MockVendors::CATEGORY_OPTIONS`, `MockVendors::TAG_OPTIONS` | single source for the lists | Team confirmation of the list |
| Dropdown default "All" (2026-11-09) | `resources/views/vendors/index.blade.php` | inline comment | Confirm default (All vs 2nd Hand Items) |
| Phone numbers are NOT shipped to the client for guests; guests see "Log in to view contact" | `vendors/index.blade.php` @php payload filter | inline comment | Real per-viewer contact masking server-side |
| Directory heading "All Vendors" (renamed 2026-11-09) | `vendors/index.blade.php` | Team confirmed | Rename to "Vendors" if the team wants |
| CTA "Inspect the Vendor (RAID)" | `vendors/index.blade.php` | FLAGGED - renamed 2026-11-09; "(RAID)" dropped | Confirm whether "(RAID)" is intended |
| Ownership badge "Your store" on vendor 1 for the vendor account, and for the developer previewing `?as=vendor` (demo-only) | controller `VendorController@index` + view | inline comment (demo-only) | Real vendor->user ownership |
| Directory dropdown/filter/search all client-side over the dummy list | `vendors/index.blade.php` | inline comment | Wire to backend search/filter when vendors are persisted |
## Vendor products page (/vendors/products) - dummy data and placeholders

| Item | Where | Marker | Needs |
|---|---|---|---|
| Product catalog (12 items: ids 101/102, 201/202, 301/302, 401/402, 501/502, 601/602; ratings, reviews, statuses Live Stocks/Reserved/Sold Out, prices, locations, vendor assignments) | `app/Support/Mock/MockVendors.php::products()` | MOCK header | Real product records and inventory |
| Product images (12 generated tiles) | `public/images/vendor/products/*.jpg` | Generated placeholders | Real product photography |
| Hero banner (reused marketplace banner) | `resources/views/vendors/products.blade.php` | TODO(manual) in view | Real vendors-promotions banner |
| Vendor category card art (3 duotone print/uniform/tech tiles) | `public/images/vendor/categories/{print,uniform,tech}.jpg` | Generated placeholder tiles | Real category photography |
| Sort "Newest" reads product `created` (dummy ISO dates 2026-07-14 to 2026-10-12) | `MockVendors.php` | Mock ordering | Real created_at ordering |
| Wishlist is per-user localStorage (`gcfy_saved_vendor_products_<userId>`), guest redirects to /login | `vendors/products.blade.php` | demo only | Real wishlist backend |
| "Your listing" badge on the owned vendor's cards (vendor@test.com owns vendor 1; developer preview `?as=vendor` sees vendor 1 owned - demo-only) | same + controller comment | inline comment | Real vendor->user ownership |
| Wishlist hearts (client-side only, localStorage `gcfy_saved_vendor_products`) | same | localStorage key | Real wishlist backend |
| APPLY FOR VENDOR card (verified vendors see "You are already a verified vendor"; others see the button, which shows a coming-soon notice; nothing is submitted) | same | demo only | Real vendor application flow |
| Condition filter hides services (products with `condition: null`) | same | comment | Real product condition data |
| Sort "Newest" sorts by mock id desc (placeholder order) | same | comment | Real created_at ordering |
## Navbar rebuild (2026-11-09) - placeholders logged

These items are wired to no-ops or hidden until a backend exists.

| Item | Where | Marker | Needs |
|---|---|---|---|
| Orders link (account menu) - hidden | header.blade.php | rebuild | /orders route + controller + view |
| Saved items link (account menu) - hidden | header.blade.php | rebuild | Saved/wishlist page + storage |
| Contact Support (About Us menu) | header.blade.php | href="#" | Support inbox page + ticketing |
| Apply for Vendor (Vendors menu) | header.blade.php | links to /vendors/products (APPLY card) | Real vendor application page + moderation |
| About Us menu now mirrors footer Quick Links + Support (Products, About Us, Academic Integrity, Terms, Privacy Policy, Cookie Settings, Contact Support) | header.blade.php | footer is source of truth | Team decides footer vs first-class |
| Removed from About Us menu: Blog, Legal, Cookie Statement, Copyright & DSA (pages still exist, not in navbar) | header.blade.php | navbar mirrors footer | Team confirms they stay reachable |
| Removed from Vendors menu: [Vendor 1], [Vendor 2] test children | header.blade.php | replaced with All Vendors + Vendor Products + Apply for Vendor | Real vendor directory |
| Products menu category links hit products.index?category=<label> - listing ignores the param | header.blade.php | category param no-ops | Wire category filter in ProductController::index |
| Account menu: name + role shown; Orders/Saved hidden; Switch-to-Seller only for buyer/developer; My Store -> /vendor/1 for vendor; Seller Hub for seller/developer | header.blade.php | role-mapped | Real role column on users |

## GC Campus Helpbot (components/support/helpbot.blade.php) - mock conversation

| Item | Where | Marker | Needs |
|---|---|---|---|
| Greeting, fallback and out-of-scope replies, keyword matching | `app/Support/Mock/MockSupportBot.php` | `MOCK` header + `TODO(backend)` | Real support-bot endpoint; server-side FAQ/NLP; audit trail |
| Client-side matcher mirror + 700ms typing delay | `resources/js/alpine/helpbot.js` | `TODO(backend)` | POST to the Laravel support-bot route; delete the mirror |
| FAQ answers + suggested questions | `config('support.faqs')` | `TODO(backend)` in config | DB-backed FAQ content |
| Handoff actions (Contact Us / Browse Help Center) | component + mock actions | relative routes | Real ticket/handoff creation |
| Conversation state (messages, draft, error, retry) | Alpine only | no persistence | Decide history retention; no localStorage today |
| Launcher + "Chat with Helpbot" button placement | support pages | inline | Confirm final placement with design |
| No API key, no direct provider call, no `fetch()` | component + JS | covered by `SupportHelpbotTest` | Server-side provider integration |
| Mobile sheet (`100dvh`, `.safe-bottom`) + keyboard behavior | component | inline | Device QA on iOS Safari / Android Chrome |
| Back-to-top stacking (`--back-to-top-bottom`) | `layouts/base.blade.php` + component | inline | Keep default offsets on non-helpbot pages |
| Known gap: minimized messenger bubbles can overlap the launcher on mobile | messenger dock | pre-existing | Fix messenger dock spacing/z-index separately |
| Known gap: "Live Help Desk is Active" is a static claim | `support/customer-support.blade.php` | pre-existing | Real availability signal |

## Backend handoff � index

See [data-contract.md](data-contract.md) for the **TODO(backend) Registry**. It lists every
`TODO(backend)` comment in the frontend, grouped by file with line numbers. The backend team replaces
the placeholders; the frontend does not invent database design.
