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
| 9 | Brand logo (auth pages) | `server/resources/views/components/auth-branding.blade.php` | `TODO(manual): Brand Logo` | Logo image; currently the Breeze `x-application-logo` SVG in white |
| 10 | Mission statement text | `server/resources/views/components/auth-branding.blade.php` | `TODO(manual): Mission statement text goes here.` | Real copy from the design mockup |
| 11 | Vision statement text | `server/resources/views/components/auth-branding.blade.php` | `TODO(manual): Vision statement text goes here.` | Real copy from the design mockup |
| 12 | Remaining password-reset steps | `server/resources/views/auth/instructions/index.blade.php` | `TODO(manual): next step` | Steps 3+ from the design mockup (steps 1–2 provided by team: email webadmin@gordoncollege.edu.ph, include Student Number) |
| 13 | Auth background image (dotted/artistic pattern) | `server/resources/views/layouts/guest.blade.php` | `TODO(manual): artistic background` comment | Drop image at `public/images/auth/bg-pattern.png`, then add the `style="background-image: url(...)"` line on the wrapper |
| 14 | Login heading wording | `server/resources/views/auth/login.blade.php` | `TODO(manual): confirm the exact heading wording shown in the mockup` | Placeholder "Welcome Back" - replace with the mockup's exact heading |
| 15 | Login card logo | `server/resources/views/auth/login.blade.php` | `TODO(manual): replace with the final brand logo asset` | Uses the Breeze `x-application-logo` SVG for now |
| 16 | Social login buttons ("or continue with") | `server/resources/views/auth/login.blade.php` | `TODO(manual): wire real social login buttons or remove` | No social auth in the stack - UI placeholders only |
| 17 | Privacy Statement / Terms of Service URLs | `server/resources/views/auth/login.blade.php` | `TODO(manual): replace # with the real ... URLs` | Links currently `href="#"` |

Not placeholders (working data): "Products" → `route('catalog.index')`; Profile / Dashboard /
Log out / Log in / Register → real Breeze routes; footer © year is `date('Y')`.
