# GCfy Marketplace: Comprehensive Entity-Relationship Diagram (ERD)

**Project:** GCfy (Gordon College Marketplace)  
**Subject:** Fundamentals of Database Systems  
**Database Name:** `gcfy`  
**Total Entities (Tables):** 39  
**Total Referential Relationships (Foreign Keys):** 61  
**Constraint Standard:** `ON UPDATE CASCADE ON DELETE RESTRICT`

---

## 1. Executive Summary & Design Principles

The GCfy database architecture is normalized to **Third Normal Form (3NF)** while respecting rigorous relational database constraints required for academic rigor and enterprise reliability:

1. **Explicit Table-Named Primary Keys:** Every table uses `x_id INT AUTO_INCREMENT PRIMARY KEY` (e.g. `user_id`, `product_id`), avoiding ambiguous generic `id` fields.
2. **Explicit Foreign Key Matching:** Child foreign keys strictly mirror their parent's primary key name (e.g., `orders.store_id` $\rightarrow$ `stores.store_id`), except where semantic role differentiation is required (e.g., `orders.buyer_id` $\rightarrow$ `users.user_id`, `payout_requests.processed_by` $\rightarrow$ `users.user_id`).
3. **Referential Integrity Enforcement:** All 61 foreign keys strictly enforce `ON UPDATE CASCADE ON DELETE RESTRICT`. Cascading deletions and nullifications are prohibited to preserve audit trails.
4. **Cardinality Modeling Standards:**
   * **1:M (One-to-Many):** Child table contains an FK column (`NOT NULL` for mandatory parent, `NULL` for optional parent).
   * **1:1 (One-to-One):** Child FK is marked `UNIQUE` (e.g., `stores.owner_user_id`), or the child's Primary Key is itself the Foreign Key (`meetup_details.order_id`, `user_preferences.user_id`).
   * **M:N (Many-to-Many):** Decomposed into two 1:M relationships via associative junction tables (`order_items`, `cart_items`, `product_tags`, `wishlist_items`, `promotion_products`, `user_blocks`).
   * **Unary / Recursive (Self-Reference):** Entity points to its own primary key (`categories.parent_id` $\rightarrow$ `categories.category_id`).

---

## 2. Global System ERD (All 39 Entities & 61 Relationships)

```mermaid
erDiagram
    %% Module 1: Institutional & Identity
    colleges ||--o{ departments : "has"
    campuses ||--o{ campus_safe_zones : "locates"
    campuses ||--o{ users : "enrolls"
    departments ||--o{ users : "belongs_to"
    users ||--|| user_preferences : "configures"
    users ||--o{ user_blocks : "blocks"
    users ||--o{ user_blocks : "blocked_by"

    %% Module 2: Merchant & Finances
    users ||--|| stores : "owns"
    campus_safe_zones ||--o{ stores : "default_meetup"
    stores ||--|| vendor_profiles : "has_profile"
    vendor_types ||--o{ vendor_profiles : "classified_as"
    stores ||--o{ store_contacts : "contacts"
    stores ||--o{ store_images : "showcases"
    stores ||--o{ payment_methods : "payout_methods"
    payment_methods ||--o{ payout_requests : "requests"
    users ||--o{ payout_requests : "approved_by"

    %% Module 3: Catalog & Inventory
    categories ||--o{ categories : "parent_of"
    stores ||--o{ products : "lists"
    categories ||--o{ products : "categorizes"
    campus_safe_zones ||--o{ products : "meetup_zone"
    products ||--o{ product_images : "has_images"
    tags ||--o{ product_tags : "tagged_with"
    products ||--o{ product_tags : "has_tags"
    users ||--o{ wishlist_items : "saves"
    products ||--o{ wishlist_items : "saved_in"
    stores ||--o{ promotions : "offers"
    promotions ||--o{ promotion_products : "applies_to"
    products ||--o{ promotion_products : "promoted"

    %% Module 4: Commerce Engine
    users ||--|| carts : "has_cart"
    carts ||--o{ cart_items : "contains"
    products ||--o{ cart_items : "item_of"
    users ||--o{ orders : "places"
    stores ||--o{ orders : "receives"
    orders ||--o{ order_items : "contains"
    products ||--o{ order_items : "line_item"
    orders ||--|| meetup_details : "schedules"
    campus_safe_zones ||--o{ meetup_details : "takes_place_at"
    orders ||--o{ reviews : "order_reviewed"
    users ||--o{ reviews : "writes"
    stores ||--o{ reviews : "store_reviewed"
    products ||--o{ reviews : "product_reviewed"
    stores ||--o{ store_transactions : "ledgers"
    orders ||--o{ store_transactions : "order_payment"
    stores ||--o{ vouchers : "issues"
    vouchers ||--o{ voucher_redemptions : "redeemed"
    orders ||--|| voucher_redemptions : "applies_voucher"

    %% Module 5: Communication, Moderation & Orgs
    users ||--o{ conversations : "buyer_thread"
    stores ||--o{ conversations : "seller_thread"
    products ||--o{ conversations : "product_inquiry"
    conversations ||--o{ messages : "has_messages"
    users ||--o{ messages : "sent_by"
    users ||--o{ notifications : "notified"
    users ||--o{ store_reports : "reporter"
    stores ||--o{ store_reports : "reported_store"
    products ||--o{ store_reports : "reported_product"
    users ||--o{ store_reports : "resolved_by"
    users ||--o{ support_tickets : "ticket_sender"
    colleges ||--o{ organizations : "houses"
    stores ||--|| organizations : "official_store"
    organizations ||--o{ organization_events : "hosts"
    colleges ||--o{ college_services : "provides"
```

---

## 3. Sub-Domain Module Architecture

### 3.1 Module 1: Institutional Structure & User Identity
Governs campus branches, collegiate departments, physical meetup safe zones, and student/faculty user profiles.

```mermaid
erDiagram
    campuses ||--o{ campus_safe_zones : "contains"
    campuses ||--o{ users : "enrolls"
    colleges ||--o{ departments : "divides_into"
    departments ||--o{ users : "affiliates"
    users ||--|| user_preferences : "configures"
    users ||--o{ user_blocks : "initiates_block"
    users ||--o{ user_blocks : "target_of_block"

    campuses {
        int campus_id PK
        string name UK
    }
    colleges {
        int college_id PK
        string code UK
        string name
    }
    departments {
        int department_id PK
        int college_id FK
        string name
    }
    campus_safe_zones {
        int safe_zone_id PK
        int campus_id FK
        string name
        int is_active
    }
    users {
        int user_id PK
        int campus_id FK
        int department_id FK
        string email UK
        string username UK
        string student_id_number UK
        string user_type
        string status
    }
    user_preferences {
        int user_id PK_FK
        int notify_orders
        int notify_low_stock
        string banner_color
    }
    user_blocks {
        int block_id PK
        int blocker_id FK
        int blocked_id FK
        datetime created_at
    }
```

---

### 3.2 Module 2: Merchant Profiles, Safe Zones & Financials
Models merchant onboarding, vendor certification, contact channels, storefront visuals, and payout disbursement accounts.

```mermaid
erDiagram
    users ||--|| stores : "owns"
    campus_safe_zones ||--o{ stores : "default_meetup"
    stores ||--|| vendor_profiles : "certifies"
    vendor_types ||--o{ vendor_profiles : "categorizes"
    stores ||--o{ store_contacts : "provides"
    stores ||--o{ store_images : "displays"
    stores ||--o{ payment_methods : "configures"
    payment_methods ||--o{ payout_requests : "disburses_to"
    users ||--o{ payout_requests : "audited_by"

    stores {
        int store_id PK
        int owner_user_id FK_UK
        int default_meetup_zone_id FK
        string store_name
        string operating_hours
    }
    vendor_types {
        int vendor_type_id PK
        string name UK
    }
    vendor_profiles {
        int store_id PK_FK
        int vendor_type_id FK
        string business_permit_number
        int is_approved
    }
    store_contacts {
        int contact_id PK
        int store_id FK
        string contact_type
        string value
    }
    store_images {
        int store_image_id PK
        int store_id FK
        string image_type
        string path
    }
    payment_methods {
        int payment_method_id PK
        int store_id FK
        string provider
        string account_number
        int is_default
    }
    payout_requests {
        int payout_id PK
        int payment_method_id FK
        int processed_by FK
        decimal amount
        string status
    }
```

---

### 3.3 Module 3: Catalog, Inventory & Promotions
Handles recursive categories, merchandise listings, multi-image galleries, tagging taxonomies, user wishlists, and promotional pricing campaigns.

```mermaid
erDiagram
    categories ||--o{ categories : "subcategorizes"
    stores ||--o{ products : "supplies"
    categories ||--o{ products : "classifies"
    campus_safe_zones ||--o{ products : "located_at"
    products ||--o{ product_images : "depicts"
    products ||--o{ product_tags : "indexed_by"
    tags ||--o{ product_tags : "tags"
    users ||--o{ wishlist_items : "bookmarks"
    products ||--o{ wishlist_items : "bookmarked_by"
    stores ||--o{ promotions : "sponsors"
    promotions ||--o{ promotion_products : "targets"
    products ||--o{ promotion_products : "discounted_under"

    categories {
        int category_id PK
        int parent_id FK
        string name
        string slug UK
        string kind
    }
    products {
        int product_id PK
        int store_id FK
        int category_id FK
        int meetup_zone_id FK
        string name
        decimal price
        int stock_count
        string status
    }
    product_images {
        int image_id PK
        int product_id FK
        string path
        int is_primary
    }
    tags {
        int tag_id PK
        string name UK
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
        datetime saved_at
    }
    promotions {
        int promotion_id PK
        int store_id FK
        string name
        decimal discount_percent
        datetime starts_at
        datetime ends_at
    }
    promotion_products {
        int promotion_product_id PK
        int promotion_id FK
        int product_id FK
    }
```

---

### 3.4 Module 4: Commerce Engine (Carts, Orders, Meetups, Ledger & Vouchers)
The financial transactional backbone: cart preservation, atomic order placement, historical price snapshotting, campus meetup coordination, buyer feedback ratings, vendor transaction ledgers, and coupon vouchers.

```mermaid
erDiagram
    users ||--|| carts : "allocates"
    carts ||--o{ cart_items : "holds"
    products ||--o{ cart_items : "referenced_in"
    users ||--o{ orders : "initiates"
    stores ||--o{ orders : "fulfills"
    orders ||--o{ order_items : "composed_of"
    products ||--o{ order_items : "purchased_as"
    orders ||--|| meetup_details : "anchored_to"
    campus_safe_zones ||--o{ meetup_details : "venue_for"
    orders ||--o{ reviews : "evaluated_in"
    users ||--o{ reviews : "authored_by"
    stores ||--o{ reviews : "targeted_at"
    products ||--o{ reviews : "item_critique"
    stores ||--o{ store_transactions : "credited_to"
    orders ||--o{ store_transactions : "originated_from"
    stores ||--o{ vouchers : "publishes"
    vouchers ||--o{ voucher_redemptions : "consumed_by"
    orders ||--|| voucher_redemptions : "discount_applied"

    carts {
        int cart_id PK
        int user_id FK_UK
        datetime updated_at
    }
    cart_items {
        int cart_item_id PK
        int cart_id FK
        int product_id FK
        int quantity
    }
    orders {
        int order_id PK
        string order_number UK
        int buyer_id FK
        int store_id FK
        string status
        string payment_mode
        string payment_status
    }
    order_items {
        int order_item_id PK
        int order_id FK
        int product_id FK
        int quantity
        decimal unit_price
    }
    meetup_details {
        int order_id PK_FK
        int safe_zone_id FK
        datetime agreed_time
        string notes
    }
    reviews {
        int review_id PK
        int order_id FK
        int reviewer_id FK
        int store_id FK
        int product_id FK
        int rating
        string comment
    }
    store_transactions {
        int transaction_id PK
        int store_id FK
        int order_id FK
        string type
        decimal amount
    }
    vouchers {
        int voucher_id PK
        int store_id FK
        string code UK
        string discount_type
        decimal discount_value
    }
    voucher_redemptions {
        int redemption_id PK
        int voucher_id FK
        int order_id FK_UK
        decimal discount_amount
    }
```

---

### 3.5 Module 5: Communication, Governance & Student Organizations
Provides real-time buyer-seller chat threads, notification broadcasting, disciplinary store reports, helpdesk tickets, collegiate recognized student councils, and department service directories.

```mermaid
erDiagram
    users ||--o{ conversations : "buyer_participant"
    stores ||--o{ conversations : "store_participant"
    products ||--o{ conversations : "listing_context"
    conversations ||--o{ messages : "contains"
    users ||--o{ messages : "sender"
    users ||--o{ notifications : "receives"
    users ||--o{ store_reports : "submitted_by"
    stores ||--o{ store_reports : "accused_store"
    products ||--o{ store_reports : "accused_item"
    users ||--o{ store_reports : "resolved_by"
    users ||--o{ support_tickets : "opened_by"
    colleges ||--o{ organizations : "supervises"
    stores ||--|| organizations : "operates_store"
    organizations ||--o{ organization_events : "calendars"
    colleges ||--o{ college_services : "maintains"

    conversations {
        int conversation_id PK
        int buyer_id FK
        int store_id FK
        int product_id FK
        datetime created_at
    }
    messages {
        int message_id PK
        int conversation_id FK
        int sender_id FK
        string body
        datetime sent_at
        datetime read_at
    }
    notifications {
        int notification_id PK
        int user_id FK
        string type
        string title
        int is_read
    }
    store_reports {
        int report_id PK
        int reporter_id FK
        int store_id FK
        int product_id FK
        string reason
        string status
        int resolved_by FK
    }
    support_tickets {
        int ticket_id PK
        int user_id FK
        string email
        string subject
        string status
    }
    organizations {
        int organization_id PK
        int college_id FK
        int store_id FK_UK
        string slug UK
        string short_name
    }
    organization_events {
        int event_id PK
        int organization_id FK
        string name
        date event_date
    }
    college_services {
        int service_id PK
        int college_id FK
        string name
    }
```

---

## 4. Comprehensive Cardinality & Foreign Key Registry (All 61 Relationships)

| # | Child Entity & FK Column | Parent Entity & PK | Constraint Identifier | Cardinality | Nullability & Integrity Rule |
| :-: | :--- | :--- | :--- | :-: | :--- |
| **1** | `departments.college_id` | `colleges.college_id` | `fk_departments_college` | 1:M | Mandatory (`NOT NULL`) |
| **2** | `categories.parent_id` | `categories.category_id` | `fk_categories_parent` | Self 1:M | Optional (`NULL` for root categories) |
| **3** | `campus_safe_zones.campus_id` | `campuses.campus_id` | `fk_zone_campus` | 1:M | Mandatory (`NOT NULL`) |
| **4** | `users.campus_id` | `campuses.campus_id` | `fk_users_campus` | 1:M | Optional (`NULL`) |
| **5** | `users.department_id` | `departments.department_id` | `fk_users_department` | 1:M | Optional (`NULL`) |
| **6** | `stores.owner_user_id` | `users.user_id` | `fk_stores_owner` | **1:1** | Mandatory (`UNIQUE, NOT NULL`) |
| **7** | `stores.default_meetup_zone_id` | `campus_safe_zones.safe_zone_id` | `fk_stores_zone` | 1:M | Optional (`NULL`) |
| **8** | `vendor_profiles.store_id` | `stores.store_id` | `fk_vp_store` | **1:1** | Mandatory (PK is FK) |
| **9** | `vendor_profiles.vendor_type_id` | `vendor_types.vendor_type_id` | `fk_vp_type` | 1:M | Optional (`NULL`) |
| **10** | `products.store_id` | `stores.store_id` | `fk_products_store` | 1:M | Mandatory (`NOT NULL`) |
| **11** | `products.category_id` | `categories.category_id` | `fk_products_category` | 1:M | Mandatory (`NOT NULL`) |
| **12** | `products.meetup_zone_id` | `campus_safe_zones.safe_zone_id` | `fk_products_zone` | 1:M | Optional (`NULL`) |
| **13** | `product_images.product_id` | `products.product_id` | `fk_pi_product` | 1:M | Mandatory (`NOT NULL`) |
| **14** | `carts.user_id` | `users.user_id` | `fk_carts_user` | **1:1** | Mandatory (`UNIQUE, NOT NULL`) |
| **15** | `cart_items.cart_id` | `carts.cart_id` | `fk_ci_cart` | M:N Junction | Mandatory (`NOT NULL`) |
| **16** | `cart_items.product_id` | `products.product_id` | `fk_ci_product` | M:N Junction | Mandatory (`NOT NULL`) |
| **17** | `orders.buyer_id` | `users.user_id` | `fk_orders_buyer` | 1:M | Mandatory (`NOT NULL`) |
| **18** | `orders.store_id` | `stores.store_id` | `fk_orders_store` | 1:M | Mandatory (`NOT NULL`) |
| **19** | `order_items.order_id` | `orders.order_id` | `fk_oi_order` | M:N Junction | Mandatory (`NOT NULL`) |
| **20** | `order_items.product_id` | `products.product_id` | `fk_oi_product` | M:N Junction | Mandatory (`NOT NULL`) |
| **21** | `meetup_details.order_id` | `orders.order_id` | `fk_md_order` | **1:1** | Mandatory (PK is FK) |
| **22** | `meetup_details.safe_zone_id` | `campus_safe_zones.safe_zone_id` | `fk_md_zone` | 1:M | Optional (`NULL`) |
| **23** | `reviews.order_id` | `orders.order_id` | `fk_reviews_order` | 1:M | Mandatory (`NOT NULL`) |
| **24** | `reviews.reviewer_id` | `users.user_id` | `fk_reviews_reviewer` | 1:M | Mandatory (`NOT NULL`) |
| **25** | `reviews.store_id` | `stores.store_id` | `fk_reviews_store` | 1:M | Mandatory (`NOT NULL`) |
| **26** | `reviews.product_id` | `products.product_id` | `fk_reviews_product` | 1:M | Optional (`NULL`) |
| **27** | `store_transactions.store_id` | `stores.store_id` | `fk_st_store` | 1:M | Mandatory (`NOT NULL`) |
| **28** | `store_transactions.order_id` | `orders.order_id` | `fk_st_order` | 1:M | Optional (`NULL`) |
| **29** | `product_tags.product_id` | `products.product_id` | `fk_pt_product` | M:N Junction | Mandatory (`NOT NULL`) |
| **30** | `product_tags.tag_id` | `tags.tag_id` | `fk_pt_tag` | M:N Junction | Mandatory (`NOT NULL`) |
| **31** | `wishlist_items.user_id` | `users.user_id` | `fk_wi_user` | M:N Junction | Mandatory (`NOT NULL`) |
| **32** | `wishlist_items.product_id` | `products.product_id` | `fk_wi_product` | M:N Junction | Mandatory (`NOT NULL`) |
| **33** | `store_contacts.store_id` | `stores.store_id` | `fk_sc_store` | 1:M | Mandatory (`NOT NULL`) |
| **34** | `store_images.store_id` | `stores.store_id` | `fk_si_store` | 1:M | Mandatory (`NOT NULL`) |
| **35** | `payment_methods.store_id` | `stores.store_id` | `fk_pm_store` | 1:M | Mandatory (`NOT NULL`) |
| **36** | `payout_requests.payment_method_id` | `payment_methods.payment_method_id` | `fk_pr_method` | 1:M | Mandatory (`NOT NULL`) |
| **37** | `payout_requests.processed_by` | `users.user_id` | `fk_pr_admin` | 1:M | Optional (`NULL` until audited) |
| **38** | `promotions.store_id` | `stores.store_id` | `fk_promo_store` | 1:M | Mandatory (`NOT NULL`) |
| **39** | `promotion_products.promotion_id` | `promotions.promotion_id` | `fk_pp_promotion` | M:N Junction | Mandatory (`NOT NULL`) |
| **40** | `promotion_products.product_id` | `products.product_id` | `fk_pp_product` | M:N Junction | Mandatory (`NOT NULL`) |
| **41** | `vouchers.store_id` | `stores.store_id` | `fk_voucher_store` | 1:M | Optional (`NULL` for site-wide) |
| **42** | `voucher_redemptions.voucher_id` | `vouchers.voucher_id` | `fk_vr_voucher` | 1:M | Mandatory (`NOT NULL`) |
| **43** | `voucher_redemptions.order_id` | `orders.order_id` | `fk_vr_order` | **1:1** | Mandatory (`UNIQUE, NOT NULL`) |
| **44** | `conversations.buyer_id` | `users.user_id` | `fk_conv_buyer` | 1:M | Mandatory (`NOT NULL`) |
| **45** | `conversations.store_id` | `stores.store_id` | `fk_conv_store` | 1:M | Mandatory (`NOT NULL`) |
| **46** | `conversations.product_id` | `products.product_id` | `fk_conv_product` | 1:M | Optional (`NULL`) |
| **47** | `messages.conversation_id` | `conversations.conversation_id` | `fk_msg_conversation` | 1:M | Mandatory (`NOT NULL`) |
| **48** | `messages.sender_id` | `users.user_id` | `fk_msg_sender` | 1:M | Mandatory (`NOT NULL`) |
| **49** | `user_blocks.blocker_id` | `users.user_id` | `fk_ub_blocker` | Self M:N | Mandatory (`NOT NULL`) |
| **50** | `user_blocks.blocked_id` | `users.user_id` | `fk_ub_blocked` | Self M:N | Mandatory (`NOT NULL`) |
| **51** | `notifications.user_id` | `users.user_id` | `fk_notif_user` | 1:M | Mandatory (`NOT NULL`) |
| **52** | `user_preferences.user_id` | `users.user_id` | `fk_up_user` | **1:1** | Mandatory (PK is FK) |
| **53** | `store_reports.reporter_id` | `users.user_id` | `fk_sr_reporter` | 1:M | Mandatory (`NOT NULL`) |
| **54** | `store_reports.store_id` | `stores.store_id` | `fk_sr_store` | 1:M | Mandatory (`NOT NULL`) |
| **55** | `store_reports.product_id` | `products.product_id` | `fk_sr_product` | 1:M | Optional (`NULL`) |
| **56** | `store_reports.resolved_by` | `users.user_id` | `fk_sr_resolver` | 1:M | Optional (`NULL` until resolved) |
| **57** | `support_tickets.user_id` | `users.user_id` | `fk_ticket_user` | 1:M | Optional (`NULL` for guest queries) |
| **58** | `organizations.college_id` | `colleges.college_id` | `fk_org_college` | 1:M | Optional (`NULL`) |
| **59** | `organizations.store_id` | `stores.store_id` | `fk_org_store` | **1:1** | Optional (`UNIQUE, NULL`) |
| **60** | `organization_events.organization_id` | `organizations.organization_id` | `fk_oe_org` | 1:M | Mandatory (`NOT NULL`) |
| **61** | `college_services.college_id` | `colleges.college_id` | `fk_cs_college` | 1:M | Mandatory (`NOT NULL`) |
