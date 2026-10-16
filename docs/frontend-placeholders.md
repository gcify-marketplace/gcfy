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
| 9 | Remaining password-reset steps | `server/resources/views/auth/instructions/index.blade.php` | `TODO(manual): next step` | Steps 3+ from the design mockup (steps 1–2 provided by team: email webadmin@gordoncollege.edu.ph, include Student Number) |
| 10 | Login heading wording | `server/resources/views/auth/login.blade.php` | `TODO(manual): confirm the exact heading wording shown in the mockup` | Placeholder "Welcome Back" - replace with the mockup's exact heading |
| 11 | Social provider icons ("or continue with") | `server/resources/views/auth/login.blade.php` | `TODO(manual): replace the three placeholder icons with the real provider icons from the mockup` | Real provider icons; currently three neutral inline SVGs, visual only (no OAuth, not links) |
| 12 | Privacy Statement / Terms of Service URLs | `server/resources/views/auth/login.blade.php` | `TODO(manual): replace # with the real ... URLs` | Links currently `href="#"` |
| 13 | Login email field sample text | `server/resources/views/auth/login.blade.php` (email input) | not added yet | The mockup shows an example email; awaiting approval before adding a `placeholder` attr (Rule 4) |
| 14 | Reset modal header icon | `server/resources/views/components/auth-reset-modal.blade.php` | inline placeholder SVG (lock) in header | Real icon from the mockup, if different |

Not placeholders (working data): "Products" → `route('catalog.index')`; Profile / Dashboard /
Log out / Log in / Register → real Breeze routes; footer © year is `date('Y')`.
