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

Not placeholders (working data): "Products" → `route('catalog.index')`; Profile / Dashboard /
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
| components/landing/hero.blade.php | $headline | [Word 1]...[Word 6] | Main H1 copy |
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
| 4 category photos (portrait 2:3) | TODO(manual): image | public/images/landingPage/category-uniform.jpg, category-electronics.jpg, category-books.jpg, category-supplies.jpg |
| Category array (title, description, cta, slug, image) | Dummy data in @php | swap for controller-provided $categories |
| Card links go to catalog.index with ?category=<slug> | Placeholder, backend not wired | backend decides real slugs/filters |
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
| Card links and "List a Discounted Flash Deal" link | catalog.index / "#" placeholders | need listing and seller-create routes (backend lead) |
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
| Bottom CTA button targets | register / catalog.index | backend routes for listing creation |

## Landing (stats) — placeholders
| What | Status | Where |
|---|---|---|
| Counts (500+, 1,200, 10) | Dummy data in @php | replace with real counts from backend |
| Section heading "Update Status" | TODO(manual): confirm wording | component file |
