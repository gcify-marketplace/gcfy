# GCfy Project Technical Logic & Architecture Roadmap
**Last Updated:** 2026-11-09
**Purpose:** This document serves as the primary technical reference for any AI agent accessing the codebase. It defines the behavior, access rules, and architectural patterns of the GCfy Marketplace.

---

## 1. Core Architecture & Tech Stack
- **Framework:** Laravel 13 / Blade / Tailwind CSS v3 / Alpine.js.
- **Root Directory:** `server/`
- **Environment Logic:**
    - `local` environment enables developer tools (e.g., Role Switcher FAB).
    - `production` hides all debug/dev tools.
- **Design System:** Strict adherence to brand tokens in `tailwind.config.js` (`brand`, `brand-light`). Raw hex codes are forbidden in Blade views.

---

## 2. Identity & Access Control (The Role Matrix)
The system operates on a Multi-Role architecture. Access is controlled via Middleware and Session flags.

### 2.1 Role Hierarchy
- **Guest:** Can view Landing, Product Catalog, Public Profiles, and Organization Hubs.
- **Buyer:** All Guest access + Checkout, Cart, and Profile Management.
- **Seller:** All Buyer access + Seller Hub (`/seller/*`), Inventory Management, and Product Listing.
- **Admin/Overseer:** Full system access, including Organization management and user moderation.

### 2.2 Routing & Access Logic
- **Public Routes:** `web.php` (e.g., `/`, `/products`, `/organizations/{slug}`, `/u/{id}`, `/vendor/{id}`).
- **Authenticated Routes:** Wrapped in `auth` middleware.
- **Verified Routes:** Wrapped in `auth` and `verified` middleware (e.g., `/dashboard`, `/checkout`).
- **Role-Specific Routes:** Defined in separate files:
    - `routes/buyer.php`
    - `routes/seller.php`
    - `routes/admin.php`

---

## 3. The "Identity Separation" Logic
There are three distinct "Profile" types that must not be confused:

1.  **Simple User Profile (`/u/{id}`):** Personal identity, basic bio, and account settings.
2.  **Vendor Profile (`/vendor/{id}`):** A public-facing Business Storefront. It displays a Store Logo, Store Rating, a filtered list of that vendor's products, and specific "Seller Contact" cards.
3.  **Organization Hub (`/organizations/{slug}`):** A branded community page for a campus organization. It is an "entity" rather than a "person."

---

## 4. Feature Logic & Complexities

### 4.1 The "Seller Hub" (Vendor Experience)
- **Data:** every page reads MySQL (the mock layer `app/Support/Mock/` was removed on 2026-11-25).
- **Product Listing:** Uses a high-fidelity modal with a multi-step form.
- **Inventory Management:** Implements a "Quantity Stepper" for real-time stock updates.

### 4.2 The Transactional Flow (The "Checkout Path")
- **Entry Points:** `Buy Now` (single item) or `Cart` (multiple items).
- **Validation Layer:** The `checkout.index` page acts as the final validation for:
    - Meet-up location and contact details.
    - Payment mode selection (Cash/GCash).
    - Platform fee application.
- **State Handling:** The checkout page toggles between "Read-Only Summary" (if profile is complete) and "Input Form" (if profile is incomplete).

### 4.3 Authentication & Onboarding
- **Auth Branding:** Uses a custom Alpine.js swipe carousel on mobile (`authSwipe.js`) to switch between the branding panel and the login/register form.
- **Password Reset:** Implements a custom modal with a specific email template for MIS office coordination.

---

## 5. Implementation Rules for Agents
- **No New Packages:** Do not add dependencies to `composer.json` or `package.json`.
- **Frontend Priority:** Prefer Blade/Tailwind/Alpine over complex JS frameworks.
- **Placeholder Policy:** Use `{{-- TODO(manual): ... --}}` and record entries in `docs/frontend-placeholders.md` instead of inventing data.
- **Git Policy:** Do not commit/push unless explicitly requested.

---

## 6. Future Roadmap (The "Hardening" Phase)
- [ ] **Migration:** Implement `banner_color`, `avatar`, and `seller_mode` in the `users` table.
- [x] **Persistence:** Eloquent models for all 40 tables (Jarell's `database/schema/gcfy.sql`).
- [ ] **Role Enforcement:** Transition "Seller Mode" from a session flag to a database-backed role.
- [ ] **Order Lifecycle:** Build the backend logic for Order $\rightarrow$ Payment $\rightarrow$ Delivery $\rightarrow$ Completion.
