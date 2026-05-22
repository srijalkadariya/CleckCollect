# CLECKCOLLECT - COMPLETE PROJECT EXPLANATION FOR VIVA/PRESENTATION

> **Generated for viva, oral defense, interview, and documentation purposes.**
> Every file, function, variable, route, query, UI element, and logic block is explained.

---

## TABLE OF CONTENTS

1. [PROJECT OVERVIEW](#1-project-overview)
2. [COMPLETE FOLDER AND FILE STRUCTURE](#2-complete-folder-and-file-structure)
3. [TECHNOLOGY STACK](#3-technology-stack)
4. [DATABASE EXPLANATION](#4-database-explanation)
5. [FRONTEND EXPLANATION](#5-frontend-explanation)
6. [BACKEND EXPLANATION](#6-backend-explanation)
7. [DETAILED FILE-BY-FILE EXPLANATION](#7-detailed-file-by-file-explanation)
8. [FUNCTIONAL MODULES](#8-functional-modules)
9. [EXECUTION FLOW](#9-execution-flow)
10. [VIVA/INTERVIEW PREPARATION](#10-viva-interview-preparation)
11. [SUMMARY AND CONCLUSION](#11-summary-and-conclusion)

---

## 1. PROJECT OVERVIEW

### Project Name
**CleckCollect** - Click. Collect. Local.

### Purpose
CleckCollect is an **e-commerce platform for local independent food traders** (butchers, greengrocers, fishmongers, bakeries, delicatessens). It enables customers to browse products from local shops, place orders online, and collect them at scheduled time slots.

### Problem It Solves
- Small independent food traders lack an online presence and digital ordering system
- Customers want to support local businesses but need convenience of online ordering
- Traditional markets are being replaced by supermarkets because they lack digital infrastructure
- No centralized platform for "click and collect" from multiple local food shops

### Target Users
1. **Customers** - People who want to buy fresh, local food online and collect from shops
2. **Traders** - Local food shop owners (butchers, greengrocers, fishmongers, bakers, deli owners)
3. **Admin** - Platform administrator who manages trader registrations

### Main Features
1. **User Registration & Authentication** - Customers and traders can register with email verification
2. **Role-based Access** - Three roles: customer, trader, admin with different dashboards
3. **Shop Listings** - Browse local traders by category (butcher, greengrocer, etc.)
4. **Product Catalog** - View products with prices, stock, discounts, allergy info
5. **Shopping Cart** - Both guest (session-based) and authenticated (database-backed) cart
6. **Wishlist** - Save products for later (logged-in users and guest via sessionStorage)
7. **Collection Slot Booking** - Choose Wednesday-Friday slots (10-13, 13-16, 16-19)
8. **Order Placement** - Place orders with stock validation and payment processing
9. **PayPal Integration** - Online payment via PayPal REST API
10. **Trader Dashboard** - Manage products, view orders, track revenue and analytics
11. **Admin Panel** - Approve/reject traders, manage the platform
12. **Email Notifications** - Registration confirmation, order confirmation, approval/rejection
13. **IoT Sensor Integration** - DHT22 temperature/humidity sensor for monitoring storage conditions
14. **Discount Management** - Traders can set percentage discounts on products
15. **Review System** - Customers can review products after collection

### End-to-End Workflow
1. Customer visits homepage → browses categories or searches products
2. Customer adds items to cart (as guest or logged in)
3. Guest can create account or log in → guest cart merges with database cart
4. Customer proceeds to checkout → chooses collection date/time slot
5. Customer pays via PayPal or selects "pay on collection" (Stripe)
6. Order is created → stock is decremented → cart is cleared
7. Trader sees order in their dashboard → updates status (paid→ready→collected)
8. Customer receives email confirmation with order details
9. Customer collects order at scheduled time
10. Customer can review products after collection

---

## 2. COMPLETE FOLDER AND FILE STRUCTURE

### Directory Tree (with purpose of each entry)

```
CleckCollect/
├── app/                           # Application core code (Laravel)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php                # Base controller (abstract)
│   │   │   ├── AuthController.php            # Registration, login, logout, profile
│   │   │   ├── CartController.php            # Authenticated user cart (DB-backed)
│   │   │   ├── GuestCartController.php       # Guest/session-based cart
│   │   │   ├── ProductController.php         # Public product browsing & search
│   │   │   ├── ShopController.php            # Shop listings & details
│   │   │   ├── OrderController.php           # Order placement, slots, history
│   │   │   ├── PaymentController.php         # Payment processing & history
│   │   │   ├── PayPalController.php          # PayPal payment flow
│   │   │   ├── ReviewController.php          # Review submission & checking
│   │   │   ├── WishlistController.php        # Wishlist CRUD operations
│   │   │   ├── TraderController.php          # Trader dashboard, products, orders + admin
│   │   │   ├── ProfileController.php         # Customer profile update & deactivation
│   │   │   └── SensorReadingController.php   # IoT sensor data ingestion
│   │   └── Middleware/
│   │       └── RedirectTraderFromCustomer.php # Redirects traders away from customer pages
│   ├── Mail/
│   │   ├── CustomerRegistered.php   # Email for new customer registration
│   │   ├── OrderConfirmed.php       # Email for order confirmation
│   │   ├── TraderApproved.php       # Email when admin approves trader
│   │   ├── TraderRejected.php       # Email when admin rejects trader
│   │   └── TraderRegistered.php     # Welcome email for traders (unused currently)
│   ├── Models/
│   │   ├── User.php                 # User model (custom auth with password_hash)
│   │   ├── Shop.php                 # Shop model (belongs to trader/user)
│   │   ├── Product.php              # Product model (belongs to shop, category)
│   │   ├── ProductCategory.php      # Product categories model
│   │   ├── Cart.php                 # Shopping cart model (belongs to user)
│   │   ├── CartProduct.php          # Cart-Product pivot model
│   │   ├── Order.php                # Order model (belongs to user, has items)
│   │   ├── OrderItem.php            # Order line items model
│   │   ├── Payment.php              # Payment records model
│   │   ├── Discount.php             # Product discount model
│   │   ├── Wishlist.php             # Wishlist model (belongs to user)
│   │   ├── WishlistProduct.php      # Wishlist-Product pivot model
│   │   ├── CollectionSlot.php       # Collection time slot model
│   │   ├── Review.php               # Product review model
│   │   └── SensorReading.php        # Temperature/humidity sensor data model
│   ├── Providers/
│   │   └── AppServiceProvider.php   # Laravel service provider (basic)
│   └── Services/
│       └── PayPalService.php        # PayPal REST API integration service
├── bootstrap/
│   ├── app.php                      # Laravel app bootstrap & middleware config
│   └── providers.php                # Service provider registration
├── config/
│   ├── app.php                      # App config (name, env, debug, sensor key)
│   ├── auth.php                     # Authentication guard & provider config
│   ├── cors.php                     # CORS settings for API
│   ├── database.php                 # Database connections (Oracle, MySQL, etc.)
│   ├── oracle.php                   # Oracle-specific connection settings
│   ├── paypal.php                   # PayPal client ID, secret, mode
│   └── session.php                  # Session driver, lifetime, cookie config
├── database/
│   ├── schema.sql                   # Full Oracle SQL schema (DDL + seed data)
│   ├── migrations/                  # Laravel migration files
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2025_02_23_000001_apply_complete_schema.php
│   │   ├── 2026_05_07_000003_create_cleck_collect_schema.php
│   │   ├── 2026_05_07_000004_seed_cleck_collect_data.php
│   │   ├── 2026_05_10_000001_add_case_study_tables.php
│   │   ├── 2026_05_13_000001_add_order_item_to_reviews.php
│   │   ├── 2026_05_16_000001_add_notification_sent_at_to_users.php
│   │   ├── 2026_05_17_000001_create_pending_notifications_table.php
│   │   ├── 2026_05_17_000002_add_verification_token_to_users.php
│   │   ├── 2026_05_17_000003_fix_status_notify_trigger.php
│   │   └── 2026_05_22_000001_create_sensor_readings_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php       # Main seeder that calls others
│       ├── DataSeeder.php           # Seeds products, shops, categories
│       ├── ProductSeeder.php        # Seeds product data
│       └── SchemaSeeder.php         # Seeds schema data
├── Dht22/                           # IoT sensor integration files
│   ├── Dht22.ino                    # Arduino sketch for DHT22 sensor
│   ├── read-sensor.php              # PHP script to read serial data from Arduino
│   ├── post-reading.php             # PHP script to POST readings to API
│   ├── read-sensor.ps1              # PowerShell wrapper for sensor reading
│   └── test-serial.ps1              # Test script for serial connection
├── public/
│   ├── index.php                    # Laravel entry point
│   ├── .htaccess                    # Apache URL rewriting
│   ├── favicon.ico                  # Browser tab icon
│   ├── robots.txt                   # Search engine instructions
│   ├── css/
│   │   └── style.css                # Main CSS stylesheet
│   ├── js/
│   │   └── main.js                  # Main JavaScript (CartManager, AuthManager, etc.)
│   └── images/                      # Logo and shop-type images
│       ├── CleckCollect.svg
│       ├── Bakery.png
│       ├── butcher.png
│       ├── delicatessen.png
│       ├── fishmonger.png
│       ├── greengorcer.png
│       └── herosection.png
├── resources/views/
│   ├── partials/
│   │   └── navbar.blade.php         # Shared navigation bar (included in pages)
│   ├── index.blade.php              # Landing/homepage
│   ├── login.blade.php              # Login page
│   ├── signup.blade.php             # Role selection page
│   ├── signup/
│   │   ├── customer.blade.php       # Customer registration form
│   │   └── trader.blade.php         # Trader registration form
│   ├── browse.blade.php             # Product browsing page
│   ├── product-details.blade.php    # Single product detail page
│   ├── cart.blade.php               # Shopping cart page
│   ├── checkout.blade.php           # Checkout page with slot selection
│   ├── order-confirmation.blade.php # Order success page
│   ├── dashboard.blade.php          # Customer dashboard
│   ├── orders.blade.php             # Customer order history
│   ├── profile.blade.php            # Customer profile page
│   ├── traders.blade.php            # Trader listing page
│   ├── wishlist.blade.php           # Wishlist page
│   ├── about.blade.php              # About page
│   ├── contact.blade.php            # Contact page
│   ├── api-test.blade.php           # API test page
│   ├── trader/
│   │   ├── dashboard.blade.php      # Trader dashboard (stats, charts, orders)
│   │   ├── products.blade.php       # Trader product management
│   │   ├── orders.blade.php         # Trader order management
│   │   └── profile.blade.php        # Trader profile settings
│   └── emails/
│       ├── customer-registered.blade.php  # Verification email
│       ├── order-confirmed.blade.php      # Order confirmation email
│       ├── trader-approved.blade.php      # Trader approval email
│       ├── trader-rejected.blade.php      # Trader rejection email
│       └── trader-registered.blade.php    # Trader welcome email
├── routes/
│   ├── web.php                      # Web routes (Blade views + guest cart)
│   ├── api.php                      # API routes (REST endpoints)
│   └── console.php                  # Console commands & scheduled tasks
├── storage/
│   └── logs/
│       ├── laravel.log
│       └── trader-notifications.log
├── composer.json                    # PHP dependencies
├── package.json                     # Node.js dependencies
├── vite.config.js                   # Vite bundler config
├── artisan                          # Laravel CLI entry point
└── .env                             # Environment variables (DB, PayPal, etc.)
```

---

## 3. TECHNOLOGY STACK

### Languages
- **PHP 8.x** - Backend server-side programming language
- **JavaScript (ES6+)** - Frontend client-side functionality
- **SQL** - Database queries (Oracle SQL)
- **HTML5** - Markup structure
- **CSS3** - Styling and layout
- **C++ (Arduino)** - IoT sensor firmware
- **PowerShell** - Windows automation scripts

### Frameworks
- **Laravel 11.x** - PHP web application framework
  - MVC architecture
  - Eloquent ORM (though mostly using Query Builder)
  - Blade templating engine
  - Routing, middleware, validation
  - Mail system (Mailable classes)
  - Artisan CLI
- **Chart.js** - JavaScript charting library (trader dashboard analytics)

### Libraries/Packages
- **yajra/laravel-pdo-via-oci8** - Oracle database driver for Laravel
- **ramsey/uuid** - UUID generation (dependency)
- **GuzzleHTTP** - HTTP client (for PayPal API calls)
- **Font Awesome 6** - Icon library (trader dashboard)
- **DHT sensor library** - Arduino library for DHT22 sensor

### Database
- **Oracle Autonomous Database (ATP)** - Cloud database (primary)
  - Using Oracle 23c features
  - Sequences for auto-increment IDs
  - Triggers for ID generation
  - CHECK constraints for data validation

### APIs/Tools
- **PayPal REST API v2** - Payment processing (sandbox/live)
- **Laravel API (REST)** - Custom JSON API for frontend
- **Arduino Serial Communication** - COM port data reading
- **Composer** - PHP dependency manager
- **NPM** - Node.js package manager
- **Vite** - Frontend asset bundler

### Why Each Technology is Used
| Technology | Reason |
|---|---|
| **Laravel** | Rapid development, built-in auth, routing, ORM, Blade, mail, validation |
| **Oracle DB** | University/enterprise requirement, robust ACID compliance, ATP cloud |
| **PayPal API** | Secure online payment without storing card details |
| **Blade** | Laravel's templating engine - server-side rendered views with PHP |
| **Chart.js** | Lightweight JS charting for trader analytics dashboard |
| **DHT22/Arduino** | IoT integration for temperature monitoring in food storage |
| **Session-based cart** | Allow guest browsing without forcing registration |
| **REST API** | Separation of concerns, mobile-friendly, SPA-ready |

---

## 4. DATABASE EXPLANATION

### Database Type: Oracle Autonomous Database (ATP) 23c

### Tables (11 tables)

#### 1. USERS
| Column | Type | Constraints | Description |
|---|---|---|---|
| user_id | NUMBER | PRIMARY KEY | Auto-generated via sequence SEQ_USER_ID |
| first_name | VARCHAR2(100) | NOT NULL | User's first name |
| last_name | VARCHAR2(100) | NOT NULL | User's last name |
| email | VARCHAR2(255) | UNIQUE, NOT NULL | Login email |
| password_hash | VARCHAR2(255) | NOT NULL | Bcrypt-hashed password |
| role | VARCHAR2(20) | DEFAULT 'customer', CHECK (customer/trader/admin) | User role |
| phone | VARCHAR2(20) | NULLABLE | Contact number |
| address_line1 | VARCHAR2(255) | NULLABLE | Street address |
| address_line2 | VARCHAR2(255) | NULLABLE | Apartment/suite |
| city | VARCHAR2(100) | NULLABLE | City |
| postcode | VARCHAR2(20) | NULLABLE | Postal code |
| is_active | NUMBER(1) | DEFAULT 1 | Account active flag |
| status | VARCHAR2(20) | DEFAULT 'active', CHECK (pending/active/rejected) | Registration status |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Account creation time |
| verification_token | VARCHAR2(64) | NULLABLE | Email verification token |
| notification_sent_at | TIMESTAMP | NULLABLE | When last notification was sent |

**Triggers:** TRG_USER_ID - auto-generates user_id from SEQ_USER_ID before insert

#### 2. SHOPS
| Column | Type | Constraints | Description |
|---|---|---|---|
| shop_id | NUMBER | PRIMARY KEY | Auto-generated via SEQ_SHOP_ID |
| trader_id | NUMBER | FK → USERS(user_id), NOT NULL | Owner of the shop |
| shop_name | VARCHAR2(200) | NOT NULL | Shop display name |
| shop_type | VARCHAR2(50) | CHECK (butcher/greengrocer/fishmonger/bakery/delicatessen) | Type of shop |
| description | VARCHAR2(1000) | NULLABLE | Shop description |
| image_url | VARCHAR2(500) | NULLABLE | Shop image path |
| is_active | NUMBER(1) | DEFAULT 1 | Whether shop is active |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation date |
| shop_email | VARCHAR2(255) | NULLABLE | Shop contact email |
| contact_no | VARCHAR2(20) | NULLABLE | Shop phone number |
| shop_category | VARCHAR2(100) | NULLABLE | Category (extra field) |
| total_item | NUMBER | DEFAULT 0 | Total products count |
| register_date | TIMESTAMP | NULLABLE | Registration date |

**Key constraint:** Only 2 shops per shop_type allowed (enforced in PHP code, not DB)  
**Limit:** Only traders with status='active' can have active shops

#### 3. PRODUCT_CATEGORIES
| Column | Type | Constraints | Description |
|---|---|---|---|
| category_id | NUMBER | PRIMARY KEY | Auto-generated via SEQ_CATEGORY_ID |
| category_name | VARCHAR2(100) | NOT NULL | e.g., "Meat & Poultry" |
| description | VARCHAR2(500) | NULLABLE | Category description |
| image_url | VARCHAR2(500) | NULLABLE | Category image |

**Seeded categories:** Meat & Poultry, Fruits & Vegetables, Fish & Seafood, Bread & Pastries, Cheese & Deli, Prepared Foods

#### 4. PRODUCTS
| Column | Type | Constraints | Description |
|---|---|---|---|
| product_id | NUMBER | PRIMARY KEY | Auto-generated via SEQ_PRODUCT_ID |
| shop_id | NUMBER | FK → SHOPS(shop_id), NOT NULL | Which shop sells this |
| category_id | NUMBER | FK → PRODUCT_CATEGORIES(category_id) | Product category |
| product_name | VARCHAR2(200) | NOT NULL | Product name |
| description | VARCHAR2(1000) | NULLABLE | Product description |
| price | NUMBER(10,2) | NOT NULL | Unit price |
| quantity_per_item | VARCHAR2(100) | NULLABLE | e.g., "250g per steak" |
| stock | NUMBER | DEFAULT 0 | Available quantity |
| min_order | NUMBER | DEFAULT 1 | Minimum order quantity |
| max_order | NUMBER | DEFAULT 10 | Maximum order quantity |
| allergy_info | VARCHAR2(500) | NULLABLE | e.g., "Contains: Gluten" |
| image_url | VARCHAR2(500) | NULLABLE | Product image path |
| is_active | NUMBER(1) | DEFAULT 1 | Product visibility |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation timestamp |
| add_date | TIMESTAMP | NULLABLE | Addition date |
| update_date | TIMESTAMP | NULLABLE | Last update date |
| product_status | VARCHAR2(50) | NULLABLE | Status field |
| product_image | VARCHAR2(500) | NULLABLE | Alternative image field |

#### 5. ORDERS
| Column | Type | Constraints | Description |
|---|---|---|---|
| order_id | NUMBER | PRIMARY KEY | Auto-generated via SEQ_ORDER_ID |
| user_id | NUMBER | FK → USERS(user_id), NOT NULL | Customer who ordered |
| order_date | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When order was placed |
| collection_date | DATE | NOT NULL | When to collect |
| collection_slot | VARCHAR2(10) | CHECK (10-13/13-16/16-19) | Time slot |
| total_amount | NUMBER(10,2) | DEFAULT 0 | Order total |
| status | VARCHAR2(20) | DEFAULT 'pending', CHECK(pending/paid/ready/collected/cancelled) | Order status |
| payment_method | VARCHAR2(20) | NULLABLE | Stripe/PayPal |
| payment_id | VARCHAR2(255) | NULLABLE | External payment reference |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Record creation |
| order_amount | NUMBER(10,2) | NULLABLE | Order amount |
| collection_slot_id | NUMBER | NULLABLE | FK reference to slot |
| cart_id | NUMBER | NULLABLE | Source cart reference |

#### 6. ORDER_ITEMS
| Column | Type | Constraints | Description |
|---|---|---|---|
| item_id | NUMBER | PRIMARY KEY | Auto-generated via SEQ_ITEM_ID |
| order_id | NUMBER | FK → ORDERS(order_id), NOT NULL | Parent order |
| product_id | NUMBER | FK → PRODUCTS(product_id), NOT NULL | Product ordered |
| shop_id | NUMBER | FK → SHOPS(shop_id), NOT NULL | Shop fulfilling the item |
| quantity | NUMBER | NOT NULL | Quantity ordered |
| item_price | NUMBER(10,2) | NOT NULL | Price at time of order |

#### 7. COLLECTION_SLOTS
| Column | Type | Constraints | Description |
|---|---|---|---|
| slot_id | NUMBER | PRIMARY KEY | Auto-generated via SEQ_SLOT_ID |
| slot_date | DATE | NOT NULL | Collection date |
| slot_time | VARCHAR2(10) | CHECK (10-13/13-16/16-19) | Time range |
| current_orders | NUMBER | DEFAULT 0 | How many orders for this slot |
| max_orders | NUMBER | DEFAULT 20 | Maximum capacity |
| slot_day | VARCHAR2(20) | NULLABLE | Day name |
| total_order | NUMBER | NULLABLE | Total orders count |

**Unique constraint:** (slot_date, slot_time) - prevents duplicate slots

#### 8. CART
| Column | Type | Constraints | Description |
|---|---|---|---|
| cart_id | NUMBER | PRIMARY KEY | Auto-increment (Laravel) |
| user_id | NUMBER | FK → USERS(user_id) | Cart owner |
| add_date | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Cart creation date |

#### 9. CART_PRODUCT
| Column | Type | Constraints | Description |
|---|---|---|---|
| cart_product_id | NUMBER | PRIMARY KEY | Auto-increment |
| cart_id | NUMBER | NOT NULL | Parent cart |
| product_id | NUMBER | NOT NULL | Product in cart |
| quantity | NUMBER | NOT NULL | Desired quantity |

#### 10. DISCOUNT
| Column | Type | Constraints | Description |
|---|---|---|---|
| discount_id | NUMBER | PRIMARY KEY | ID (no sequence, manual) |
| discount_percentage | NUMBER | NOT NULL | e.g., 10, 20, 30 |
| product_id | NUMBER | FK → PRODUCTS(product_id) | Discounted product |

**Note:** Discount percentages restricted to: 5, 10, 15, 20, 25, 30, 35, 40, 45, 50

#### 11. WISHLIST
| Column | Type | Constraints | Description |
|---|---|---|---|
| wishlist_id | NUMBER | PRIMARY KEY | Wishlist ID |
| user_id | NUMBER | FK → USERS(user_id) | Owner |
| no_of_items | NUMBER | DEFAULT 0 | Item count |

#### 12. WISHLIST_PRODUCT
| Column | Type | Constraints | Description |
|---|---|---|---|
| wishlist_product_id | NUMBER | PRIMARY KEY | Pivot ID |
| wishlist_id | NUMBER | FK → WISHLIST(wishlist_id) | Parent wishlist |
| product_id | NUMBER | FK → PRODUCTS(product_id) | Product |
| added_date | TIMESTAMP | NULLABLE | When added |

#### 13. REVIEW
| Column | Type | Constraints | Description |
|---|---|---|---|
| review_id | NUMBER | PRIMARY KEY | Auto-generated via REVIEW_REVIEW_ID_SEQ |
| review | VARCHAR2(2000) | NULLABLE | Review text |
| review_rating | NUMBER | NULLABLE | Rating (1-5) |
| review_date | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Submission date |
| user_id | NUMBER | FK → USERS(user_id) | Reviewer |
| product_id | NUMBER | FK → PRODUCTS(product_id) | Reviewed product |
| order_id | NUMBER | FK → ORDERS(order_id) | Related order |
| item_id | NUMBER | FK → ORDER_ITEMS(item_id) | Related order item |

#### 14. PAYMENT
| Column | Type | Constraints | Description |
|---|---|---|---|
| payment_id | NUMBER | PRIMARY KEY | Internal ID |
| amount | NUMBER(10,2) | NOT NULL | Payment amount |
| payment_date | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | When paid |
| payment_method | VARCHAR2(50) | NOT NULL | Stripe/PayPal |
| payment_status | VARCHAR2(20) | DEFAULT 'completed' | Status |
| user_id | NUMBER | FK → USERS(user_id) | Payer |
| order_id | NUMBER | FK → ORDERS(order_id) | Paid order |

#### 15. SENSOR_READINGS
| Column | Type | Constraints | Description |
|---|---|---|---|
| reading_id | NUMBER | PRIMARY KEY | Auto-generated |
| shop_id | NUMBER | FK → SHOPS(shop_id) | Shop being monitored |
| temperature | NUMBER(5,2) | NOT NULL | Temperature in Celsius |
| humidity | NUMBER(5,2) | NULLABLE | Humidity percentage |
| heat_index | NUMBER(5,2) | NULLABLE | Heat index |
| recorded_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Reading timestamp |

### Database Relationships Diagram

```
USERS (1) ──── (N) SHOPS (trader_id)
USERS (1) ──── (N) ORDERS (user_id)
USERS (1) ──── (1) CART (user_id)
USERS (1) ──── (N) WISHLIST (user_id)
USERS (1) ──── (N) REVIEW (user_id)
USERS (1) ──── (N) PAYMENT (user_id)

SHOPS (1) ──── (N) PRODUCTS (shop_id)
SHOPS (1) ──── (N) ORDER_ITEMS (shop_id)
SHOPS (1) ──── (N) SENSOR_READINGS (shop_id)

PRODUCT_CATEGORIES (1) ──── (N) PRODUCTS (category_id)

PRODUCTS (1) ──── (N) CART_PRODUCT (product_id)
PRODUCTS (1) ──── (N) ORDER_ITEMS (product_id)
PRODUCTS (1) ──── (N) WISHLIST_PRODUCT (product_id)
PRODUCTS (1) ──── (1) DISCOUNT (product_id)
PRODUCTS (1) ──── (N) REVIEW (product_id)
PRODUCTS (1) ──── (N) SENSOR_READINGS (product_id) — implicit

CART (1) ──── (N) CART_PRODUCT (cart_id)

ORDERS (1) ──── (N) ORDER_ITEMS (order_id)
ORDERS (1) ──── (1) PAYMENT (order_id)
ORDERS (1) ──── (N) REVIEW (order_id)
ORDERS (N) ──── (1) COLLECTION_SLOTS (collection_slot_id)

WISHLIST (1) ──── (N) WISHLIST_PRODUCT (wishlist_id)

ORDER_ITEMS (1) ──── (1) REVIEW (item_id)
```

### Key Database Queries Used

**Most complex query - Dashboard Stats (TraderController.php:98-134):**
```sql
-- Total products for trader's shop
SELECT COUNT(*) FROM products WHERE shop_id = ? AND is_active = 1

-- Low stock products (stock < 10)
SELECT COUNT(*) FROM products WHERE shop_id = ? AND is_active = 1 AND stock < 10

-- Pending orders for trader's shop
SELECT COUNT(*) FROM order_items
JOIN orders ON order_items.order_id = orders.order_id
WHERE order_items.shop_id = ? AND orders.status IN ('paid', 'pending')

-- Total revenue
SELECT SUM(order_items.item_price * order_items.quantity) FROM order_items
JOIN orders ON order_items.order_id = orders.order_id
WHERE order_items.shop_id = ? AND orders.status IN ('paid', 'ready', 'collected')

-- Weekly orders grouped by date (Oracle TRUNC function)
SELECT TRUNC(orders.order_date) as order_date, COUNT(DISTINCT orders.order_id) as count
FROM orders JOIN order_items ON orders.order_id = order_items.order_id
WHERE order_items.shop_id = ? AND orders.order_date >= ?
GROUP BY TRUNC(orders.order_date)
```

**Discounted price calculation (used in many queries):**
```sql
CASE WHEN discount.discount_percentage IS NOT NULL 
  THEN ROUND(products.price * (1 - discount.discount_percentage / 100), 2) 
  ELSE products.price 
END as effective_price
```

---

## 5. FRONTEND EXPLANATION

### Pages (Blade Views)

#### 1. `index.blade.php` - Homepage
- **Hero section** with tagline "Click. Collect. Local." and CTA buttons
- **Category grid** - 5 shop type cards (Butcher, Greengrocer, Fishmonger, Bakery, Delicatessen)
- **How It Works** section (Browse → Order → Collect)
- **Featured Products** - Loaded via JavaScript from `/api/products/featured`
- **Footer** with links, newsletter signup
- **JavaScript features:**
  - `productsMap` - stores product data for wishlist
  - `addToCart(productId)` - calls cart manager
  - `toggleWishlist(btn)` - adds to wishlist (API for logged in, sessionStorage for guests)
  - DOMContentLoaded fetches featured products and renders cards dynamically
  - Search input redirects to browse page
- **Wishlist:** Uses `sessionStorage` for non-logged-in users, API for logged-in users

#### 2. `login.blade.php` - Login Page
- Clean auth card design with logo
- Email + Password form with "Keep me logged in" checkbox
- Client-side validation (checks empty fields before submit)
- **Login flow:** POST to `/api/auth/login` → on success, merges guest cart via `cart.mergeOnLogin()` → redirects based on role (trader/admin → /trader/dashboard, customer → /dashboard)
- Shows server error messages in alert container
- Session flash messages for email verification success/error

#### 3. `signup.blade.php` - Role Selection
- Two role cards: Customer and Trader
- Links to `/signup/customer` and `/signup/trader`

#### 4. `signup/customer.blade.php` - Customer Registration
- Form fields: first_name, last_name, email, password, phone
- POST to `/api/auth/register` with role='customer'
- On success: shows "check your email for verification" message

#### 5. `signup/trader.blade.php` - Trader Registration
- Form fields: personal info + shop_name, shop_type (dropdown), description
- POST to `/api/auth/register` with role='trader'
- On success: "pending admin approval" message
- Enforces 2-shop-per-type limit

#### 6. `browse.blade.php` - Product Browsing
- Filterable product grid (by category, search query)
- Displays products with images, prices, discount badges
- Add to cart and wishlist buttons
- Fetches from `/api/products/all`, `/api/products/search?q=`, `/api/products/category/{id}`

#### 7. `product-details.blade.php` - Product Details
- Full product info: name, description, price, stock, allergy info
- Quantity selector with min/max order validation
- Add to cart button
- Reviews section loaded via API
- Back to browse link

#### 8. `cart.blade.php` - Shopping Cart
- Lists all cart items with quantities, prices
- Per-shop subtotals
- Quantity update/remove buttons
- Total amount display
- Proceed to checkout button (redirects to login if not authenticated)

#### 9. `checkout.blade.php` - Checkout
- Collection slot picker (date + time)
- Order summary with items and totals
- Payment method selection (PayPal/Stripe)
- Place order button
- **Collection rules:** Only Wednesday-Friday, must be 24+ hours ahead, max 20 orders per slot

#### 10. `order-confirmation.blade.php` - Order Success
- Order ID display
- Collection date/slot info
- Items purchased summary
- Links to dashboard/orders

#### 11. `dashboard.blade.php` - Customer Dashboard
- Profile overview
- Recent orders list
- Quick links to browse, orders, wishlist

#### 12. `orders.blade.php` - Customer Orders
- List of all past orders with status badges
- Order details expandable
- Review option for collected items

#### 13. `profile.blade.php` - Customer Profile
- Edit profile form (name, email, phone, address)
- Change password form
- Deactivate account button
- All via AJAX to API endpoints

#### 14. `traders.blade.php` - Trader Listing
- Grid of all active shops with their type, description
- Click to view shop products

#### 15. `wishlist.blade.php` - Wishlist
- Items saved by user (loaded from API or sessionStorage)
- Add to cart from wishlist
- Remove from wishlist

#### 16-17. `about.blade.php`, `contact.blade.php` - Static content pages

#### 18. `trader/dashboard.blade.php` - **Trader Dashboard (614 lines)**
- Sidebar navigation (Dashboard, Products, Orders, Profile)
- Stats cards: Total Products, Low Stock Items, Pending Orders, Total Revenue
- Order status breakdown chart (Chart.js pie chart)
- Weekly orders trend chart (Chart.js line chart)
- Recent orders table (last 5)
- Temperature sensor display (if available)
- All data fetched from `/trader/api/dashboard/stats` and `/trader/api/sensor/latest`
- **Layout:** Sidebar (260px) + Main content area

#### 19. `trader/products.blade.php` - **Product Management (1160 lines)**
- Product listing table with search/filter
- Add product modal/form
- Edit product modal/form
- Set discount modal (5-50% in 5% increments)
- Remove discount
- Delete product (soft delete - sets is_active=0)
- Image upload with preview
- All via `/trader/api/products/*` endpoints

#### 20. `trader/orders.blade.php` - **Order Management (635 lines)**
- Orders table grouped by order_id
- Filter by date and status
- Order status update dropdown (pending→paid→ready→collected→cancelled)
- Customer info display
- Item details within each order
- All via `/trader/api/orders/*` endpoints

#### 21. `trader/profile.blade.php` - **Trader Profile (489 lines)**
- Shop information edit form
- Account details
- Change password
- Shop creation (if no shop exists)

### Shared Component: `navbar.blade.php`
- Responsive navigation bar
- **Mobile:** Hamburger menu with slide-out navigation
- **Desktop:** Full nav menu with links
- Cart icon with item count badge
- Search input field
- User dropdown (when logged in): Dashboard, Orders, Logout
- Sign Up/Log In buttons (when not logged in)
- Uses `$hideExtras` variable to optionally hide navigation elements
- JavaScript for mobile menu toggle

### JavaScript Architecture (`main.js`)

The frontend uses a **class-based architecture** with 4 main classes:

#### `CartManager` class
Handles all cart operations for both guest and authenticated users.

**Key methods:**
- `isAuthenticated()` - checks if user is logged in via `data-authenticated` body attribute
- `cartApi(path)` - returns correct API path based on auth status (`/api/cart/` or `/cart/session/`)
- `getCart()` - fetches cart data and updates UI
- `addToCart(productId, quantity)` - adds item with stock validation
- `removeFromCart(id)` - removes item
- `updateCartItem(id, quantity)` - updates quantity (0 = remove)
- `mergeOnLogin()` - merges session guest cart into database cart via `/api/cart/merge`
- `updateCartUI()` - updates cart badge count
- `showNotification(message, type)` - temporary notification alert

**Cart flow:** Guest → session-based cart stored in Laravel session → on login → merge with DB cart

#### `AuthManager` class
Handles authentication operations.

**Methods:**
- `login(email, password)` - POST to `/api/auth/login`, handles role-based redirect
- `register(firstName, lastName, email, password, phone, dob, role, shopData)` - POST to `/api/auth/register`
- `logout()` - POST to `/api/auth/logout`, clears cart data, redirects home
- `verifyEmail(email, code)` - email verification
- `getProfile()` - fetch user profile
- `updateProfile(firstName, lastName, phone, dob)` - update profile
- `changePassword(oldPassword, newPassword)` - change password

#### `ProductManager` class
Fetches product data from API.

**Methods:**
- `getAllProducts()`, `getProductsByShop(shopId)`, `getProductsByCategory(categoryId)`
- `getProduct(productId)`, `searchProducts(term)`
- `getCategories()`, `getShops()`, `getShop(shopId)`
- `getReviews(productId)`, `addReview(productId, rating, comment)`
- `getFeaturedProducts(limit)`

#### `OrderManager` class
Handles order operations.

**Methods:**
- `getAvailableSlots()` - fetches collection slots
- `placeOrder(slotDate, slotDay, slotTime, paymentMethod, totalAmount)` - places order
- `getMyOrders()` - customer's order history
- `getOrderDetails(orderId)` - single order details
- `getOrderItems(orderId)` - order items list

**Utility functions:**
- `formatCurrency(amount)` - formats price with $ sign
- `formatDate(date)` - formats date in British format
- `getStatusBadge(status)` - returns colored status badge HTML
- `initializeCart()` - initial cart load
- `setupMobileMenu()` - hamburger menu toggle
- `highlightActiveNav()` - marks active nav link

**Global instances (var, for onclick access):**
```javascript
var cart = new CartManager();
var auth = new AuthManager();
var products = new ProductManager();
var orders = new OrderManager();
```

---

## 6. BACKEND EXPLANATION

### Routes Architecture

#### Web Routes (`routes/web.php`) - 136 lines
Grouped by middleware:

**Public routes (no auth):**
- `/login` → login view
- `/signup` → signup view
- `/signup/customer` → customer signup form
- `/signup/trader` → trader signup form
- `/verify-email` → email verification handler
- `/wishlist` → wishlist view
- `/about` → about page
- `/contact` → contact page

**Guest cart routes (session-based, no auth):**
- GET `/cart/session` → get guest cart
- POST `/cart/session/add` → add to guest cart
- POST `/cart/session/remove` → remove from guest cart
- POST `/cart/session/update` → update guest cart
- POST `/cart/session/clear` → clear guest cart
- GET `/cart/session/count` → get guest cart count

**Customer-facing pages (middleware: `trader.redirect`):**
- Redirects traders/admins away from customer pages to `/trader/dashboard`
- `/` → homepage, `/cart` → cart, `/browse` → browse, `/traders` → traders listing
- `/products/{id}` → product details, `/api-test` → API test page

**Protected customer routes (middleware: `auth`, `trader.redirect`):**
- `/checkout`, `/dashboard`, `/orders`, `/order-confirmation`
- `/profile` → ProfileController@show
- POST `/api/profile/update` → ProfileController@update
- POST `/api/profile/deactivate` → ProfileController@deactivate
- POST `/api/profile/change-password` → ProfileController@changePassword

**Trader view pages (middleware: `auth`, prefix: `trader`):**
- `/trader/dashboard` → TraderController@dashboard
- `/trader/products` → TraderController@productsPage
- `/trader/orders` → TraderController@ordersPage
- `/trader/profile` → TraderController@profilePage

**Trader API routes (prefix: `trader/api`):**
All return JSON. Auth is checked inside controller (no auth middleware to allow proper JSON error responses).

- Dashboard: `/dashboard/stats` → getDashboardStats
- Products: CRUD `/products`, `/products/{id}` (GET/POST/PUT/DELETE)
- Product image: POST `/products/image`
- Orders: GET `/orders`, PUT `/orders/{id}/status`
- Shop: CRUD `/shop`, `/shop/create`
- Categories: GET `/categories`
- Profile: POST `/profile/change-password`
- Admin trader management: `/admin/traders`, `/admin/traders/{id}/accept`, `/admin/traders/{id}/reject`, `/admin/traders/{id}/notify`, DELETE `/admin/traders/{id}`
- Discount management: POST `/products/{id}/discount`, DELETE `/products/{id}/discount`
- Sensor: GET `/sensor/latest`

#### API Routes (`routes/api.php`) - 99 lines
All wrapped in `web` middleware for session support.

**Auth (no middleware):**
- POST `/auth/register` → AuthController@register
- POST `/auth/login` → AuthController@login
- POST `/auth/apex-login` → AuthController@apexLogin (trader-specific login for APEX integration)
- GET|POST `/auth/logout` → AuthController@logout

**Auth (middleware: auth):**
- GET/POST `/auth/profile` → AuthController@profile

**Products (public):**
- GET `/products/all` → all products
- GET `/products/categories` → categories list
- GET `/products/category/{categoryId}` → by category
- GET `/products/shop/{shopId}` → by shop
- GET `/products/featured` → featured (limit param)
- GET `/products/search?q=` → search
- GET `/products/{productId}` → single product
- GET `/products/{productId}/reviews` → product reviews
- POST `/products/{productId}/reviews` → add review (auth)

**Shops (public):**
- GET `/shops` → all shops
- GET `/shops/{shopId}` → single shop

**Cart (auth):**
- GET `/cart` → get cart
- POST `/cart/add` → add item
- POST `/cart/remove` → remove item
- POST `/cart/update` → update quantity
- POST `/cart/merge` → merge guest cart

**Wishlist (auth):**
- GET `/wishlist` → get wishlist
- POST `/wishlist/add` → add to wishlist
- DELETE `/wishlist/remove` → remove from wishlist

**Orders:**
- GET `/orders/slots` → available slots (public)
- POST `/orders/place` → place order (auth)
- GET `/orders/my-orders` → customer orders (auth)
- GET `/orders/{orderId}` → order details (auth)
- GET `/orders/{orderId}/items` → order items (auth)

**Reviews (auth):**
- POST `/reviews` → submit review
- GET `/reviews/check/{itemId}` → check if already reviewed

**Payments (auth):**
- POST `/payment/process` → process payment
- GET `/payment/history` → payment history

**PayPal:**
- POST `/paypal/create` → create PayPal order (auth)
- GET `/paypal/success` → PayPal success callback (public, redirect-based)
- GET `/paypal/cancel` → PayPal cancel callback (public)

**Sensor:**
- POST `/sensor/reading` → store sensor reading (public, key-protected)

### Middleware

**`RedirectTraderFromCustomer` (alias: `trader.redirect`)**
- Checks if authenticated user has role 'trader' or 'admin'
- If yes, redirects to `/trader/dashboard`
- If no (customer or guest), passes request through
- **Purpose:** Prevents traders from accessing customer-facing pages (cart, checkout, etc.)

### CSRF Protection Exceptions (`bootstrap/app.php`)
Routes excluded from CSRF token validation (for external/APEX integration):
- `api/auth/logout`, `api/auth/apex-login`
- `api/cart/add`, `api/cart/remove`, `api/cart/update`, `api/cart/merge`
- `cart/session/add`, `cart/session/remove`, `cart/session/update`, `cart/session/clear`
- `api/sensor/reading` (for IoT sensor)

### Request/Response Lifecycle

```
Browser Request
    ↓
public/index.php (entry point)
    ↓
bootstrap/app.php (app config, middleware registration)
    ↓
HTTP Kernel
    ↓
Middleware stack (session, CSRF, etc.)
    ↓
Route matching (web.php or api.php)
    ↓
Controller method
    ↓
Validation (FormRequest or $request->validate())
    ↓
Business Logic (DB queries, calculations)
    ↓
Response (JSON or Blade view)
    ↓
Browser renders
```

---

## 7. DETAILED FILE-BY-FILE EXPLANATION

### 7.1 CONTROLLERS

---

#### `app/Http/Controllers/Controller.php`
**Lines:** 1-8

**Purpose:** Base controller class that all other controllers extend.

```php
abstract class Controller
{
    //
}
```

- It's `abstract` meaning it cannot be instantiated directly
- Empty - serves as a base type for type-hinting
- In Laravel, this is where you'd put shared controller logic (though none is needed here)

**Simple explanation:** Like a parent class that other controllers inherit from. Currently empty, but if we wanted all controllers to share some feature, we'd put it here.

---

#### `app/Http/Controllers/AuthController.php`
**Lines:** 1-282

**Purpose:** Handles all authentication operations - registration, login, logout, email verification, profile retrieval.

**Imports:**
```php
use App\Mail\CustomerRegistered;     // Mail class for customer welcome email
use App\Models\Shop;                 // Shop model (for trader registration)
use App\Models\User;                 // User model
use Illuminate\Http\Request;         // HTTP request handling
use Illuminate\Support\Facades\Auth; // Laravel authentication facade
use Illuminate\Http\RedirectResponse;// Redirect response type
use Illuminate\Support\Facades\DB;   // Database query builder
use Illuminate\Support\Facades\Hash; // Password hashing
use Illuminate\Support\Facades\Log;  // Logging
use Illuminate\Support\Facades\Mail; // Email sending
use Illuminate\Support\Str;          // String utilities (random)
use Illuminate\Validation\ValidationException; // Validation exception
```

**Methods:**

##### `register(Request $request)` — Lines 20-117
**Purpose:** Registers a new user (customer or trader).

**Step-by-step logic:**
1. **Validation (lines 23-34):** Validates all input fields:
   - `first_name`: required, string, max 100 chars
   - `last_name`: nullable, string, max 100
   - `email`: required, must be valid email, must be unique in users table
   - `password`: required, string, minimum 8 characters
   - `role`: nullable, must be one of: customer, trader, admin (case-insensitive)
   - `shop_name`: nullable (for traders)
   - `shop_type`: nullable, must be one of: butcher, greengrocer, fishmonger, bakery, delicatessen
   - `shop_description`, `shop_email`, `contact_no`: nullable

2. **Role normalization (line 36):** Converts role to lowercase with `strtolower()`

3. **Shop type limit check (lines 38-48):**
   - Only for traders with shop_type
   - Counts how many shops of that type already exist in DB
   - If ≥ 2, rejects registration with message: "Only 2 X shops allowed"
   - **Why?** To maintain marketplace balance - max 2 of each shop type

4. **User ID generation (lines 50-51):**
   ```php
   $maxId = DB::table('users')->max('user_id') ?? 0;
   $newId = $maxId + 1;
   ```
   - Since Oracle sequences aren't auto-retrieved by Eloquent, manually calculate next ID
   - Gets max existing user_id, adds 1

5. **Verification token (line 53):**
   - Customers get a random 64-character token for email verification
   - Traders get `null` (they don't verify email, they wait for admin approval)

6. **User creation (lines 55-65):**
   - Creates user with `is_active = 0` and `status = 'pending'`
   - Password is bcrypt-hashed via `Hash::make()`

7. **Shop creation for traders (lines 69-84):**
   - If user is trader and shop_name provided:
   - Creates shop record linked to the trader
   - Shop starts as inactive (`is_active = 0`)

8. **Customer email (lines 86-92):**
   - For non-trader users, sends verification email via `CustomerRegistered` mailable
   - Wrapped in try-catch so email failure doesn't break registration

9. **Response (lines 94-102):**
   - Trader: "Registration successful. Your account is pending admin approval."
   - Customer: "Registration successful. Please check your email to verify your account before logging in."

10. **Error handling:**
    - `ValidationException` → 422 with validation errors
    - `\Exception` → 500 with error message (good for debugging, should hide in production)

**Simple explanation:** When someone signs up, this function checks all their info is correct, creates their account in the database, and if they're a shop owner, also creates their shop. Customers get an email to confirm their address, while traders wait for an admin to approve them.

##### `login(Request $request)` — Lines 119-167
**Purpose:** Authenticates a user and starts a session.

**Logic:**
1. Validates email (required, valid email) and password (required)
2. Finds user by email
3. Verifies password with `Hash::check()`
4. **Status checks:**
   - If `status === 'pending'` → 403 with appropriate message (customer: verify email, trader: wait for approval)
   - If `status === 'rejected'` → 403 with "Your account has been rejected"
5. If all checks pass → `Auth::login($user)` (Laravel session-based auth)
6. Returns JSON with success, user_id, and role
7. If password wrong → 401 "Invalid credentials"

##### `apexLogin(Request $request)` — Lines 169-211
**Purpose:** Login specifically for integration with Oracle APEX (external system).

**Differences from regular login:**
- Case-insensitive email lookup (`whereRaw('LOWER(email) = ?')`)
- Only allows traders with `status = 'active'`
- Returns trader_id, shop_id, shop_name, trader_name (no session creation)
- Used by external APEX application to authenticate traders

##### `verifyEmail(Request $request)` — Lines 213-234
**Purpose:** Verifies customer email via token from verification link.

**Logic:**
1. Gets `token` query parameter from URL
2. If no token → redirect to login with error
3. Finds user by verification_token
4. If not found → redirect to login with error
5. Updates user: `is_active = 1`, `status = 'active'`, clears `verification_token`
6. Redirects to login with success message

##### `logout(Request $request)` — Lines 236-253
**Purpose:** Logs out user, invalidates session, regenerates CSRF token.

**Logic:**
- Calls `Auth::logout()`
- If request has session → invalidate and regenerate token
- If JSON request → return JSON success
- If web request → redirect to homepage

##### `profile(Request $request)` — Lines 255-281
**Purpose:** Returns authenticated user's profile data as JSON.

**Logic:**
- Checks if user is authenticated (401 if not)
- Returns user data: id, first_name, last_name, email, phone, address, city, postcode, role

---

#### `app/Http/Controllers/TraderController.php`
**Lines:** 1-987 (largest file)

**Purpose:** Central controller for all trader functionality - dashboard, product management, order management, shop management, and admin functions.

**Private helper method:**

##### `getTraderShop()` — Lines 18-26
```php
private function getTraderShop()
{
    $user = Auth::user();
    if (! $user || ! in_array($user->role, ['trader', 'admin'])) {
        return null;
    }
    return Shop::where('trader_id', $user->user_id)->first();
}
```
- Gets authenticated user
- Returns null if not trader or admin
- Returns the shop owned by this trader
- This method is used by almost every other method to verify authorization

**View routes:**

##### `dashboard()` — Lines 30-35
Returns trader dashboard view with shop data.

##### `productsPage()` — Lines 37-41
Returns product management view.

##### `ordersPage()` — Lines 43-47
Returns order management view.

##### `profilePage()` — Lines 49-54
Returns profile view with shop + user data.

##### `changePassword()` — Lines 56-77
Validates current password, updates to new password.

**API: Dashboard**

##### `getDashboardStats()` — Lines 81-218
**Purpose:** Returns comprehensive dashboard statistics.

**Key feature:** Uses `ini_set('display_errors', '0')` to suppress PHP warnings (especially Oracle grammar notices) from polluting JSON response.

**Stats calculated:**
1. `total_products` - Active products count for this shop
2. `low_stock_count` - Products with stock < 10
3. `pending_orders` - Orders with status 'paid' or 'pending'
4. `total_orders` - Total distinct orders containing this shop's products
5. `total_revenue` - Sum of item_price × quantity for paid/ready/collected orders
6. `order_status` - Breakdown of orders by status (grouped count)
7. `weekly_orders` - Daily order count for last 7 days (uses Oracle `TRUNC()` function)
8. `recent_orders` - Last 5 orders with customer name and item count

**Error handling:** Catches exceptions, logs them, returns user-friendly message (with debug details if APP_DEBUG=true). `finally` block restores `display_errors` setting.

**API: Sensor/Temperature**

##### `getTemperatureData()` — Lines 222-260
- Gets latest sensor reading for this shop
- Gets 24-hour history of readings
- Returns both in JSON

**API: Products**

##### `getProducts()` — Lines 264-284
- Joins products with categories and discounts
- Filters by shop_id
- Returns all products ordered by creation date

##### `getProduct($id)` — Lines 286-310
- Gets single product by ID, ensuring it belongs to this shop

##### `addProduct(Request)` — Lines 312-371
- Validates product fields (name, price, category, stock, etc.)
- Uses Oracle sequence: `SELECT PRODUCTS_PRODUCT_ID_SEQ.NEXTVAL FROM DUAL`
- Inserts product with shop_id
- Increments shop's `total_item` count

##### `updateProduct(Request, $productId)` — Lines 373-421
- Verifies product belongs to this shop
- Validates and updates all product fields
- Sets `update_date` to now

##### `deleteProduct($productId)` — Lines 423-444
- Soft delete: sets `is_active = 0` and `update_date`
- Does NOT actually delete the record

**API: Orders**

##### `getOrders(Request)` — Lines 448-528
- Joins order_items, orders, users, products
- Filters by shop_id
- Optional filters: `status`, `date`
- Groups items by order_id
- Returns nested structure: order → customer info → items array

##### `updateOrderStatus(Request, $orderId)` — Lines 530-557
- Validates status (pending/paid/ready/collected/cancelled)
- Verifies order belongs to this shop
- Updates order status

**API: Shop**

##### `createShop(Request)` — Lines 561-605
- Only for traders (not admin)
- Checks if trader already has a shop
- Validates shop fields (name, type, etc.)
- Creates shop with `is_active = 1`

##### `getShopInfo()` — Lines 609-617
Returns shop data for authenticated trader.

##### `updateShopInfo(Request)` — Lines 619-639
Updates shop details (name, description, email, contact, image).

**API: Categories**

##### `getCategories()` — Lines 643-650
Returns all product categories (id + name).

**API: Image Upload**

##### `uploadImage(Request)` — Lines 654-685
- Validates file is an image (jpeg, png, jpg, gif, webp) max 5MB
- Stores in `storage/app/public/products/`
- Returns public URL `/storage/...`

**API: Discount Management**

##### `setDiscount(Request, $productId)` — Lines 689-732
- Verifies product belongs to trader
- Validates discount_percentage (must be 5,10,15,20,25,30,35,40,45,50)
- Upserts: updates if exists, inserts if new

##### `removeDiscount(Request, $productId)` — Lines 734-758
- Verifies product ownership
- Deletes discount record

**ADMIN: Trader Management**

##### `checkAdminAccess(Request)` — Lines 779-792
**Purpose:** Checks if request is from an admin user or has valid admin token.

Two methods:
1. User logged in with role 'admin'
2. `X-Admin-Token` header or `admin_token` query param matches `ADMIN_API_TOKEN` env value

**Why?** To allow Oracle APEX application to make admin API calls without user session.

##### `getTradersForAdmin(Request)` — Lines 794-821
- Lists all traders with their shop info
- Joins users with shops
- Returns user_id, name, email, phone, status, shop info

##### `acceptTrader(Request, $id)` — Lines 823-867
- Updates user status to 'active', is_active to 1
- Activates trader's shop
- Sends approval email
- Uses DB transaction for atomicity

##### `rejectTrader(Request, $id)` — Lines 869-913
- Updates user status to 'rejected'
- Deactivates shop
- Sends rejection email
- Uses DB transaction

##### `deleteTrader(Request, $id)` — Lines 915-943
- Deletes shop record first (foreign key constraint)
- Then deletes user record
- Uses DB transaction

##### `sendTraderNotification(Request, $id)` — Lines 947-986
- Checks trader's current status
- Sends appropriate email (approval if active, rejection if rejected)
- Used by APEX after status change

---

#### `app/Http/Controllers/ProductController.php`
**Lines:** 1-190

**Purpose:** Public-facing product browsing endpoints.

**Methods:**

##### `all()` — Lines 11-40
- Joins products with shops, categories, discounts
- Only active products (`is_active = 1`)
- Calculates `effective_price` considering discount
- Returns all products

**Key query detail:**
```sql
CASE WHEN discount.discount_percentage IS NOT NULL 
  THEN ROUND(products.price * (1 - discount.discount_percentage / 100), 2) 
  ELSE products.price 
END as effective_price
```
This SQL CASE statement calculates the discounted price. If a discount exists, subtracts discount_percentage% from the price. Otherwise uses original price.

##### `categories()` — Lines 42-49
Returns all product categories.

##### `byCategory($categoryId)` — Lines 51-68
Returns products filtered by category.

##### `byShop($shopId)` — Lines 70-87
Returns products filtered by shop.

##### `show($productId)` — Lines 89-111
Returns single product with full details.
Returns 404 if not found.

##### `featured(Request)` — Lines 113-131
Returns latest products with optional limit (default 4).

##### `search(Request)` — Lines 133-154
- Takes `q` query parameter
- Searches in product_name, description, and shop_name using LIKE
- Returns matching active products

##### `reviews($productId)` — Lines 156-174
- Returns all reviews for a product with user names
- Also returns total review count

##### `addReview(Request, $productId)` — Lines 176-189
- Creates a review for the product
- Stores comment from authenticated user

---

#### `app/Http/Controllers/CartController.php`
**Lines:** 1-313

**Purpose:** Cart operations for authenticated users (database-backed).

**Methods:**

##### `get()` — Lines 14-95
- Finds user's cart (or returns empty if none)
- Joins cart_product with products, shops, discounts
- Calculates totals: per-item line total, per-shop subtotal, grand total
- Returns items array + totals object

**Calculation logic (lines 60-83):**
```
foreach item:
    effectivePrice = item.price (minus discount)
    lineTotal = effectivePrice × quantity
    itemCount += quantity
    totalAmount += lineTotal
    shopTotals[shop_name] += lineTotal
```

##### `add(Request)` — Lines 97-158
- Validates product_id and quantity (1-99)
- Checks product exists and is active
- Checks stock > 0
- Creates cart if not exists (`firstOrCreate`)
- Checks if product already in cart → increment quantity
- Checks new quantity doesn't exceed stock
- Returns success/error

##### `remove(Request)` — Lines 160-179
- Uses subquery to find cart_id for user
- Deletes cart_product record for the product

##### `update(Request)` — Lines 181-251
- If quantity ≤ 0 → remove from cart
- If cart item doesn't exist → add new
- Validates stock availability
- Updates quantity

##### `mergeGuestCart(Request)` — Lines 253-313
- Gets guest cart from session (`session()->pull('guest_cart')`)
- For each guest item:
  - Checks product exists and is in stock
  - If already in DB cart → adds quantities (capped at stock)
  - If new → creates cart_product record
- Clears guest cart from session
- Uses DB transaction for atomicity

---

#### `app/Http/Controllers/GuestCartController.php`
**Lines:** 1-236

**Purpose:** Cart operations for non-authenticated users (session-based).

**Key difference from CartController:** Stores cart data in Laravel session as an associative array: `{ product_id: quantity }`

**Private methods:**
- `getSessionCart()` — reads `guest_cart` from session, defaults to `[]`
- `saveSessionCart($cart)` — writes `guest_cart` to session

**Methods:**

##### `get()` — Lines 21-107
- Reads session cart
- Fetches product details for all items in cart
- Calculates totals (same logic as CartController)
- Returns items with guest_* IDs

##### `add(Request)` — Lines 109-155
- Validates with Validator facade (not $request->validate)
- Checks product exists, active, in stock
- Updates quantity in session array
- Checks stock limit

##### `remove(Request)` — Lines 157-177
- Removes product from session cart array
- Uses `unset()`

##### `update(Request)` — Lines 179-222
- If quantity ≤ 0 → remove
- Updates quantity in session
- Checks stock limit

##### `clear()` — Lines 224-228
- Removes entire guest_cart from session

##### `count()` — Lines 230-235
- Returns sum of all quantities in cart

---

#### `app/Http/Controllers/OrderController.php`
**Lines:** 1-379

**Purpose:** Collection slot availability and order placement.

##### `slots()` — Lines 17-48
**Purpose:** Returns available collection slots.

**Logic:**
1. Defines cutoff = now + 24 hours (orders must be 24+ hours ahead)
2. Time slots: 10-13, 13-16, 16-19
3. Allowed days: Wednesday, Thursday, Friday
4. Calculates this Monday, next Monday
5. Calls `weekSlots()` for this week
6. If no slots available this week → try next week
7. Sorts slots by date then time

##### `weekSlots($weekMonday, $cutoff, $times, $allowedDays)` — Lines 51-97
**Purpose:** Generates slot objects for a given week.

**Logic:**
1. Gets existing slots from DB for the week
2. Loops through Monday-Sunday
3. Skips days not in allowedDays
4. For each time slot:
   - Creates Carbon datetime for this slot
   - Checks if slot is ≥ 24 hours from now (`isAvailable`)
   - Checks DB: available spots = max_orders - current_orders (default 20)
   - Creates slot object with date, day, time, available_spots, is_available

##### `place(Request)` — Lines 99-303
**Purpose:** Places an order (critical business logic).

**Step-by-step:**
1. Validates: slot_date, slot_time, payment_method (stripe/paypal), total_amount
2. Validates day (Wed-Fri only)
3. Validates time (24h ahead minimum)
4. Checks slot capacity (max 20 orders)
5. Gets cart with items (joins products, discounts)
6. **DB Transaction begins:**
   a. **Row-level locking:** `lockForUpdate()` on products to prevent race conditions
   b. **Stock validation:** Each product must exist, have stock > 0, and have enough stock
   c. **Slot management:** Create new slot or increment existing slot's current_orders
   d. **Order creation:** Insert into orders table with status='paid'
   e. **Order items:** For each cart item, insert into order_items, decrement product stock
   f. **Payment record:** Insert into payment table
   g. **Cart cleanup:** Delete cart_product records, delete cart
7. **Send confirmation email** (wrapped in try-catch)
8. Returns order_id on success
9. On any error → full rollback

**Why row locking?** Prevents two users from ordering the same last item simultaneously. `lockForUpdate()` places an exclusive lock on the selected rows until the transaction completes.

##### `myOrders()` — Lines 305-328
Returns authenticated user's orders ordered by date descending.

##### `details($orderId)` — Lines 330-361
Returns single order with items, verifying ownership.

##### `items($orderId)` — Lines 363-378
Returns items for a specific order.

---

#### `app/Http/Controllers/PayPalController.php`
**Lines:** 1-356

**Purpose:** Handles PayPal payment flow.

**Dependency Injection:** Receives `PayPalService` via constructor.

##### `create(Request)` — Lines 25-140
**Purpose:** Initiates a PayPal payment.

**Logic:**
1. Same validations as OrderController.place (slot, date, stock checks)
2. Creates PayPal order via `PayPalService::createOrder()`
3. Stores pending data in session: `paypal_pending` with user_id, paypal_order_id, slot info, total
4. Extracts approval_url from PayPal response
5. Returns approval_url to frontend

##### `success(Request)` — Lines 142-348
**Purpose:** Handles PayPal return (after user approves payment).

**Logic:**
1. Gets `token` from query params (PayPal order ID)
2. Checks session for matching `paypal_pending` data
3. If user not authenticated → logs in via `Auth::loginUsingId()` (restores session)
4. Captures PayPal order via `PayPalService::captureOrder()`
5. Verifies status is 'COMPLETED'
6. **Same order creation logic as OrderController.place** (slot, order, items, payment, cart cleanup)
7. Sends confirmation email
8. Clears `paypal_pending` session
9. Redirects to `/order-confirmation?order_id=...`

**Key security:** Validates that the PayPal order ID in the callback matches the stored session data to prevent CSRF/token swapping.

##### `cancel(Request)` — Lines 350-355
Clears pending session and redirects to checkout with error message.

---

#### `app/Http/Controllers/ShopController.php`
**Lines:** 1-50

**Purpose:** Public shop browsing.

##### `all()` — Lines 9-28
- Joins shops with users (for trader name)
- Only active shops
- Includes product_count subquery (COUNT of active products)

##### `show($shopId)` — Lines 30-49
- Single shop with trader details
- 404 if not found

---

#### `app/Http/Controllers/PaymentController.php`
**Lines:** 1-55

**Purpose:** Payment processing and history (non-PayPal).

##### `process(Request)` — Lines 11-41
- Creates payment record
- Updates order status to 'paid'

##### `history()` — Lines 43-54
- Returns user's payment history with order details

---

#### `app/Http/Controllers/ReviewController.php`
**Lines:** 1-80

**Purpose:** Review submission with validation.

##### `store(Request)` — Lines 12-61
**Strict validation:**
1. User must be authenticated
2. Validates: product_id, item_id (specific order item), comment
3. Verifies item belongs to user (joins order_items with orders)
4. **Can only review collected orders** (status must be 'collected')
5. **One review per item** (checks for existing review)
6. Generates review_id via Oracle sequence
7. Creates review record

##### `check($itemId)` — Lines 63-79
- Checks if user has already reviewed a specific item
- Returns boolean `reviewed` and the review data

---

#### `app/Http/Controllers/WishlistController.php`
**Lines:** 1-161

**Purpose:** Wishlist CRUD operations.

##### `getWishlist()` — Lines 15-64
- Gets user's wishlist with product details
- Joins with products, shops, discounts
- Calculates effective_price
- Limit 50 items
- Returns empty array on error (graceful degradation)

##### `addToWishlist(Request)` — Lines 66-116
- Validates product_id
- Creates wishlist if not exists
- Checks duplicate before adding
- Updates wishlist item count
- Note: `wishlist_id` is NOT auto-incremented (no sequence) - this is a potential issue

##### `removeFromWishlist(Request)` — Lines 118-160
- Finds wishlist_product by ID
- Verifies ownership (wishlist belongs to user)
- Deletes and updates count

---

#### `app/Http/Controllers/SensorReadingController.php`
**Lines:** 1-72

**Purpose:** Store and retrieve IoT temperature sensor data.

##### `store(Request)` — Lines 11-46
**Security:** Validates `device_key` against config value
- If key doesn't match → 401 Unauthorized
- Validates temperature (-50 to 100), humidity (0-100), heat_index (-50 to 100)
- Validates shop_id exists
- Inserts reading with timestamp

##### `latest($shopId)` — Lines 48-60
Returns most recent sensor reading for a shop.

##### `history($shopId, $hours = 24)` — Lines 62-71
Returns sensor readings for a shop within specified hours.

---

#### `app/Http/Controllers/ProfileController.php`
**Lines:** 1-176

**Purpose:** Customer profile management.

##### `show()` — Lines 17-24
Returns profile view (redirects to login if not authenticated).

##### `update(Request)` — Lines 29-114
- Validates: first_name, last_name, email, phone, address_line1/2, city, postcode
- **Email uniqueness check:** If email changed, verifies no other user has it
- Updates user table directly via DB facade
- Re-fetches user and updates Auth session with `Auth::setUser()`

##### `deactivate(Request)` — Lines 119-151
- Sets `is_active = 0`
- Logs user out

##### `changePassword(Request)` — Lines 153-175
- Validates current password matches
- Updates to new hashed password

---

### 7.2 MODELS

All models share common traits:
- `$incrementing = false` (except Cart, CartProduct) - Oracle uses sequences
- `$keyType = 'int'`
- `$timestamps = false`
- Protected `$fillable` array for mass assignment

#### `User.php` — 72 lines
- **Table:** `users` | **Primary Key:** `user_id`
- **Custom auth:** Overrides `getAuthPassword()` to return `password_hash` column
  - By default Laravel uses `password` column; this maps to `password_hash`
- **Hidden:** `password_hash`, `remember_token` (never exposed in JSON)
- **Casts:** `email_verified_at` as datetime

#### `Shop.php` — 34 lines
- **Relationships:**
  - `trader()` → belongsTo(User::class, 'trader_id')
  - `products()` → hasMany(Product::class, 'shop_id')

#### `Product.php` — 45 lines
- **Relationships:**
  - `shop()` → belongsTo(Shop::class)
  - `category()` → belongsTo(ProductCategory::class)
  - `discounts()` → hasMany(Discount::class)
  - `reviews()` → hasMany(Review::class)

#### `ProductCategory.php` — 25 lines
- **Relationship:** `products()` → hasMany(Product::class)

#### `Order.php` — 44 lines
- **Relationships:**
  - `user()` → belongsTo(User::class)
  - `items()` → hasMany(OrderItem::class)
  - `payments()` → hasMany(Payment::class)
  - `collectionSlot()` → belongsTo(CollectionSlot::class)

#### `OrderItem.php` — 35 lines
- **Relationships:** order(), product(), shop()

#### `Cart.php` — 36 lines
- **Auto-incrementing:** true (standard Laravel)
- **Relationships:** user(), items() → CartProduct, products() → belongsToMany via pivot

#### `CartProduct.php` — 30 lines
- **Auto-incrementing:** true
- **Relationships:** cart(), product()

#### `Wishlist.php` — 30 lines
- **Relationships:** user(), products() → belongsToMany

#### `WishlistProduct.php` — 30 lines
- **Relationships:** wishlist(), product()

#### `Discount.php` — 25 lines
- **Relationship:** product() → belongsTo

#### `Payment.php` — 33 lines
- **Relationships:** user(), order()

#### `CollectionSlot.php` — 28 lines
- **Relationship:** orders() → hasMany

#### `Review.php` — 40 lines
- **Relationships:** user(), product(), order(), item()

#### `SensorReading.php` — 21 lines
- **Relationship:** shop() → belongsTo

---

### 7.3 SERVICES

#### `PayPalService.php` — 92 lines

**Purpose:** Wrapper for PayPal REST API v2.

**Configuration:** Reads from `config/paypal.php`:
- `client_id`, `secret` for authentication
- `mode` (sandbox/live) determines base_url
- `currency` (default USD)

**Methods:**

##### `getAccessToken(): string`
- POST to `/v1/oauth2/token` with Basic Auth (client_id:secret)
- Uses `grant_type=client_credentials`
- Returns access_token string

##### `createOrder(float $amount, string $returnUrl, string $cancelUrl): array`
- POST to `/v2/checkout/orders`
- Intent: CAPTURE
- Purchase unit with amount (currency_code + value)
- Payment source with experience_context (return/cancel URLs)
- Throws exception on failure

##### `captureOrder(string $paypalOrderId): array`
- POST to `/v2/checkout/orders/{id}/capture`
- Empty body `{}`
- Throws exception on failure

**Error handling:** Logs full response body on failure, throws exception with PayPal error message.

---

### 7.4 MIDDLEWARE

#### `RedirectTraderFromCustomer.php` — 20 lines

```php
public function handle(Request $request, Closure $next): Response
{
    if (Auth::check() && in_array(Auth::user()->role, ['trader', 'admin'])) {
        return redirect('/trader/dashboard');
    }
    return $next($request);
}
```

**Logic:** If user is logged in AND has role 'trader' or 'admin' → redirect to trader dashboard. Otherwise, let the request proceed normally.

**Purpose:** Prevents traders from accidentally accessing customer pages (cart, checkout, etc.). Traders have their own separate dashboard interface.

---

### 7.5 MAIL CLASSES

All mail classes follow Laravel's Mailable pattern:
- Extend `Mailable`
- Use `Queueable, SerializesModels` traits
- Define public properties (automatically available to Blade view)
- `envelope()` method sets email subject
- `content()` method specifies Blade view

#### `CustomerRegistered.php`
- **Subject:** "Verify Your Email – CleckCollect"
- **View:** `emails.customer-registered`
- **Data:** $user, $verificationUrl (generated in constructor)

#### `OrderConfirmed.php`
- **Subject:** "Order Confirmed – CleckCollect"
- **View:** `emails.order-confirmed`
- **Data:** $user, $orderId, $totalAmount, $collectionDate, $collectionSlot, $items

#### `TraderApproved.php`
- **Subject:** "Your Trader Account Has Been Approved – CleckCollect"
- **View:** `emails.trader-approved`
- **Data:** $user

#### `TraderRejected.php`
- **Subject:** "Your Trader Account Registration – CleckCollect"
- **View:** `emails.trader-rejected`
- **Data:** $user

#### `TraderRegistered.php`
- **Subject:** "Welcome to CleckCollect – Your Trader Account is Active"
- **View:** `emails.trader-registered`
- **Data:** $user, $shopName

---

### 7.6 ROUTES

#### `web.php` — 136 lines
Web routes handle page rendering (Blade views) and session-based operations.

**Key patterns:**
- Closure-based routes for simple page rendering: `Route::get('/page', fn() => view('page'))`
- Controller methods for complex logic: `[Controller::class, 'method']`
- Route groups with middleware: `Route::middleware(['auth', 'trader.redirect'])->group(...)`
- Route prefixes for organization: `Route::prefix('trader')->group(...)`

**Route naming:** All routes have `->name()` for easy URL generation in Blade.

#### `api.php` — 99 lines
API routes handle data operations returning JSON.

**Key patterns:**
- All wrapped in `web` middleware group for session cookie support
- Nested middleware groups for auth-protected routes
- RESTful style: GET for retrieval, POST for creation, PUT for updates, DELETE for removal

#### `console.php` — 11 lines
```php
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('traders:send-notifications')->everyMinute();
```

**Scheduled task:** `traders:send-notifications` runs every minute (sends pending trader notifications).

---

### 7.7 CONFIGURATION FILES

#### `config/app.php`
- `name` → from env `APP_NAME`
- `env` → from env `APP_ENV` (local/production)
- `debug` → from env `APP_DEBUG`
- `url` → from env `APP_URL`
- **Custom:** `sensor_device_key` → from env `SENSOR_DEVICE_KEY` (used to authenticate IoT sensor requests)

#### `config/auth.php`
- Default guard: `web` (session-based)
- User provider: Eloquent with `App\Models\User`
- Password reset configuration

#### `config/database.php`
- Default connection: from env `DB_CONNECTION` (likely 'oracle')
- Multiple connection types configured: sqlite, oracle, mysql, mariadb, pgsql, sqlsrv
- Oracle configuration uses `yajra/laravel-pdo-via-oci8` driver

#### `config/paypal.php`
- `mode`: sandbox/live
- `client_id`, `secret`: PayPal API credentials
- `currency`: USD (configurable)
- Sandbox/Live base URLs

#### `config/cors.php`
- Paths: `api/*`
- Allowed methods: `*`
- Allowed origins: localhost:8443, cleckcollect.test
- Credentials: false

#### `config/session.php`
- Driver: database
- Lifetime: 120 minutes
- Cookie: Laravel naming convention
- Same-site: lax

#### `config/oracle.php`
- Oracle-specific connection settings
- NLS session variables for date/time format

---

### 7.8 BOOTSTRAP FILES

#### `bootstrap/app.php` — 36 lines
**Purpose:** Configure Laravel application.

**Configuration:**
1. **Routes:** web.php, api.php, console.php (+ health route at `/up`)
2. **Middleware aliases:** `trader.redirect` → `RedirectTraderFromCustomer`
3. **CSRF exceptions:** Specific routes excluded from CSRF protection (API endpoints that external systems call)

#### `bootstrap/providers.php` — 5 lines
Registers only `AppServiceProvider`.

---

### 7.9 IoT / DHT22 SENSOR FILES

#### `Dht22/Dht22.ino` — Arduino Sketch (71 lines)

**Purpose:** Reads temperature and humidity from DHT22 sensor and outputs via Serial.

**Components:**
- DHT22 sensor connected to pin 2
- Reads every 3 seconds (delay(3000))

**Output format:**
```
Humidity: 45.20%  Temperature: 22.30°C 72.14°F  Heat index: 21.50°C 70.70°F
```

**Functions:**
- `setup()`: Initializes serial (9600 baud) and DHT sensor
- `loop()`: Reads humidity, temperature (C + F), computes heat index, prints to serial, waits 3 seconds
- Error handling: `isnan()` check for failed readings

#### `Dht22/read-sensor.php` — PHP Serial Reader (147 lines)

**Purpose:** Reads Arduino serial output via COM port and POSTs to Laravel API.

**Usage:**
```
php Dht22/read-sensor.php --port=COM3 --url=http://localhost:8000 --key=your-key --shop=1
```

**Logic:**
1. Parses CLI options
2. Reads APP_URL from .env file if no URL provided
3. Opens COM port (with special handling for COM7+ on Windows: `\\.\COM7`)
4. Continuously reads serial data in non-blocking mode
5. Parses each line with regex:
   - `Temperature: (\d+\.\d+)°C`
   - `Humidity: (\d+\.\d+)%`
   - `Heat index: (\d+\.\d+)°C`
6. POSTs parsed data to `/api/sensor/reading` via `file_get_contents()` with stream context

**Key functions:**
- `postReading()` - Sends JSON payload to API
- `parseReading()` - Extracts temperature, humidity, heat index from serial line using regex

#### `Dht22/post-reading.php` — Helper Script (68 lines)

**Purpose:** Called by PowerShell script to POST a single reading.

**Arguments:** url, device_key, shop_id, temperature, [humidity], [heat_index]

**Method:** Uses cURL to POST to API endpoint.

---

### 7.10 PUBLIC FILES

#### `public/index.php`
Laravel's front controller - entry point for all HTTP requests. Bootstraps the application.

#### `public/js/main.js` — 712 lines
Client-side JavaScript with class-based architecture (detailed in section 5).

#### `public/css/style.css`
Main stylesheet with custom CSS variables, responsive design, component styles.

#### `public/images/`
- `CleckCollect.svg` - SVG logo
- `butcher.png`, `greengorcer.png`, `fishmonger.png`, `Bakery.png`, `delicatessen.png` - Category icons
- `herosection.png` - Hero background image

---

### 7.11 EMAIL VIEWS

#### `emails/customer-registered.blade.php`
- HTML email with teal header
- Verification button linking to `$verificationUrl`
- Clean, responsive design

#### `emails/order-confirmed.blade.php`
- Order confirmation with details table
- Shows: Order ID, Collection Date, Collection Slot
- Item table with product name, quantity, price, subtotal
- Total paid amount
- "View My Orders" button

#### `emails/trader-approved.blade.php`
- Congratulations message
- Login button linking to `/login`

#### `emails/trader-rejected.blade.php`
- Red header (distinct from approval)
- Contact us message

---

## 8. FUNCTIONAL MODULES

### 8.1 Login Module
**Files involved:** `AuthController.php`, `login.blade.php`, `main.js`

**Flow:**
1. User fills email + password in login form
2. JavaScript sends POST to `/api/auth/login`
3. `AuthController@login` validates credentials
4. Checks user status (pending/rejected/active)
5. Calls `Auth::login()` to create session
6. Frontend checks role → redirects accordingly:
   - Customer → `/dashboard`
   - Trader/Admin → `/trader/dashboard`
7. Guest cart items are merged into user's database cart

**Status handling:**
- Pending customer: "Verify your email"
- Pending trader: "Waiting for admin approval"
- Rejected: "Registration rejected"

### 8.2 Registration Module
**Files involved:** `AuthController.php`, `signup.blade.php`, `signup/customer.blade.php`, `signup/trader.blade.php`

**Customer flow:**
1. Fills registration form
2. POST to `/api/auth/register` with role='customer'
3. User created with `status='pending'`, `is_active=0`
4. Verification email sent with token link
5. User clicks link → `AuthController@verifyEmail` → activates account

**Trader flow:**
1. Fills registration with shop details
2. POST to `/api/auth/register` with role='trader'
3. User + Shop created (both inactive)
4. **Shop type limit:** Only 2 shops per type allowed (enforced in lines 38-48)
5. Admin reviews pending traders → approves/rejects
6. Trader receives email notification

### 8.3 Dashboard Module
**Customer dashboard:** Order history, quick links
**Trader dashboard:** Full analytics with Chart.js:
- Stats cards: total products, low stock, pending orders, revenue
- Order status distribution (pie chart)
- Weekly orders trend (line chart)
- Recent orders table
- Temperature sensor display

### 8.4 CRUD Module (Products)
**Create:** Modal form → POST `/trader/api/products` → validates → uses Oracle sequence → inserts → increments shop total_item
**Read:** GET `/trader/api/products` → joins with categories, discounts
**Update:** Modal form → PUT `/trader/api/products/{id}` → validates → updates
**Delete:** DELETE `/trader/api/products/{id}` → soft delete (is_active=0)

**Image upload:** POST `/trader/api/products/image` → validates image → stores in storage/app/public/products/ → returns URL

### 8.5 Search/Filter Module
**Products search:** GET `/api/products/search?q=term`
- Searches in product_name, description, shop_name
- Uses SQL LIKE with wildcards

**Category filter:** GET `/api/products/category/{id}`
**Shop filter:** GET `/api/products/shop/{id}`

### 8.6 Approval Workflow (Trader Registration)
1. Trader registers → status='pending'
2. Admin views pending traders via `/trader/api/admin/traders`
3. Admin approves → status='active', is_active=1, shop activated, email sent
4. Admin rejects → status='rejected', shop deactivated, email sent
5. Admin can delete trader entirely (removes shop + user)

### 8.7 Admin Functionality
**Access control:** Two methods:
1. Logged in as admin (role='admin')
2. API token (`X-Admin-Token` header or `admin_token` query param)

**Admin capabilities:**
- List all traders with shop info
- Accept/reject trader registrations
- Send notification emails
- Delete traders

### 8.8 Session Handling
- **Login:** Laravel session-based auth via `Auth::login()`
- **Guest cart:** Session-based (`guest_cart` key in Laravel session)
- **PayPal pending:** Session-based (`paypal_pending` with order details)
- **Logout:** `Auth::logout()` + session invalidation + CSRF token regeneration
- **Session driver:** Database (config/session.php)

### 8.9 Custom Logic

**Shop type limit (AuthController.php:38-48):**
```php
if ($role === 'trader' && !empty($validated['shop_type'])) {
    $typeCount = DB::table('shops')->where('shop_type', $validated['shop_type'])->count();
    if ($typeCount >= 2) {
        // Reject: "Only 2 X shops allowed"
    }
}
```
**Why?** Ensures marketplace diversity - prevents too many of the same shop type.

**Status notification system (console.php, TraderController.php):**
- Scheduled task `traders:send-notifications` runs every minute
- `sendTraderNotification()` checks trader's current status and sends appropriate email
- Used by Oracle APEX after status change

**Admin API token authentication (TraderController.php:779-792):**
- Allows external APEX application to make admin API calls
- Checks `X-Admin-Token` header or `admin_token` query parameter against `ADMIN_API_TOKEN` env variable

---

## 9. EXECUTION FLOW

### Entry Point
```
Browser Request → public/index.php → bootstrap/app.php → HTTP Kernel → Routes → Controller
```

### Complete Order Placement Flow (detailed)
```
1. User clicks "Place Order" on checkout page
2. JavaScript sends POST /api/orders/place { slot_date, slot_time, payment_method, total_amount }
3. web middleware (session) + auth middleware runs
4. Route matches OrderController@place
5. Validates: date format, time slot (10-13/13-16/16-19), payment method, total amount
6. Validates day: Wednesday/Thursday/Friday only
7. Validates time: must be >= 24 hours from now
8. Checks slot capacity: < 20 orders
9. Gets user's cart with all items
10. DB transaction begins
11. Locks product rows (lockForUpdate) - prevents race conditions
12. Validates each product: exists, in stock, enough stock
13. Creates or updates collection slot (increments current_orders)
14. Creates order record (status='paid')
15. For each cart item:
    - Creates order_item record (uses Oracle sequence)
    - Decrements product stock
16. Creates payment record
17. Deletes cart_product records and cart
18. Commits transaction
19. Sends order confirmation email
20. Returns JSON { success: true, order_id: X }
```

### Data Flow Diagram
```
FRONTEND (Blade + JS)                  BACKEND (Laravel)                    DATABASE (Oracle)
        |                                    |                                    |
        |--- GET /api/products/featured ---->|                                    |
        |                                    |--- SELECT ... FROM products ------>|
        |<--- JSON products -----------------|                                    |
        |                                    |                                    |
        |--- POST /api/auth/register ------->|                                    |
        |                                    |--- INSERT INTO users ------------->|
        |                                    |--- INSERT INTO shops (if trader) ->|
        |<--- JSON success ------------------|                                    |
        |                                    |                                    |
        |--- POST /api/auth/login ---------->|                                    |
        |                                    |--- SELECT * FROM users ----------->|
        |                                    |--- Auth::login() (session) ------->|
        |<--- JSON { role, user_id } --------|                                    |
        |                                    |                                    |
        |--- POST /cart/session/add (guest)->|                                    |
        |                                    |--- Session: guest_cart[] (session)|
        |<--- JSON success ------------------|                                    |
        |                                    |                                    |
        |--- POST /api/cart/merge ---------->|                                    |
        |                                    |--- INSERT INTO cart_product ------>|
        |                                    |--- session()->forget(guest_cart) ->|
        |<--- JSON success ------------------|                                    |
        |                                    |                                    |
        |--- POST /api/orders/place --------->|                                    |
        |                                    |--- DB::beginTransaction()          |
        |                                    |--- SELECT ... FOR UPDATE ---------->|
        |                                    |--- INSERT INTO orders ------------->|
        |                                    |--- INSERT INTO order_items -------->|
        |                                    |--- UPDATE products (decrement) ---->|
        |                                    |--- INSERT INTO payment ------------>|
        |                                    |--- DELETE cart_product ------------>|
        |                                    |--- DELETE cart ---------------------|
        |                                    |--- DB::commit()                    |
        |<--- JSON { order_id } -------------|                                    |
```

---

## 10. VIVA/INTERVIEW PREPARATION

### Questions and Model Answers by Module

#### General Project Questions

**Q: What is CleckCollect?**
A: It's a Laravel-based e-commerce platform for local independent food traders. It enables click-and-collect ordering from multiple local shops like butchers, bakers, and greengrocers through a single platform.

**Q: What problem does it solve?**
A: Small local food traders lack digital presence and online ordering capabilities. Customers want convenience but also want to support local businesses. CleckCollect bridges this gap.

**Q: What is the tech stack?**
A: Laravel 11 (PHP), Oracle Autonomous Database (ATP), JavaScript (vanilla), Blade templating, PayPal API, Chart.js, and Arduino (DHT22) for IoT temperature monitoring.

**Q: Why Oracle database instead of MySQL?**
A: This was a university/enterprise requirement. Oracle provides robust ACID compliance, and the Autonomous Database offers cloud scalability. We use `yajra/laravel-pdo-via-oci8` driver for Laravel-Oracle integration.

**Q: What are the three user roles?**
A: Customer (browses and orders), Trader (manages products/orders/shop), Admin (approves/rejects traders, manages platform).

#### Authentication Module

**Q: How is authentication handled?**
A: Laravel's session-based authentication with a custom user provider. The User model overrides `getAuthPassword()` to use the `password_hash` column instead of the default `password` column.

**Q: Why did you use `password_hash` instead of default `password` column?**
A: The database schema was designed separately with Oracle, so the column name was already `password_hash`. We override `getAuthPassword()` in the User model to map to this custom column.

**Q: How does email verification work?**
A: When a customer registers, a verification token (64-character random string) is stored in the `verification_token` column. An email with a verification link is sent. When clicked, the token is matched in the database, and the user's status is updated to 'active'.

**Q: How does the trader approval flow work?**
A: Traders register with status='pending'. Admin views pending traders via the admin panel. Admin can accept (status→active, shop→active, sends approval email) or reject (status→rejected, shop→inactive, sends rejection email). Rejection and acceptance are wrapped in DB transactions.

**Q: What is the `apexLogin` for?**
A: It's a special login endpoint for Oracle APEX integration. It authenticates traders by email (case-insensitive) and returns trader/shop info as JSON. It doesn't create a Laravel session because APEX manages its own session.

#### Cart Module

**Q: How does the dual cart system work?**
A: We have two cart implementations:
1. **Guest cart** (`GuestCartController`): Stores cart as associative array in Laravel session (`{product_id: quantity}`)
2. **Authenticated cart** (`CartController`): Stores cart in database tables (cart + cart_product)

**Q: When and how does guest cart merge happen?**
A: When a guest user logs in, `CartController::mergeGuestCart()` is called. It reads the session guest_cart, adds each item to the database cart (combining quantities if the product already exists), and clears the guest cart from session. This happens within a DB transaction.

**Q: Why is cart merge important?**
A: Without merging, users would lose their cart items when logging in. This creates a seamless experience - guests can browse and add items, then log in and continue without losing selections.

**Q: How does the JavaScript `CartManager` know which cart API to call?**
A: The `cartApi(path)` method checks `isAuthenticated()` which reads the `data-authenticated` attribute on the `<body>` tag. If authenticated, it uses `/api/cart/` routes; otherwise `/cart/session/` routes.

#### Order Placement Module

**Q: Explain the order placement flow step by step.**
A: 
1. Validate slot date/time (Wed-Fri, 24+ hours ahead)
2. Check slot capacity (< 20 orders)
3. Get cart items with product details
4. Begin DB transaction
5. Lock product rows (`lockForUpdate` - prevents race conditions)
6. Verify each product: exists, in stock, enough stock
7. Create/update collection slot
8. Create order
9. Create order items & decrement stock
10. Create payment record
11. Delete cart
12. Commit transaction
13. Send confirmation email

**Q: Why do you use `lockForUpdate`?**
A: To prevent race conditions. If two users try to order the last item simultaneously, `lockForUpdate()` places an exclusive lock on the product rows until the transaction completes. Without this, both orders could succeed even though only one item was in stock.

**Q: What happens if an error occurs during order placement?**
A: The DB transaction is rolled back, reverting all changes. No partial orders are created. The error is logged, and the user receives an error message.

**Q: How are collection slots managed?**
A: Slots are only available Wednesday-Friday, with time ranges 10-13, 13-16, 16-19. Each slot has a max of 20 orders. The `slots()` method generates available slots for the current week (and next week if current week is full), ensuring orders must be placed at least 24 hours in advance.

#### PayPal Integration

**Q: How does PayPal payment work?**
A: 
1. User selects PayPal on checkout
2. `PayPalController@create` validates order, creates PayPal order via API
3. Returns approval URL → redirects user to PayPal
4. User approves payment on PayPal
5. PayPal redirects to `/api/paypal/success?token=ORDER_ID`
6. `PayPalController@success` captures the order, creates the order in our database

**Q: How do you handle the PayPal callback security?**
A: We store the PayPal order ID in session (`paypal_pending`) before redirecting. When PayPal calls back, we verify the token matches the stored ID. If mismatched or session expired, we reject the callback.

**Q: What happens if PayPal payment succeeds but database order creation fails?**
A: The DB transaction rolls back. The user is redirected to checkout with an error message. The PayPal payment is already captured, so the admin would need to manually handle refund. This is a known limitation - ideally we'd implement a compensation transaction.

#### Discount System

**Q: How are discounts implemented?**
A: Discounts are stored in a separate `discount` table with `discount_percentage` and `product_id`. When querying products, we LEFT JOIN the discount table and calculate `effective_price` using a CASE statement in SQL:
```sql
CASE WHEN discount_percentage IS NOT NULL 
  THEN ROUND(price * (1 - discount_percentage / 100), 2) 
  ELSE price END as effective_price
```

**Q: What discount values are allowed?**
A: Only 5, 10, 15, 20, 25, 30, 35, 40, 45, 50 (validated server-side). This prevents arbitrary values.

**Q: Can a product have multiple discounts?**
A: No, the discount table has a one-to-one relationship with products (one discount per product_id). Setting a new discount on a product that already has one updates the existing record.

#### Sensor/IoT Integration

**Q: How does the temperature sensor work?**
A: An Arduino with DHT22 sensor reads temperature, humidity, and heat index every 3 seconds. It outputs this data via USB Serial. A PHP script (`read-sensor.php`) reads the serial data and POSTs it to our API endpoint. The data is stored in `sensor_readings` table.

**Q: How is the sensor reading API secured?**
A: Each request must include a `device_key` that matches the `SENSOR_DEVICE_KEY` environment variable. This prevents unauthorized devices from posting readings.

**Q: How are sensor readings displayed?**
A: The trader dashboard fetches the latest reading and 24-hour history via `/trader/api/sensor/latest`. This data can be displayed as current temperature and trend chart.

#### Database Questions

**Q: Why use Oracle sequences instead of auto-increment?**
A: Oracle doesn't have MySQL-style AUTO_INCREMENT. We use sequences (SEQ_USER_ID, SEQ_SHOP_ID, etc.) with BEFORE INSERT triggers to auto-generate IDs. However, in our PHP code, we often manually calculate the next ID with `max(id) + 1` because the triggers don't always return the generated ID to Laravel.

**Q: What is the purpose of the `TRUNC` function in your queries?**
A: `TRUNC(orders.order_date)` removes the time portion of a timestamp, grouping orders by date. This is used in the weekly orders chart to count orders per day.

**Q: How do you handle the 2-shops-per-type limit?**
A: Before registering a trader, we count existing shops of the requested type. If ≥ 2 exist, we reject the registration. This is enforced in PHP (not a database constraint) so it can be changed flexibly.

**Q: Why does the `review` table reference both `order_id` and `item_id`?**
A: An order can have multiple items. We need to track which specific item was reviewed (item_id) to allow one review per item. The order_id is for convenience when viewing all reviews for an order. The `check()` method in ReviewController ensures each item can only be reviewed once.

#### Frontend Questions

**Q: How does the wishlist work for non-logged-in users?**
A: For guests, wishlist data is stored in the browser's `sessionStorage`. When the user clicks the heart icon, the product is saved to `sessionStorage` as a JSON array. When they log in, the guest wishlist is NOT automatically merged (unlike the cart), but they can view their session-based wishlist.

**Q: How does the JavaScript CartManager class work?**
A: CartManager encapsulates all cart operations. It has methods like getCart(), addToCart(), removeFromCart(), updateCartItem(), mergeOnLogin(). It determines the correct API path based on authentication status. It dispatches a custom 'cart-updated' event when the cart changes, allowing other components to react.

**Q: Why are global instances created with `var` instead of `const`?**
A: `var` makes the instances available in the global scope (window object), so they can be accessed from inline onclick handlers in Blade templates (e.g., `onclick="cart.addToCart(1)"`). `const` and `let` would be block-scoped and inaccessible from HTML attributes.

**Q: How does the mobile menu work?**
A: The navbar includes a hamburger button that toggles a mobile menu panel. JavaScript adds/removes 'open' classes and prevents body scrolling when the menu is open. Clicking any link in the menu automatically closes it.

#### Laravel-Specific Questions

**Q: Why do some routes exclude CSRF protection?**
A: Routes like `api/sensor/reading` (IoT sensor), `cart/session/*` (guest cart), and `api/auth/*` are excluded because they're called by external systems (Arduino, APEX) that can't obtain a CSRF token. This is configured in `bootstrap/app.php` via `$middleware->validateCsrfTokens(except: [...])`.

**Q: What is the `web` middleware group?**
A: Laravel's web middleware group includes session handling, CSRF protection, and cookie encryption. We wrap our API routes in `web` middleware so they have access to the session (needed for guest cart and authentication).

**Q: Why do you use `DB::table()` instead of Eloquent models in many places?**
A: The queries involve complex JOINs, subqueries, and raw SQL expressions (like the CASE statement for discounts). Using the query builder (`DB::table()`) gives us more control over the SQL. Eloquent models are used for simpler CRUD operations.

**Q: How does the `ini_set('display_errors', '0')` pattern work?**
A: Oracle driver sometimes outputs PHP notices/warnings (like "Oracle grammar not recognized") that can break JSON responses. We save the current display_errors setting, set it to '0', and restore it in a `finally` block. This ensures clean JSON output.

#### Middleware Questions

**Q: What does the `trader.redirect` middleware do?**
A: It checks if the authenticated user has role 'trader' or 'admin'. If so, it redirects them to `/trader/dashboard`. This prevents traders from accessing customer pages (cart, checkout, etc.) because traders use a completely different interface.

**Q: Why is this middleware needed?**
A: Without it, a trader could accidentally browse to customer pages and try to add products to cart, which wouldn't make sense for their role. The middleware enforces role-based separation of concerns.

---

## 11. SUMMARY AND CONCLUSION

### Overall Summary
CleckCollect is a comprehensive Laravel-based e-commerce platform designed for local food markets. It enables multiple independent traders to manage their online storefronts through a single platform, while customers can browse, order, and collect fresh local produce. The system features role-based access (customer/trader/admin), dual cart system (guest/authenticated), collection slot booking, PayPal payment processing, IoT temperature monitoring with Arduino, and a full analytics dashboard for traders.

### Important Learning Points
1. **Laravel session-based auth** with custom column mapping (`password_hash`)
2. **Role-based middleware** for separating customer and trader interfaces
3. **Dual cart system** with session-based guest cart and database-backed authenticated cart
4. **Transaction management** with row locking for concurrent order safety
5. **Oracle database integration** with sequences, triggers, and complex JOIN queries
6. **PayPal REST API** integration with session-based callback verification
7. **IoT sensor integration** with Arduino serial communication
8. **Blade templating** with dynamic JavaScript-driven content
9. **RESTful API design** with proper error handling and validation
10. **Soft delete patterns** for product removal instead of hard deletes

### Strengths
1. **Complete marketplace solution** - handles all aspects of local food e-commerce
2. **Role-based architecture** - clean separation of customer/trader/admin interfaces
3. **Robust order handling** - transactions + row locking prevent data corruption
4. **Guest-friendly** - users can browse and add to cart without registering
5. **IoT integration** - real-time temperature monitoring for food safety
6. **Comprehensive trader dashboard** - analytics, charts, order management
7. **Email notifications** - automated emails for registration, orders, approvals
8. **Discount management** - flexible percentage-based discounts
9. **Review system** - post-collection reviews ensure genuine feedback
10. **PayPal integration** - secure online payments

### Limitations
1. **No password reset** - forgot password feature is not implemented (link exists but goes nowhere)
2. **No search indexing** - product search uses simple LIKE queries, not full-text search
3. **Single image per product** - no product galleries
4. **No stock alert emails** - low stock warnings only shown in dashboard
5. **No cancellation** - customers cannot cancel orders themselves
6. **PayPal only** - Stripe payment method is listed but not fully integrated (placeholder)
7. **No pagination on some lists** - product lists don't have pagination
8. **Session-based guest cart limited** - cart is lost if session expires
9. **No mobile app** - web-only responsive design
10. **No multi-language support** - English only

### Future Improvements
1. **Password reset** - implement forgot/reset password flow
2. **Full-text search** - implement Elasticsearch or Oracle Text for better search
3. **Product galleries** - multiple images per product
4. **Stock alerts** - email/SMS notifications for low stock
5. **Customer cancellation** - allow cancellation within grace period
6. **Stripe integration** - complete Stripe payment implementation
7. **Pagination** - add pagination to product lists and orders
8. **Wishlist merge** - merge guest wishlist on login (like cart)
9. **Real-time notifications** - WebSocket/SSE for instant updates
10. **Progressive Web App** - convert to PWA for mobile access
11. **Multi-language** - Laravel localization for i18n
12. **Order tracking** - real-time order status tracking for customers
13. **Admin analytics** - comprehensive platform-wide analytics dashboard
14. **API documentation** - auto-generated API docs with Swagger/OpenAPI

---

*End of CleckCollect Complete Project Explanation*
*Generated for viva/presentation preparation*
