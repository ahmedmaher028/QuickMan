# QuickMan

QuickMan is a multi-store grocery delivery storefront and operations admin built with Laravel 13 and MySQL. It covers the full order flow for a network of neighborhood delivery hubs in Egypt: browsing the catalog, cart and checkout, scheduled or same-day delivery, wallet and cashback, order tracking, grouped offers, advertising banners, and an internal admin for catalog, dispatch, customers, stores and support.

The project is a portfolio-scale application, but it is put together like a production Laravel codebase: thin controllers, form requests, service classes, policies, observers, database transactions where money or stock moves, and feature tests for the paths that matter.

## Stack

- PHP 8.3+, Laravel 13
- MySQL 8 or MariaDB (SQLite is not used; tests run against a separate MySQL database)
- Blade templates with plain CSS and vanilla JS in `public/assets/`
- No frontend build step is required to run the app. The default Vite/Tailwind files are left in the repo but the storefront and admin do not depend on compiled assets.

## Features

### Storefront

- Home page with the hero campaign, promo cards, featured categories, flash deals and grouped offers
- Advertising banners driven by placement, schedule and sort order: hero and promo on the homepage, a shop banner on `/shop` and category pages, and an offers banner on `/offers`
- Multi-store storefront selector in the header and mobile drawer to switch between active stores (for example QuickMan Cairo and QuickMan Alexandria)
- Catalog with category, price, search, sorting and availability filters
- Product pages with sale pricing, stock state, delivery info, nutrition/storage details and approved reviews
- Grouped offers at `/offers` (with `/bundles` kept as an alias): fixed per-product quantities, optional start/end schedules, sort order, and stock-aware one-tap cart additions that skip unavailable items and explain what was skipped
- Cart (consistently named **Cart** across the app and UI) with delivery-zone selection, stock checks and quantity limits
- Checkout with QuickNow (same-day) and QuickDawn (scheduled morning slot) delivery, coupons, wallet balance, card (demo gateway) and cash on delivery
- Customer account with order history, reorder/cancel, addresses, QuickWallet ledger, wishlist, support tickets and notifications

### Admin console (`/admin/login`)

- Dedicated staff login at `/admin/login`, separate from the customer storefront login at `/login`
- Dashboard with revenue, order pipeline and low-stock summaries
- Products with image upload, stock adjustment, visibility toggle and CSV export
- Categories and brands
- Grouped offers (internally the `Bundle` model) with per-product quantities, offer price, schedule window, sort order, featured/active flags, create/edit screens, visibility toggle and deletion
- Orders with status transitions, rider assignment, timeline history and CSV export
- Customers with wallet credit/debit, QuickPass toggle and account suspension
- Coupons and advertising banners
- Advertising banner management with live previews, placement (`hero`, `promo`, `shop`, `offers`), image upload/replace/remove, gradient background, CTA copy, start/end scheduling, sort order and visibility status (Live, Scheduled, Expired, Hidden)
- Delivery zones and QuickDawn slot generation
- Stores management for super admins (details, activation, per-store stats) and an admin topbar store switcher
- Review moderation, support tickets, staff roles, audit logs and runtime store settings (with cache flush)

### Multi-store tenancy

- Shared database with a `stores` table and `store_id` on tenant tables
- `BelongsToStore` global scope plus a request-scoped `StoreContext` singleton isolates catalog, marketing, delivery, commerce and user data per store
- `ResolveStore` middleware selects the active store from the API header/query, admin assignment, session switch, host domain or default store
- Seeded storefronts: **QuickMan** (Cairo, default) and **QuickMan Alexandria**
- Super admins can manage stores at `/admin/stores` and switch the active admin store from the topbar; non-super admins are locked to their assigned store

### Brand identity

- Custom SVG brand mark, full and light wordmarks and favicon
- Storefront, admin and auth layouts use the shared mark and wordmark
- Brand assets live in `public/assets/images/` and `public/favicon.svg`

### API

Read-only JSON endpoints under `/api/v1`:

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | `/api/v1/health` | Service status |
| GET | `/api/v1/categories` | Active categories with product counts |
| GET | `/api/v1/products` | Product list (`q`, `category`, `sort`, `on_sale`, `per_page`) |
| GET | `/api/v1/products/{product}` | Single product by slug |
| GET | `/api/v1/zones` | Active delivery zones and ETAs |

API requests are store-scoped through the `X-Store: <store-slug>` header or `?store=<store-slug>` query parameter, falling back to the default store (`quickman`).

## Getting Started

```bash
composer install

cp .env.example .env
php artisan key:generate

# Creates the `quickman` and `quickman_testing` databases (adjust credentials if needed)
mysql -u root -p < database/mysql-init.sql

# Update DB_USERNAME / DB_PASSWORD in .env if your MySQL user is not root
php artisan migrate --seed
php artisan storage:link

php artisan serve
```

Open `http://127.0.0.1:8000` for the storefront and `http://127.0.0.1:8000/admin/login` for the admin console.

`php artisan storage:link` is required for uploaded product and banner images. MySQL/MariaDB connections use `DB_TIMEZONE=+00:00` from `.env.example` so session timestamps stay aligned with UTC and avoid Cairo DST gaps.

If you prefer not to run the init SQL, create the two databases manually and check the connection settings in `.env` and `phpunit.xml`.

### Demo Data

`DatabaseSeeder` seeds two stores (QuickMan in Cairo and QuickMan Alexandria) and runs `BulkDemoSeeder`, which builds a realistic reporting dataset:

- 5,000 users (about 2,500 per store)
- 140 categories (about 70 per store)
- 2,000 products (about 1,000 per store)
- 87,000 orders (about 43,500 per store), with roughly 304,000 order items and ~5,000 addresses

A fresh `php artisan migrate:fresh --seed` takes roughly two minutes because of the order volume. Re-running `php artisan db:seed` is idempotent and fast (a couple of seconds) and tops the dataset up to the targets. The seeders also publish grouped offers with quantities and schedules, and advertising banners across all placements including a scheduled upcoming promo.

### Demo Accounts

All seeded accounts use the password `password`.

| Role | Email | Store / notes |
| --- | --- | --- |
| Super Admin | `admin@quickman.eg` | QuickMan (Cairo); full admin access, store management and store switcher |
| Store Admin (Alexandria) | `alex.admin@quickman.eg` | QuickMan Alexandria; admin console scoped to the Alexandria store |
| Operations Manager | `ops@quickman.eg` | QuickMan (Cairo); admin access for orders, catalog and hubs |
| Support Agent | `support@quickman.eg` | QuickMan (Cairo); support, reviews and customers |
| Rider | `rider1@quickman.eg` | QuickMan (Cairo); assigned to deliveries |
| Customer (QuickPass) | `customer@quickman.eg` | QuickMan (Cairo); storefront wallet, QuickPass and order history |

Additional Alexandria staff accounts (`alex.ops@quickman.eg`, `alex.support@quickman.eg`, `alex.rider1@quickman.eg` through `alex.rider4@quickman.eg`) and the generated demo customers are also seeded with the password `password`.

## Admin Panel Access

The admin console has its own staff sign-in at **`/admin/login`**. Customers keep using `/login`; signing in there does not open `/admin`. Guests visiting `/admin` are redirected to `/admin/login`, and non-staff or inactive accounts are rejected.

**Demo staff credentials (password `password` for all):**

- **Super Admin:** `admin@quickman.eg` — full access, including **Stores** (`/admin/stores`) and the admin topbar store switcher
- **Alexandria Store Admin:** `alex.admin@quickman.eg` — scoped to the QuickMan Alexandria store; store management and switching are disabled
- **Operations Manager:** `ops@quickman.eg`
- **Support Agent:** `support@quickman.eg`

From the admin topbar, super admins can switch the active store for the admin session without signing out. On the storefront, use the store selector in the header or mobile drawer to switch between active storefronts (QuickMan Cairo and QuickMan Alexandria). Switching stores changes the catalog, offers, banners and data shown for that session.

## Tests

The suite uses PHPUnit with `RefreshDatabase` and a dedicated `quickman_testing` MySQL database (see `phpunit.xml`). The cache, queue and session drivers are set to array/sync for tests.

```bash
php artisan test
```

The current suite has 64 tests and 369 assertions, covering behaviour rather than template details:

- `tests/Feature/StorefrontTest.php` — catalog filters, product page review visibility, cart operations, stock limits and cart ownership
- `tests/Feature/CheckoutTest.php` — checkout totals, stock/cart updates, validation and order authorization
- `tests/Feature/AccountTest.php` — default address handling and profile updates
- `tests/Feature/ReviewAggregationTest.php` — approved-only review aggregates and review submission
- `tests/Feature/AdminTest.php` — admin access checks, page rendering, product creation, order transitions, rider assignment, wallet adjustments and review moderation
- `tests/Feature/AdminAccessTest.php` — dedicated admin login rules, store management permissions, store updates and admin/storefront store switching
- `tests/Feature/MultiTenantIsolationTest.php` — store scoping, per-store catalog isolation, store context and seeded store assignments
- `tests/Feature/GroupedOfferTest.php` — live/scheduled/expired/hidden offer visibility, admin grouped-offer CRUD with quantities and schedules, validation, and stock-aware cart additions
- `tests/Feature/AdvertisingBannerTest.php` — banner placement visibility and ordering, admin create/update with image upload/removal, toggle/delete, validation and seeded campaigns
- `tests/Feature/BrandingTest.php` — brand asset presence and layout references
- `tests/Unit/*` — enums, order status transitions, coupon rules, Egyptian phone validation and helpers

## Scheduled Tasks

The scheduler is configured in `routes/console.php`:

```bash
php artisan quickman:generate-delivery-slots --days=4
php artisan quickman:check-low-stock --notify
php artisan quickman:prune-abandoned-carts --days=7
php artisan quickman:warm-cache
```

Run `php artisan schedule:work` locally if you want the jobs to execute.

## Assets and Credits

- Brand assets: `public/favicon.svg`, `public/assets/images/quickman-mark.svg`, `public/assets/images/quickman-logo.svg`, `public/assets/images/quickman-logo-light.svg`
- Storefront CSS/JS: `public/assets/css/quickman.css`, `public/assets/js/quickman.js`
- Admin CSS/JS: `public/assets/css/admin.css`, `public/assets/js/admin.js`
- Seeded product photos live in `public/assets/products/`; sources and licenses are listed in [`public/assets/products/CREDITS.md`](public/assets/products/CREDITS.md).
- Uploaded product images are stored on the public disk under `products/`; uploaded banner images are stored under `banners/`.

## More Detail

- [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) — directory layout, request flow, tenancy, offers/banners and design decisions
- [`CHANGELOG.md`](CHANGELOG.md) — notable changes
