# QuickMan

QuickMan is a grocery delivery storefront and operations admin built with Laravel 13 and MySQL. It covers the full order flow for a small network of neighborhood delivery hubs in Egypt: browsing the catalog, cart and checkout, scheduled or same-day delivery, wallet and cashback, order tracking, and an internal admin for catalog, dispatch, customers and support.

The project is a portfolio-scale application, but it is put together like a production Laravel codebase: thin controllers, form requests, action and service classes, policies, domain events, database transactions where money or stock moves, and feature tests for the paths that matter.

## Stack

- PHP 8.3+, Laravel 13
- MySQL 8 (SQLite is not used; tests run against a separate MySQL database)
- Blade templates with plain CSS and vanilla JS in `public/assets/`
- No frontend build step is required to run the app. The default Vite/Tailwind files are left in the repo but the storefront and admin do not depend on compiled assets.

## Features

**Storefront**

- Home page with featured categories, active banners, flash deals and curated bundles
- Catalog with category, price, search, sorting and availability filters
- Product pages with sale pricing, stock state, delivery info, nutrition/storage details and approved reviews
- Cart with delivery-zone selection, stock checks and quantity limits
- Checkout with QuickNow (same-day) and QuickDawn (scheduled morning slot) delivery, coupons, wallet balance, card (demo gateway) and cash on delivery
- Customer account with order history, reorder/cancel, addresses, QuickWallet ledger, wishlist, support tickets and notifications

**Admin (`/admin`)**

- Dashboard with revenue, order pipeline and low-stock summaries
- Products with image upload, stock adjustment, visibility toggle and CSV export
- Categories, brands and bundles
- Orders with status transitions, rider assignment, timeline history and CSV export
- Customers with wallet credit/debit, QuickPass toggle and account suspension
- Coupons, storefront banners, delivery zones and QuickDawn slot generation
- Review moderation, support tickets, staff roles, audit logs and runtime store settings (with cache flush)

**API**

Read-only JSON endpoints under `/api/v1`:

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | `/api/v1/health` | Service status |
| GET | `/api/v1/categories` | Active categories with product counts |
| GET | `/api/v1/products` | Product list (`q`, `category`, `sort`, `on_sale`) |
| GET | `/api/v1/products/{slug}` | Single product |
| GET | `/api/v1/zones` | Active delivery zones and ETAs |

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

Open `http://127.0.0.1:8000`.

If you prefer not to run the init SQL, create the two databases manually and check the connection settings in `.env` and `phpunit.xml`.

### Demo Accounts

All seeded accounts use the password `password`.

| Role | Email | Notes |
| --- | --- | --- |
| Super Admin | `admin@quickman.eg` | Full admin access |
| Operations Manager | `ops@quickman.eg` | Admin access (orders, catalog, hubs) |
| Support Agent | `support@quickman.eg` | Admin access (support, reviews, customers) |
| Rider | `rider1@quickman.eg` | Assigned to deliveries |
| Customer (QuickPass) | `customer@quickman.eg` | Storefront account with wallet balance and order history |

## Tests

The suite uses PHPUnit with `RefreshDatabase` and a dedicated `quickman_testing` MySQL database (see `phpunit.xml`). The cache, queue and session drivers are set to array/sync for tests.

```bash
php artisan test
```

Coverage focuses on behaviour rather than template details:

- `tests/Feature/StorefrontTest.php` — catalog filters, product page review visibility, cart operations, stock limits and cart ownership
- `tests/Feature/CheckoutTest.php` — checkout totals, stock/cart updates, validation and order authorization
- `tests/Feature/AccountTest.php` — default address handling and profile updates
- `tests/Feature/ReviewAggregationTest.php` — approved-only review aggregates and review submission
- `tests/Feature/AdminTest.php` — admin access checks, page rendering, product creation, order transitions, rider assignment, wallet adjustments and review moderation
- `tests/Unit/*` — enums, coupon maths, phone rule, DTOs and helpers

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

- Storefront CSS/JS: `public/assets/css/quickman.css`, `public/assets/js/quickman.js`
- Admin CSS/JS: `public/assets/css/admin.css`, `public/assets/js/admin.js`
- Seeded product photos live in `public/assets/products/`; sources and licenses are listed in [`public/assets/products/CREDITS.md`](public/assets/products/CREDITS.md).

## More Detail

- [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) — directory layout, request flow and design decisions
- [`CHANGELOG.md`](CHANGELOG.md) — notable changes
