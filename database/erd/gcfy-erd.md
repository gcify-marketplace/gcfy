# GCfy Marketplace — Entity-Relationship Diagram (ERD)

> **Authoritative Source:** `database/schema/gcfy.sql` + `server/database/migrations/*.php`  
> **Schema Summary:** **40 application tables** · **63 foreign keys** · **6 logical domains** · **3NF normalized**  
> **Referential Integrity:** All 63 foreign keys enforce `ON UPDATE CASCADE ON DELETE RESTRICT` (MySQL 8 / TiDB Cloud).  
> **Draw.io Source:** `database/erd/gcfy_erd.drawio` (synced with `docs/gcfy_erd.drawio`) — open in [app.diagrams.net](https://app.diagrams.net) to export PNG/PDF for slides and reports.

---

## 1. Domain Overview

| # | Domain | Tables | Count |
|---|---|---|---:|
| 1 | **Users & Academic Identity** | `campuses`, `campus_safe_zones`, `colleges`, `departments`, `users`, `user_preferences`, `user_blocks` | 7 |
| 2 | **Stores, Vendors & Organizations** | `stores`, `vendor_types`, `vendor_profiles`, `store_contacts`, `store_images`, `organizations`, `organization_events`, `college_services` | 8 |
| 3 | **Catalog & Listings** | `categories`, `products`, `product_images`, `tags`, `product_tags`, `wishlist_items` | 6 |
| 4 | **Cart, Orders & Fulfillment** | `carts`, `cart_items`, `orders`, `order_items`, `meetup_details`, `order_returns`, `promotions`, `promotion_products`, `vouchers`, `voucher_redemptions` | 10 |
| 5 | **Finance & Reviews** | `payment_methods`, `payout_requests`, `store_transactions`, `reviews` | 4 |
| 6 | **Messaging, Notifications & Support** | `conversations`, `messages`, `notifications`, `store_reports`, `support_tickets` | 5 |
| | **Total** | | **40** |

> *Note: Laravel framework tables (`sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`) are managed separately by Laravel and excluded from the domain ERD.*

---

## 2. Complete System ERD (All 40 Tables & 63 Relationships)

```mermaid
erDiagram
    campuses {
        int campus_id PK
        varchar(50) name UK
    }
    colleges {
        int college_id PK
        varchar(10) code UK
    }
    departments {
        int department_id PK
        int college_id FK
    }
    vendor_types {
        int vendor_type_id PK
        varchar(100) name UK
    }
    categories {
        int category_id PK
        int parent_id FK
        varchar(100) name UK
    }
    campus_safe_zones {
        int safe_zone_id PK
        int campus_id FK
    }
    users {
        int user_id PK
        varchar(190) email UK
        varchar(60) username UK
        varchar(50) student_id_number UK
        int campus_id FK
        int department_id FK
    }
    stores {
        int store_id PK
        int owner_user_id FK,UK
        int default_meetup_zone_id FK
    }
    vendor_profiles {
        int store_id PK,FK
        int vendor_type_id FK
    }
    products {
        int product_id PK
        int store_id FK
        int category_id FK
        int meetup_zone_id FK
    }
    product_images {
        int image_id PK
        int product_id FK
    }
    carts {
        int cart_id PK
        int user_id FK,UK
    }
    cart_items {
        int cart_item_id PK
        int cart_id FK
        int product_id FK
    }
    orders {
        int order_id PK
        varchar(40) order_number UK
        int buyer_id FK
        int store_id FK
    }
    order_items {
        int order_item_id PK
        int order_id FK
        int product_id FK
    }
    meetup_details {
        int order_id PK,FK
        int safe_zone_id FK
    }
    reviews {
        int review_id PK
        int order_id FK
        int reviewer_id FK
        int store_id FK
        int product_id FK
    }
    store_transactions {
        int transaction_id PK
        int store_id FK
        int order_id FK
    }
    tags {
        int tag_id PK
        varchar(60) name UK
    }
    product_tags {
        int product_tag_id PK
        int product_id FK
        int tag_id FK
    }
    wishlist_items {
        int wishlist_item_id PK
        int user_id FK
        int product_id FK
    }
    store_contacts {
        int contact_id PK
        int store_id FK
    }
    store_images {
        int store_image_id PK
        int store_id FK
    }
    payment_methods {
        int payment_method_id PK
        int store_id FK
    }
    payout_requests {
        int payout_id PK
        int payment_method_id FK
        int processed_by FK
    }
    promotions {
        int promotion_id PK
        int store_id FK
    }
    promotion_products {
        int promotion_product_id PK
        int promotion_id FK
        int product_id FK
    }
    vouchers {
        int voucher_id PK
        int store_id FK
        varchar(30) code UK
    }
    voucher_redemptions {
        int redemption_id PK
        int voucher_id FK
        int order_id FK,UK
    }
    conversations {
        int conversation_id PK
        int buyer_id FK
        int store_id FK
        int product_id FK
    }
    messages {
        int message_id PK
        int conversation_id FK
        int sender_id FK
    }
    user_blocks {
        int block_id PK
        int blocker_id FK
        int blocked_id FK
    }
    notifications {
        int notification_id PK
        int user_id FK
    }
    user_preferences {
        int user_id PK,FK
    }
    store_reports {
        int report_id PK
        int reporter_id FK
        int store_id FK
        int product_id FK
        int resolved_by FK
    }
    support_tickets {
        int ticket_id PK
        int user_id FK
    }
    organizations {
        int organization_id PK
        int college_id FK
        int store_id FK,UK
        varchar(60) slug UK
    }
    organization_events {
        int event_id PK
        int organization_id FK
    }
    college_services {
        int service_id PK
        int college_id FK
    }
    order_returns {
        int return_id PK
        int order_id FK,UK
        int resolved_by FK
    }
    colleges ||--o{ departments : "college_id"
    categories |o--o{ categories : "parent_id"
    campuses ||--o{ campus_safe_zones : "campus_id"
    campuses |o--o{ users : "campus_id"
    departments |o--o{ users : "department_id"
    users ||--o| stores : "owner_user_id"
    campus_safe_zones |o--o{ stores : "default_meetup_zone_id"
    stores ||--o| vendor_profiles : "store_id"
    vendor_types |o--o{ vendor_profiles : "vendor_type_id"
    categories ||--o{ products : "category_id"
    stores ||--o{ products : "store_id"
    campus_safe_zones |o--o{ products : "meetup_zone_id"
    products ||--o{ product_images : "product_id"
    users ||--o| carts : "user_id"
    carts ||--o{ cart_items : "cart_id"
    products ||--o{ cart_items : "product_id"
    users ||--o{ orders : "buyer_id"
    stores ||--o{ orders : "store_id"
    orders ||--o{ order_items : "order_id"
    products ||--o{ order_items : "product_id"
    orders ||--o| meetup_details : "order_id"
    campus_safe_zones |o--o{ meetup_details : "safe_zone_id"
    orders ||--o{ reviews : "order_id"
    products |o--o{ reviews : "product_id"
    users ||--o{ reviews : "reviewer_id"
    stores ||--o{ reviews : "store_id"
    orders |o--o{ store_transactions : "order_id"
    stores ||--o{ store_transactions : "store_id"
    products ||--o{ product_tags : "product_id"
    tags ||--o{ product_tags : "tag_id"
    users ||--o{ wishlist_items : "user_id"
    products ||--o{ wishlist_items : "product_id"
    stores ||--o{ store_contacts : "store_id"
    stores ||--o{ store_images : "store_id"
    stores ||--o{ payment_methods : "store_id"
    payment_methods ||--o{ payout_requests : "payment_method_id"
    users |o--o{ payout_requests : "processed_by"
    stores ||--o{ promotions : "store_id"
    promotions ||--o{ promotion_products : "promotion_id"
    products ||--o{ promotion_products : "product_id"
    stores |o--o{ vouchers : "store_id"
    vouchers ||--o{ voucher_redemptions : "voucher_id"
    orders ||--o| voucher_redemptions : "order_id"
    users ||--o{ conversations : "buyer_id"
    stores ||--o{ conversations : "store_id"
    products |o--o{ conversations : "product_id"
    conversations ||--o{ messages : "conversation_id"
    users ||--o{ messages : "sender_id"
    users ||--o{ user_blocks : "blocker_id"
    users ||--o{ user_blocks : "blocked_id"
    users ||--o{ notifications : "user_id"
    users ||--o| user_preferences : "user_id"
    users ||--o{ store_reports : "reporter_id"
    stores ||--o{ store_reports : "store_id"
    products |o--o{ store_reports : "product_id"
    users |o--o{ store_reports : "resolved_by"
    users |o--o{ support_tickets : "user_id"
    colleges |o--o{ organizations : "college_id"
    stores |o--o| organizations : "store_id"
    organizations ||--o{ organization_events : "organization_id"
    colleges ||--o{ college_services : "college_id"
    orders ||--o| order_returns : "order_id"
    users |o--o{ order_returns : "resolved_by"
```

*(The complete overview above shows PK, FK, and UK columns for legibility. Full column lists for all 40 tables appear in the 6 domain ERDs below.)*

---

## 3. Domain-Grouped ERDs (Full Columns)

### 1. Users & Academic Identity

```mermaid
erDiagram
    campuses {
        int campus_id PK
        varchar(50) name UK
    }
    campus_safe_zones {
        int safe_zone_id PK
        int campus_id FK
        varchar(120) name
        int is_active
    }
    colleges {
        int college_id PK
        varchar(10) code UK
        varchar(150) name
        varchar(500) description
        varchar(255) banner_path
    }
    departments {
        int department_id PK
        int college_id FK
        varchar(150) name
    }
    users {
        int user_id PK
        varchar(80) first_name
        varchar(80) last_name
        varchar(190) email UK
        timestamp email_verified_at
        varchar(255) password
        varchar(100) remember_token
        timestamp created_at
        timestamp updated_at
        varchar(60) username UK
        varchar(50) student_id_number UK
        varchar(30) phone
        varchar(20) user_type
        int year_level
        varchar(500) bio
        varchar(255) profile_photo_path
        int campus_id FK
        int department_id FK
        int is_admin
        varchar(20) status
    }
    user_preferences {
        int user_id PK,FK
        int notify_orders
        int notify_low_stock
        varchar(20) banner_color
    }
    user_blocks {
        int block_id PK
        int blocker_id FK
        int blocked_id FK
        timestamp created_at
    }
    campuses ||--o{ campus_safe_zones : "campus_id"
    colleges ||--o{ departments : "college_id"
    campuses |o--o{ users : "campus_id"
    departments |o--o{ users : "department_id"
    users ||--o| user_preferences : "user_id"
    users ||--o{ user_blocks : "blocker_id"
    users ||--o{ user_blocks : "blocked_id"
```

### 2. Stores, Vendors & Organizations

```mermaid
erDiagram
    stores {
        int store_id PK
        int owner_user_id FK,UK
        varchar(150) store_name
        varchar(500) description
        int default_meetup_zone_id FK
        varchar(20) status
        timestamp created_at
        timestamp updated_at
    }
    vendor_types {
        int vendor_type_id PK
        varchar(100) name UK
    }
    vendor_profiles {
        int store_id PK,FK
        varchar(150) company_name
        varchar(255) business_address
        int vendor_type_id FK
    }
    store_contacts {
        int contact_id PK
        int store_id FK
        varchar(20) contact_type
        varchar(100) label
        varchar(190) value
    }
    store_images {
        int store_image_id PK
        int store_id FK
        varchar(20) image_type
        varchar(255) path
        int sort_order
    }
    organizations {
        int organization_id PK
        int college_id FK
        int store_id FK,UK
        varchar(60) slug UK
        varchar(100) short_name
        varchar(255) full_name
        varchar(1000) description
        varchar(255) cover_image
        varchar(150) adviser_name
        varchar(150) members_note
        varchar(255) cover_path
    }
    organization_events {
        int event_id PK
        int organization_id FK
        varchar(150) name
        date event_date
        varchar(500) description
        varchar(255) thumbnail_path
    }
    college_services {
        int service_id PK
        int college_id FK
        varchar(100) name
    }
    campus_safe_zones {
        int safe_zone_id PK
    }
    colleges {
        int college_id PK
    }
    users {
        int user_id PK
    }
    users ||--o| stores : "owner_user_id"
    campus_safe_zones |o--o{ stores : "default_meetup_zone_id"
    stores ||--o| vendor_profiles : "store_id"
    vendor_types |o--o{ vendor_profiles : "vendor_type_id"
    stores ||--o{ store_contacts : "store_id"
    stores ||--o{ store_images : "store_id"
    colleges |o--o{ organizations : "college_id"
    stores |o--o| organizations : "store_id"
    organizations ||--o{ organization_events : "organization_id"
    colleges ||--o{ college_services : "college_id"
```

### 3. Catalog & Listings

```mermaid
erDiagram
    categories {
        int category_id PK
        int parent_id FK
        varchar(100) name UK
        varchar(20) kind
    }
    products {
        int product_id PK
        int store_id FK
        int category_id FK
        varchar(200) name
        varchar(500) description
        decimal(10_2) price
        varchar(20) product_type
        int stock_count
        int low_stock_threshold
        varchar(20) trade_mode
        varchar(20) item_condition
        varchar(50) course_code_tag
        varchar(20) campus_availability
        int meetup_zone_id FK
        decimal(10_2) security_deposit_amount
        varchar(20) status
        timestamp posted_at
        timestamp updated_at
    }
    product_images {
        int image_id PK
        int product_id FK
        varchar(255) path
        int is_primary
        int sort_order
    }
    tags {
        int tag_id PK
        varchar(60) name UK
    }
    product_tags {
        int product_tag_id PK
        int product_id FK
        int tag_id FK
        int is_main
    }
    wishlist_items {
        int wishlist_item_id PK
        int user_id FK
        int product_id FK
        timestamp saved_at
    }
    campus_safe_zones {
        int safe_zone_id PK
    }
    stores {
        int store_id PK
    }
    users {
        int user_id PK
    }
    categories |o--o{ categories : "parent_id"
    categories ||--o{ products : "category_id"
    stores ||--o{ products : "store_id"
    campus_safe_zones |o--o{ products : "meetup_zone_id"
    products ||--o{ product_images : "product_id"
    products ||--o{ product_tags : "product_id"
    tags ||--o{ product_tags : "tag_id"
    users ||--o{ wishlist_items : "user_id"
    products ||--o{ wishlist_items : "product_id"
```

### 4. Cart, Orders & Fulfillment

```mermaid
erDiagram
    carts {
        int cart_id PK
        int user_id FK,UK
        timestamp updated_at
    }
    cart_items {
        int cart_item_id PK
        int cart_id FK
        int product_id FK
        int quantity
        timestamp added_at
    }
    orders {
        int order_id PK
        varchar(40) order_number UK
        int buyer_id FK
        int store_id FK
        varchar(20) status
        varchar(20) payment_mode
        decimal(10_2) platform_fee_amount
        timestamp placed_at
        timestamp completed_at
    }
    order_items {
        int order_item_id PK
        int order_id FK
        int product_id FK
        int quantity
        decimal(10_2) unit_price
        decimal(10_2) security_deposit_amount
    }
    meetup_details {
        int order_id PK,FK
        varchar(20) premise_type
        int safe_zone_id FK
        varchar(150) street_name
        varchar(100) building_name
        varchar(30) floor_number
        varchar(30) room_number
        int off_campus_ack
        timestamp scheduled_at
        varchar(500) notes
    }
    order_returns {
        int return_id PK
        int order_id FK,UK
        varchar(60) reason
        varchar(500) details
        varchar(20) status
        varchar(255) seller_note
        decimal(10_2) refund_amount
        timestamp requested_at
        int resolved_by FK
        timestamp resolved_at
    }
    promotions {
        int promotion_id PK
        int store_id FK
        varchar(150) name
        varchar(255) description
        decimal(5_2) discount_percent
        timestamp starts_at
        timestamp ends_at
        timestamp created_at
    }
    promotion_products {
        int promotion_product_id PK
        int promotion_id FK
        int product_id FK
    }
    vouchers {
        int voucher_id PK
        int store_id FK
        varchar(30) code UK
        varchar(150) title
        varchar(20) discount_type
        decimal(10_2) discount_value
        decimal(10_2) min_purchase
        int usage_limit
        timestamp starts_at
        timestamp ends_at
        timestamp created_at
    }
    voucher_redemptions {
        int redemption_id PK
        int voucher_id FK
        int order_id FK,UK
        decimal(10_2) discount_amount
        timestamp redeemed_at
    }
    campus_safe_zones {
        int safe_zone_id PK
    }
    products {
        int product_id PK
    }
    stores {
        int store_id PK
    }
    users {
        int user_id PK
    }
    users ||--o| carts : "user_id"
    carts ||--o{ cart_items : "cart_id"
    products ||--o{ cart_items : "product_id"
    users ||--o{ orders : "buyer_id"
    stores ||--o{ orders : "store_id"
    orders ||--o{ order_items : "order_id"
    products ||--o{ order_items : "product_id"
    orders ||--o| meetup_details : "order_id"
    campus_safe_zones |o--o{ meetup_details : "safe_zone_id"
    orders ||--o| order_returns : "order_id"
    users |o--o{ order_returns : "resolved_by"
    stores ||--o{ promotions : "store_id"
    promotions ||--o{ promotion_products : "promotion_id"
    products ||--o{ promotion_products : "product_id"
    stores |o--o{ vouchers : "store_id"
    vouchers ||--o{ voucher_redemptions : "voucher_id"
    orders ||--o| voucher_redemptions : "order_id"
```

### 5. Finance & Reviews

```mermaid
erDiagram
    payment_methods {
        int payment_method_id PK
        int store_id FK
        varchar(20) provider
        varchar(150) account_name
        varchar(50) account_number
        int is_default
        timestamp created_at
    }
    payout_requests {
        int payout_id PK
        int payment_method_id FK
        decimal(10_2) amount
        varchar(255) note
        varchar(20) status
        timestamp requested_at
        int processed_by FK
        timestamp processed_at
    }
    store_transactions {
        int transaction_id PK
        int store_id FK
        varchar(20) type
        int order_id FK
        varchar(255) description
        decimal(10_2) amount
        timestamp transacted_at
    }
    reviews {
        int review_id PK
        int order_id FK
        int reviewer_id FK
        int store_id FK
        int product_id FK
        int rating
        varchar(500) comment
        varchar(500) seller_reply
        timestamp seller_replied_at
        timestamp created_at
    }
    orders {
        int order_id PK
    }
    products {
        int product_id PK
    }
    stores {
        int store_id PK
    }
    users {
        int user_id PK
    }
    stores ||--o{ payment_methods : "store_id"
    payment_methods ||--o{ payout_requests : "payment_method_id"
    users |o--o{ payout_requests : "processed_by"
    orders |o--o{ store_transactions : "order_id"
    stores ||--o{ store_transactions : "store_id"
    orders ||--o{ reviews : "order_id"
    products |o--o{ reviews : "product_id"
    users ||--o{ reviews : "reviewer_id"
    stores ||--o{ reviews : "store_id"
```

### 6. Messaging, Notifications & Support

```mermaid
erDiagram
    conversations {
        int conversation_id PK
        int buyer_id FK
        int store_id FK
        int product_id FK
        timestamp created_at
    }
    messages {
        int message_id PK
        int conversation_id FK
        int sender_id FK
        varchar(1000) body
        timestamp sent_at
        timestamp read_at
    }
    notifications {
        int notification_id PK
        int user_id FK
        varchar(30) type
        varchar(150) title
        varchar(255) message
        varchar(255) link_url
        int is_read
        timestamp archived_at
        timestamp created_at
    }
    store_reports {
        int report_id PK
        int reporter_id FK
        int store_id FK
        int product_id FK
        varchar(60) reason
        varchar(500) details
        varchar(20) status
        timestamp created_at
        int resolved_by FK
        timestamp resolved_at
    }
    support_tickets {
        int ticket_id PK
        int user_id FK
        varchar(160) name
        varchar(190) email
        varchar(20) sender_role
        varchar(150) subject
        varchar(2000) message
        varchar(20) status
        text admin_reply
        timestamp replied_at
        timestamp created_at
    }
    products {
        int product_id PK
    }
    stores {
        int store_id PK
    }
    users {
        int user_id PK
    }
    users ||--o{ conversations : "buyer_id"
    stores ||--o{ conversations : "store_id"
    products |o--o{ conversations : "product_id"
    conversations ||--o{ messages : "conversation_id"
    users ||--o{ messages : "sender_id"
    users ||--o{ notifications : "user_id"
    users ||--o{ store_reports : "reporter_id"
    stores ||--o{ store_reports : "store_id"
    products |o--o{ store_reports : "product_id"
    users |o--o{ store_reports : "resolved_by"
    users |o--o{ support_tickets : "user_id"
```

---

## 4. Complete Relationships & Cardinality Reference (63 Foreign Keys)

| # | Child Table.Column (FK) | Parent Table.Column (PK) | Constraint Name | Cardinality | Nullable | Integrity Rule |
|---:|---|---|---|---|---|---|
| 1 | `departments.college_id` | `colleges.college_id` | `fk_departments_college` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 2 | `categories.parent_id` | `categories.category_id` | `fk_categories_parent` | 1:M (self) | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 3 | `campus_safe_zones.campus_id` | `campuses.campus_id` | `fk_zone_campus` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 4 | `users.campus_id` | `campuses.campus_id` | `fk_users_campus` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 5 | `users.department_id` | `departments.department_id` | `fk_users_department` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 6 | `stores.owner_user_id` | `users.user_id` | `fk_stores_owner` | 1:1 | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 7 | `stores.default_meetup_zone_id` | `campus_safe_zones.safe_zone_id` | `fk_stores_zone` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 8 | `vendor_profiles.store_id` | `stores.store_id` | `fk_vp_store` | 1:1 | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 9 | `vendor_profiles.vendor_type_id` | `vendor_types.vendor_type_id` | `fk_vp_type` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 10 | `products.category_id` | `categories.category_id` | `fk_products_category` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 11 | `products.store_id` | `stores.store_id` | `fk_products_store` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 12 | `products.meetup_zone_id` | `campus_safe_zones.safe_zone_id` | `fk_products_zone` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 13 | `product_images.product_id` | `products.product_id` | `fk_pi_product` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 14 | `carts.user_id` | `users.user_id` | `fk_carts_user` | 1:1 | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 15 | `cart_items.cart_id` | `carts.cart_id` | `fk_ci_cart` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 16 | `cart_items.product_id` | `products.product_id` | `fk_ci_product` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 17 | `orders.buyer_id` | `users.user_id` | `fk_orders_buyer` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 18 | `orders.store_id` | `stores.store_id` | `fk_orders_store` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 19 | `order_items.order_id` | `orders.order_id` | `fk_oi_order` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 20 | `order_items.product_id` | `products.product_id` | `fk_oi_product` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 21 | `meetup_details.order_id` | `orders.order_id` | `fk_md_order` | 1:1 | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 22 | `meetup_details.safe_zone_id` | `campus_safe_zones.safe_zone_id` | `fk_md_zone` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 23 | `reviews.order_id` | `orders.order_id` | `fk_reviews_order` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 24 | `reviews.product_id` | `products.product_id` | `fk_reviews_product` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 25 | `reviews.reviewer_id` | `users.user_id` | `fk_reviews_reviewer` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 26 | `reviews.store_id` | `stores.store_id` | `fk_reviews_store` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 27 | `store_transactions.order_id` | `orders.order_id` | `fk_st_order` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 28 | `store_transactions.store_id` | `stores.store_id` | `fk_st_store` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 29 | `product_tags.product_id` | `products.product_id` | `fk_pt_product` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 30 | `product_tags.tag_id` | `tags.tag_id` | `fk_pt_tag` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 31 | `wishlist_items.user_id` | `users.user_id` | `fk_wi_user` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 32 | `wishlist_items.product_id` | `products.product_id` | `fk_wi_product` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 33 | `store_contacts.store_id` | `stores.store_id` | `fk_sc_store` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 34 | `store_images.store_id` | `stores.store_id` | `fk_si_store` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 35 | `payment_methods.store_id` | `stores.store_id` | `fk_pm_store` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 36 | `payout_requests.payment_method_id` | `payment_methods.payment_method_id` | `fk_pr_method` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 37 | `payout_requests.processed_by` | `users.user_id` | `fk_pr_admin` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 38 | `promotions.store_id` | `stores.store_id` | `fk_promo_store` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 39 | `promotion_products.promotion_id` | `promotions.promotion_id` | `fk_pp_promotion` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 40 | `promotion_products.product_id` | `products.product_id` | `fk_pp_product` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 41 | `vouchers.store_id` | `stores.store_id` | `fk_voucher_store` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 42 | `voucher_redemptions.voucher_id` | `vouchers.voucher_id` | `fk_vr_voucher` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 43 | `voucher_redemptions.order_id` | `orders.order_id` | `fk_vr_order` | 1:1 | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 44 | `conversations.buyer_id` | `users.user_id` | `fk_conv_buyer` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 45 | `conversations.store_id` | `stores.store_id` | `fk_conv_store` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 46 | `conversations.product_id` | `products.product_id` | `fk_conv_product` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 47 | `messages.conversation_id` | `conversations.conversation_id` | `fk_msg_conversation` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 48 | `messages.sender_id` | `users.user_id` | `fk_msg_sender` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 49 | `user_blocks.blocker_id` | `users.user_id` | `fk_ub_blocker` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 50 | `user_blocks.blocked_id` | `users.user_id` | `fk_ub_blocked` | M:N (junction) | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 51 | `notifications.user_id` | `users.user_id` | `fk_notif_user` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 52 | `user_preferences.user_id` | `users.user_id` | `fk_up_user` | 1:1 | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 53 | `store_reports.reporter_id` | `users.user_id` | `fk_sr_reporter` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 54 | `store_reports.store_id` | `stores.store_id` | `fk_sr_store` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 55 | `store_reports.product_id` | `products.product_id` | `fk_sr_product` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 56 | `store_reports.resolved_by` | `users.user_id` | `fk_sr_resolver` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 57 | `support_tickets.user_id` | `users.user_id` | `fk_ticket_user` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 58 | `organizations.college_id` | `colleges.college_id` | `fk_org_college` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 59 | `organizations.store_id` | `stores.store_id` | `fk_org_store` | 1:1 | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 60 | `organization_events.organization_id` | `organizations.organization_id` | `fk_oe_org` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 61 | `college_services.college_id` | `colleges.college_id` | `fk_cs_college` | 1:M | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 62 | `order_returns.order_id` | `orders.order_id` | `fk_ret_order` | 1:1 | NOT NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |
| 63 | `order_returns.resolved_by` | `users.user_id` | `fk_ret_resolver` | 1:M | NULL | `ON UPDATE CASCADE / ON DELETE RESTRICT` |

---

## 5. Normalization & Design Decisions (DBMS Defense Summary)

### First Normal Form (1NF) — Atomic Values, No Repeating Groups
- **Product images** are stored as rows in `product_images` rather than `image1, image2, image3` columns on `products`.
- **Product tags**, **store contacts** (Facebook, Instagram, phone, email), and **store images** (logo, banner, showcase) are normalized into child tables (`tags` + `product_tags`, `store_contacts`, `store_images`).

### Second Normal Form (2NF) — No Partial Dependencies
- Every many-to-many relationship is resolved through a dedicated junction table (`cart_items`, `order_items`, `product_tags`, `wishlist_items`, `promotion_products`, `user_blocks`).
- Attributes on junction tables depend strictly on the relationship pair — e.g. `order_items.quantity`, `order_items.unit_price`, and `cart_items.quantity`.

### Third Normal Form (3NF) — No Transitive Dependencies or Derived Totals
- **Derived values are computed at query time, never stored:**
  - Order totals: `SUM(order_items.quantity * order_items.unit_price)`
  - Seller/store balances: `SUM(store_transactions.amount)`
  - Voucher usage count: `COUNT(voucher_redemptions)`
  - Promotion status (`scheduled` / `active` / `expired`): derived from `starts_at` and `ends_at`
  - Unread chat count: `messages.read_at IS NULL`
- **`payout_requests` omits `store_id`** because the store is transitively reachable via `payment_methods.store_id`.
- **`college_services` belongs to `colleges`** rather than being repeated across every `organizations` row.

### Intentional Historical Snapshots & Practical Shortcuts
- **`order_items.unit_price`**, **`voucher_redemptions.discount_amount`**, and **`order_returns.refund_amount`** are intentional checkout/refund snapshots so historical financial records never change if a seller later edits a product's price.
- **`support_tickets.name` and `email`** are retained because unauthenticated guests (`user_id IS NULL`) and suspended users can submit support tickets; `admin_reply` and `replied_at` store the admin's in-app response.
- **`notifications.archived_at`** supports soft-archiving notifications without hard-deleting history.
- **`reviews.store_id`** is an intentional indexing shortcut for fast store rating aggregation (`AdminReports::r2`) alongside `order_id`.
- **Append-only ledger (`store_transactions`)**: completed sales, platform fees, payouts, refunds (`refund`), and fee reversals (`fee_reversal`) are recorded as immutable ledger entries inside `DB::transaction()` blocks for ACID compliance.
