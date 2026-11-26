# GCfy TODO(backend) Registry

All TODO(backend) comments found in the frontend, grouped by file. The backend team will implement these; the frontend does not invent DB design.

### app/Http/Controllers/CheckoutController.php (2)

- 26: TODO(backend): validate the remaining fields, save the order and its items
- 28: TODO(backend): the State B inline profile fields (username, phone, email,

### app/Http/Controllers/ProfileController.php (4)

- 71: * TODO(backend): persist $request->input('banner_color') to users.banner_color
- 82: TODO(backend): $user->banner_color = $validated['banner_color']; $user->save();
- 92: * TODO(backend): persist stored path to users.avatar (requires migration + User fillable).
- 102: TODO(backend): $request->user()->avatar = $path; $request->user()->save();

### app/Http/Controllers/VendorController.php (2)

- 37: TODO(backend): replace with real vendor lookup; unknown ids must 404.
- 62: TODO(backend): use the real vendor->user ownership column.

### app/Models/User.php (2)

- 36: * TODO(backend): replace with a real users.role column.
- 48: * TODO(backend): replace with a real vendor -> user ownership column.

### app/Repositories/OrganizationRepository.php (1)

- 5: TODO(backend): replace this implementation with Eloquent models.

### app/Support/Mock/MockOrder.php (3)

- 11: TODO(backend): replace with the real selected cart items or the single Buy Now item.
- 52: TODO(backend): derive from the real user's saved fields (later: auth()->user()).
- 64: TODO(backend): derive from the real user's saved fields.

### app/Support/Mock/MockSellerListings.php (1)

- 60: TODO(backend): replace with real listing image paths when images exist.

### config/support.php (1)

- 3: TODO(backend): replace with DB-backed data.

### resources/js/alpine/miniCart.js (1)

- 41: TODO(backend): POST to remove the line; server must authorize the owner.

### resources/js/alpine/notifications.js (3)

- 19: TODO(backend): POST mark-as-read; the server must authorize the owner of the inbox.
- 25: TODO(backend): POST mark-all-as-read for auth()->user().
- 30: TODO(backend): DELETE the notification; only the owner may dismiss it.

### resources/views/cart/index.blade.php (4)

- 65: TODO(backend): PUT the new quantity per line; server validates stock + ownership.
- 80: TODO(backend): validate codes server-side; never trust the client rate.
- 218: TODO(backend): checkout flow is undecided. Link is a stub; server must count only selected lines and reject owned items.
- 262: TODO(backend): checkout flow undecided; this is a stub link.

### resources/views/components/cart/cart-item.blade.php (1)

- 5: TODO(backend): server-side stock checks; sellers cannot add their own listing; removing/qty changes must be authorize...

### resources/views/components/cart/mini-cart.blade.php (1)

- 5: TODO(backend): load the real cart for auth()->user(); reject guests; keep

### resources/views/components/cart/suggestion-card.blade.php (1)

- 33: TODO(backend): send a real add-to-cart request; currently a local stub.

### resources/views/components/chat/inbox.blade.php (2)

- 16: TODO(backend): persist messages and blocking; the current behavior is demo-only.
- 166: TODO(backend): persist messages; sending is local-only for the scaffold.

### resources/views/components/landing/brand-banner.blade.php (1)

- 78: TODO(backend): wire to real vendor onboarding route when it exists

### resources/views/components/landing/vendor-showcase.blade.php (3)

- 103: TODO(backend): href should point to the vendor profile route once it exists
- 144: TODO(backend): #GC IDs are demo order numbers; replace with real meetup data.
- 162: TODO(backend): partner link target. ROLE: public for now.

### resources/views/components/layout/notifications.blade.php (2)

- 6: TODO(backend): load the real inbox for auth()->user(); server must own the
- 97: TODO(backend): notifications are static mock data; direct hrefs below point at existing pages.

### resources/views/components/layouts/vendor.blade.php (2)

- 7: TODO(backend): enforce a real vendor-ownership gate in middleware. Hiding
- 55: TODO(backend): bind to the vendor's real verification status.

### resources/views/components/products/cta-buyer.blade.php (2)

- 1: TODO(backend): server must reject add-to-cart from the listing owner and from guests. This is render-only; hiding the...
- 35: TODO(backend): wire message/add-to-cart/buy-now to real endpoints.

### resources/views/components/products/cta-guest.blade.php (1)

- 1: TODO(backend): honor ?redirect= on the login route so guests return to this page after signing in.

### resources/views/components/products/cta-owner.blade.php (1)

- 1: TODO(backend): edit/mark-as-sold/delete still need routes, controller logic, and server-side role + ownership authori...

### resources/views/components/products/deal-card.blade.php (1)

- 4: TODO(backend): link to the listing page

### resources/views/components/products/listing-form-modal.blade.php (2)

- 310: TODO(backend): POST to the listing create/update endpoint with server-side
- 474: TODO(backend): persist the chosen meet-up address with the listing. Live map is a Google Maps embed (no API key).

### resources/views/components/products/reviews.blade.php (3)

- 1: Reviews and Ratings. TODO(backend): reviews and the average/breakdown must come from the database; one review per buy...
- 33: TODO(backend): save the review, enforce one review per buyer per product, and compute the average + breakdown on the ...
- 113: TODO(backend): save the review; enforce one review per buyer per product; compute average + breakdown server-side.

### resources/views/components/seller/pagination.blade.php (1)

- 13: TODO(backend): replace the static footer with real links once the backend paginates.

### resources/views/components/support/article-card.blade.php (1)

- 26: TODO(backend): link to real article route

### resources/views/components/ui/confirm-dialog.blade.php (1)

- 5: TODO(backend): confirmation is a stub. The real action still needs a route,

### resources/views/components/vendor/store-status.blade.php (1)

- 34: TODO(backend): bind this to the actual vendor status column

### resources/views/layouts/seller.blade.php (2)

- 7: TODO(backend): enforce a real seller-mode flag in middleware. Hiding markup
- 30: TODO(backend): real per-user notification inbox; dot count swaps with the mock layer.

### resources/views/products/show.blade.php (1)

- 13: TODO(backend): decide via the real vendor role flag on the seller, not a hard-coded id list.

### resources/views/seller/inventory.blade.php (1)

- 108: TODO(backend): quantity changes are local-only stubs; PUT per line once the endpoint exists.

### resources/views/seller/orders.blade.php (1)

- 114: TODO(backend): wire these actions to real order routes; local stubs below.

### resources/views/seller/payout.blade.php (1)

- 156: TODO(backend): POST the payout request; local-only for the scaffold.

### resources/views/seller/products.blade.php (1)

- 124: TODO(backend): wire edit to the real update endpoint; archive is a stub confirmed via dialog.

### resources/views/seller/promotions.blade.php (1)

- 191: TODO(backend): POST the promotion to the real endpoint; local-only for the scaffold.

### resources/views/seller/reviews.blade.php (1)

- 127: TODO(backend): POST the reply to the reviews endpoint; local-only for the scaffold.

### resources/views/seller/settings.blade.php (1)

- 19: TODO(backend): PATCH the seller profile and payment methods; local-only for the scaffold.

### resources/views/vendor/inventory.blade.php (2)

- 239: TODO(backend): parse the uploaded CSV/XLSX and apply bulk stock updates.
- 294: TODO(backend): parse the uploaded CSV/XLSX and apply bulk stock updates.

### resources/views/vendor/payouts.blade.php (1)

- 24: TODO(backend): replace the dummy balances/history with the vendor ledger and persist requests.

### resources/views/vendor/products.blade.php (2)

- 84: TODO(backend): POST new products / PUT updates to the real endpoint; local-only for the scaffold.
- 287: TODO(backend): real image upload + storage.

### resources/views/vendor/show.blade.php (3)

- 191: TODO(backend): point to the vendor's own product listing route when it exists.
- 248: TODO(backend): create a report record for moderators.
- 266: TODO(backend): one rating per buyer per vendor; recompute average server-side.

### resources/views/vendor/store-settings.blade.php (1)

- 75: TODO(backend): PATCH the store profile, branding uploads, and e-wallet list.

### resources/views/vendor/user-settings.blade.php (1)

- 55: TODO(backend): submit name/email to the existing Breeze profile.update route and

### routes/seller.php (1)

- 12: TODO(backend): add a real seller_mode flag to the account and enforce it in middleware.

### routes/web.php (2)

- 52: TODO(backend): add a real vendor-ownership gate in middleware.
- 74: TODO(backend): persist values to users.banner_color / users.avatar (needs migrations).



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

## Support chatbot (GC Campus Helpbot)

**Live (backend, 2026-11-25).** The widget on Customer Support and Help Center posts to the
server; guests and signed-in users get the same bot.

### Request

`POST /support/helpbot` (`HelpbotController`, CSRF token required, `throttle:10,1`)

| Field | Type | Required | Notes |
|---|---|---|---|
| `message` | string | yes | Trimmed user text, max 300 characters (422 otherwise). |
| `conversation_id` | string | no | The widget makes a new random id on load and on "Start over". The server keeps the last 6 turns of that conversation in the session, so the browser never resends history. |

### Response

| Field | Type | Notes |
|---|---|---|
| `reply` | string | Plain text (markdown removed); render with `x-text`. |
| `handoff` | bool | True when a person should take over (account, refund, scam, safety, unknown). |
| `actions` | array<{label, href}> | Relative links: Contact Us on hand-off, otherwise up to 2 Help Center articles. |

429 = too many messages (the widget shows "wait a minute"); any other error keeps the
conversation and shows Try again.

### How the answer is chosen (`app/Services/Support/HelpbotService.php`)

1. Refund / scam / fraud / safety / delete-account words: fixed hand-off to Contact Us (no AI).
2. A FAQ question (`config('support.faqs')`) clicked or typed exactly: the FAQ answer (no AI).
3. Anything else: an AI model (`AiChatClient`, OpenAI-compatible APIs), with a system prompt that
   lists how GC Marketplace really works (school email, vendor approval, cash or GCash, meet-ups,
   order statuses, seller hub). The provider is **Google Gemini** (`AI_PROVIDERS="gemini"`,
   the default). More providers can be listed and are tried in order, each with its own `*_API_KEY`, `*_URL`, `*_MODELS` and `*_REASONING_EFFORT`
   in `.env`; a provider without a key is skipped. So when one free tier is used up or refuses, the
   next answers. Gemini: `gemini-3.5-flash,gemini-flash-latest`, thinking `none`. OpenRouter: free
   models, fallback done by OpenRouter itself.
4. AI off (no key) or failing: the old keyword matcher (FAQ, related articles, fallback).

Privacy: only the message text and the earlier turns go to the AI provider, never the user's
name, email or id. Message text is not logged. The API key is only in `.env` on the server.
Check the setup with `php artisan gcfy:helpbot-test "your question"`.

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


## Notifications bell

`components/layout/notifications.blade.php` reads `NotificationService::inbox(auth()->user())`
(table `notifications`, newest 15): `{id, title, message, href, time ("10m", "2h", "3d"), read}`.
Actions (logged in, CSRF, JSON; someone else's notification = 404):

| Action | Route |
|---|---|
| Mark one read (on click) | `POST /notifications/{id}/read` |
| Mark all read | `POST /notifications/read-all` |
| Dismiss | `DELETE /notifications/{id}` |

New rows are created by `NotificationService` when an order is placed (to the seller), confirmed /
completed / cancelled (to the other side) and when a review is posted (to the seller).
