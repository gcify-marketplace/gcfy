# GCfy Data Contract (Frontend)

This document lists the data fields the frontend views actually use, so the
backend team can build models/controllers that feed them. Only fields
referenced in Blade views are listed; nothing is invented.

## Product

| Field | Type | Example | Used in |
|---|---|---|---|
| `id` | int | `1` | `products/index.blade.php`, `products/show.blade.php` |
| `name` | string | `'Buds 2 Pro TWS Bluetooth 5.4'` | `products/index.blade.php`, `products/show.blade.php`, `products/buy.blade.php` |
| `title` | string | `'Casio FX-991ES Calculator'` | `catalog/index.blade.php`, `components/products/listing-card.blade.php`, `components/products/deal-card.blade.php` |
| `description` | string | `'Wireless Smart Earphone ...'` | `products/index.blade.php`, `products/show.blade.php` |
| `tag` | string | `'Tech Items'` | `products/index.blade.php`, `products/show.blade.php` |
| `category` | string | `'Electronics'` | `catalog/index.blade.php`, `components/products/listing-card.blade.php`, `components/landing/category-grid.blade.php` |
| `rating` | float | `4.3` | `products/index.blade.php`, `products/show.blade.php` |
| `rating_qty` | string | `'145 Ratings'` | `products/show.blade.php` |
| `price` | int (pesos) | `120` | `products/index.blade.php`, `products/show.blade.php`, `cart.blade.php`, `checkout.blade.php`, `catalog/index.blade.php`, `components/products/deal-card.blade.php` |
| `original_price` | int (pesos) | `380` | `components/products/deal-card.blade.php` (flash deals) |
| `availability` | string | `'In Stock'` | `products/show.blade.php` |
| `qty_sold` | string | `'500 Sold'` | `products/show.blade.php` |
| `posted_date` | string | `'October 18, 2026'` | `products/show.blade.php` |
| `date` | string | `'2026-10-01'` | `products/index.blade.php` |
| `image` | string (path) | `'/images/productList/product-card/buds.jpg'` | `products/index.blade.php`, `products/show.blade.php`, `cart.blade.php`, `checkout.blade.php`, `components/landing/flash-deals.blade.php` |
| `thumbnails` | array<string> | `['Thumb 1', ...]` | `products/show.blade.php` |
| `condition` | string | `'Good'` | `catalog/index.blade.php`, `components/products/listing-card.blade.php` |
| `seller` | string (seller name) | `'Daniel Nacionales'` | `products/index.blade.php`, `products/show.blade.php`, `cart.blade.php`, `checkout.blade.php`, `catalog/index.blade.php`, `components/products/deal-card.blade.php` |
| `seller_title` | string | `'College of Computer Studies'` | `products/show.blade.php` |
| `seller_reviews` | int | `12` | `products/show.blade.php` |
| `slug` | string | `'anatomy-textbook'` | `components/landing/flash-deals.blade.php` |
| `discount` | int (percent) | `34` | `components/products/deal-card.blade.php` (derived, view-side ok) |
| `ends_ms` | int (ms timestamp) | `...` | `components/products/deal-card.blade.php` |
| `initial` | string (HH:MM:SS) | `'02:14:36'` | `components/products/deal-card.blade.php` |
| `secs` | int (seconds) | `8076` | `components/landing/flash-deals.blade.php` (dummy input; backend should provide `ends_at` instead) |

## ProductImage

Views only reference a single `image` path string per product plus a
`thumbnails` array of labels. No dedicated image entity is used in views yet
(image storage is pending a team decision).

| Field | Type | Example | Used in |
|---|---|---|---|
| `image` (path) | string | `'/images/.../buds.jpg'` | `products/show.blade.php`, `cart.blade.php`, etc. |
| `thumbnails` | array<string> | `['Thumb 1', ...]` | `products/show.blade.php` |

## Seller (public summary)

Shown on product detail and cards; only display fields are used.

| Field | Type | Example | Used in |
|---|---|---|---|
| `name` | string | `'Daniel Nacionales'` | `products/show.blade.php`, `products/index.blade.php`, `cart.blade.php`, `checkout.blade.php`, `catalog/index.blade.php` |
| `title` (college/department) | string | `'College of Computer Studies'` | `products/show.blade.php` |
| `reviews` (count) | int | `12` | `products/show.blade.php` |

## User (profile)

| Field | Type | Example | Used in |
|---|---|---|---|
| `name` | string | `'Monching Rivera'` | `profile/edit.blade.php` |
| `email` | string | `'monching@gordoncollege.edu.ph'` | `profile/edit.blade.php` (via `User`) |
| `bio` | string (nullable) | `'ako si kapenimon...'` | `profile/edit.blade.php` |
| `age` | int | `19` | `profile/edit.blade.php` (hardcoded in view, placeholder) |
| `role`/status label | string | `'Student'` | `profile/edit.blade.php` (hardcoded in view, placeholder) |
| `avatar` (URL) | string (nullable) | `null` | `profile/edit.blade.php` (client-side preview only) |
| `banner_color` | string (nullable) | `null` | `profile/edit.blade.php` (client-side only, TODO persist) |

## CartItem

| Field | Type | Example | Used in |
|---|---|---|---|
| `id` | int | `1` | `cart.blade.php` |
| `name` | string | `'Buds 2 Pro TWS'` | `cart.blade.php` |
| `variation` | string | `'Black'` | `cart.blade.php` |
| `shop` | string | `'Daniel Nacionales'` | `cart.blade.php` |
| `price` | int (pesos) | `120` | `cart.blade.php` |
| `qty` | int | `1` | `cart.blade.php` |
| `stock` | int | `5` | `cart.blade.php` |
| `image` | string (path) | `'/images/.../buds.jpg'` | `cart.blade.php` |
| `url` | string | `'#'` | `cart.blade.php` |

## Order

| Field | Type | Example | Used in |
|---|---|---|---|
| `items` | array of {id,name,variation,price,qty,image} | see CartItem | `checkout.blade.php` |
| `shipping_fee_pickup` | int (pesos) | `0` | `checkout.blade.php` |
| `shipping_fee_courier` | int (pesos) | `20` | `checkout.blade.php` |
| `gc_discount` | int (pesos) | `10` | `checkout.blade.php` |
| `free_shipping_threshold` | int (pesos) | `500` | `checkout.blade.php` (also `cart.blade.php` as `$freeShippingThreshold`) |

## MeetupLocation

| Field | Type | Example | Used in |
|---|---|---|---|
| `name` | string | `'Gordon College-Annex Building Entrance'` | `checkout.blade.php` |
| `address_text` | string | `'Annex Bldg, GC Campus, Olongapo City'` | `checkout.blade.php` |
| `maps_query` | string | `'Gordon College Annex Building Entrance Olongapo City'` | `checkout.blade.php` |

## Category

| Field | Type | Example | Used in |
|---|---|---|---|
| `slug` | string | `'uniforms'` | `components/landing/category-grid.blade.php`, `products/index.blade.php` (via `?category=`) |
| `title` | string | `'School Uniform'` | `components/landing/category-grid.blade.php` |
| `description` | string | `'Official College Unif...'` | `components/landing/category-grid.blade.php` |
| `cta` | string | `'Browse Uniform'` | `components/landing/category-grid.blade.php` |
| `image` | string (path) | `'images/landingPage/category-uniform.jpg'` | `components/landing/category-grid.blade.php` |
| `name` (list filter) | string | `'All'`, `'Electronics'` | `catalog/index.blade.php` |

## Vendor

| Field | Type | Example | Used in |
|---|---|---|---|
| `name` | string | `'Rizal Print and Copy'` | `components/landing/vendor-showcase.blade.php` |
| `type` | string | `'Print shop'` | `components/landing/vendor-showcase.blade.php` |
| `category` | string (key) | `'print'` | `components/landing/vendor-showcase.blade.php` |
| `initials` | string | `'RP'` | `components/landing/vendor-showcase.blade.php` (derived) |
| `meetup code` | string | `'#GC2050'` | `components/landing/vendor-showcase.blade.php` (dummy) |

## Viewer state (product page)

A product page can be in one of three states, determined at render time by the
backend passing `viewer` and the product's `seller_id`:

- `guest`: not logged in. Show "Log in to buy / message seller".
- `buyer`: logged in and `viewer.id !== product.seller_id`. Show "Buy Now", "Add to Cart", "Message Seller".
- `owner`: logged in and `viewer.id === product.seller_id` (ownership, NOT a role
  column). Show "Edit listing" / "Manage" instead of buy actions.

Ownership is a comparison of ids, not a role flag. No `role` column is required
for this check.

## Questions for backend team

1. Image storage: where are product images stored/served from, and what path
   format should views expect (relative `/images/...`, full URL, or asset
   helper)? Pending decision noted in docs/decisions.md #9.
2. Price format: views use integer pesos (`number_format($price)` and
   `number_format($price, 2)` on product detail). Should prices be stored as
   integer cents or decimal pesos? Flagged for confirmation.
3. Soft deletes on products/orders/users?
4. Should `thumbnail` labels come from backend or stay frontend-only?
5. `age` and `role`/status label on profile are currently hardcoded in the view
   ("19 Years Old", "Student") — are these real User fields or computed?
6. Flash deals: views expect `ends_at` (or `secs`); which should backend provide?
7. Cart/checkout: are these session-based or persisted CartItem/Order rows?
8. Vendor `meetup code` (#GC2046..): what does this represent; is it a real field?
9. Seller public summary: is `title` (college/department) a User field or a
   separate Seller profile?
