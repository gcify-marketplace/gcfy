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

Not placeholders (working data): "Products" → `route('catalog.index')`; Profile / Dashboard /
Log out / Log in / Register → real Breeze routes; footer © year is `date('Y')`.
