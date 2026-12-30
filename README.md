<div align="center">
  <img src="public/assets/images/quickman-mark.svg" width="96" alt="QuickMan logo">

  <h1>QuickMan</h1>

  <p><strong>Fresh groceries and everyday essentials from your neighborhood — a multi-store quick-commerce platform built end-to-end with Laravel.</strong></p>

  <p><em>Fresh. Fast. Local.</em></p>

  <p>
    <a href="https://laravel.com"><img alt="Laravel 13" src="https://img.shields.io/badge/Laravel-13.17-FF2D20?logo=laravel&logoColor=white"></a>
    <a href="https://www.php.net"><img alt="PHP 8.3+" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white"></a>
    <img alt="MySQL 8 or MariaDB" src="https://img.shields.io/badge/Database-MySQL%208%20%7C%20MariaDB-4479A1?logo=mysql&logoColor=white">
    <img alt="Blade" src="https://img.shields.io/badge/Views-Blade-F7523F?logo=laravel&logoColor=white">
    <img alt="English and Arabic with RTL" src="https://img.shields.io/badge/Languages-English%20%7C%20Arabic-22C55E">
    <img alt="Tests: 128 passing" src="https://img.shields.io/badge/Tests-128%20passing-22C55E">
    <img alt="License: MIT" src="https://img.shields.io/badge/License-MIT-22C55E">
  </p>

  <p>
    <a href="#preview">Preview</a> ·
    <a href="#why-quickman">Why QuickMan</a> ·
    <a href="#the-customer-journey">Shopping</a> ·
    <a href="#offers-banners-and-quickpass">Offers</a> ·
    <a href="#marketplace-and-rider-dashboards">Marketplace</a> ·
    <a href="#the-admin-command-center">Admin</a> ·
    <a href="#bilingual-by-design">Bilingual</a> ·
    <a href="#architecture">Architecture</a> ·
    <a href="#quick-start">Quick start</a>
  </p>
</div>

---

> **QuickMan** is not a CRUD demo with a grocery theme. It is a complete
> quick-commerce platform: two storefronts, a four-governorate delivery
> network, cart and checkout with wallet and cashback, QuickPass subscriptions,
> grouped offers, scheduled banners, partner and rider dashboards, and a full
> administration command center — in **English and Arabic**, with a real
> right-to-left experience.

<div align="center">

| **2** | **4** | **8** | **2** | **128** |
|:---:|:---:|:---:|:---:|:---:|
| storefronts | governorates | order stages | languages | tests passing |

</div>

---

## Table of contents

- [Preview](#preview)
- [Why QuickMan?](#why-quickman)
- [The customer journey](#the-customer-journey)
- [Offers, banners and QuickPass](#offers-banners-and-quickpass)
- [Marketplace and rider dashboards](#marketplace-and-rider-dashboards)
- [The admin command center](#the-admin-command-center)
- [Bilingual by design](#bilingual-by-design)
- [Architecture](#architecture)
- [Multi-store tenancy](#multi-store-tenancy)
- [CSV exports](#csv-exports)
- [Tech stack](#tech-stack)
- [Quick start](#quick-start)
- [Demo accounts](#demo-accounts)
- [Troubleshooting](#troubleshooting)
- [Testing](#testing)
- [Security](#security)
- [Database](#database)
- [Read-only API](#read-only-api)
- [Application map](#application-map)
- [Scheduled tasks](#scheduled-tasks)
- [Project structure](#project-structure)
- [Assets and credits](#assets-and-credits)
- [Production checklist](#production-checklist)
- [Contributing](#contributing)
- [License](#license)

---

## Preview

Real screens from the running application, captured at 1440×900 against the
seeded demo dataset.

**Storefront**

| Home page | Shop and catalog |
|:---:|:---:|
| ![QuickMan storefront home page](docs/screenshots/home.png) | ![QuickMan shop page](docs/screenshots/shop.png) |

| Product detail | Grouped offers |
|:---:|:---:|
| ![QuickMan product detail page](docs/screenshots/product.png) | ![QuickMan grouped offers page](docs/screenshots/offers.png) |

| Cart and coupons | QuickPass subscriptions |
|:---:|:---:|
| ![QuickMan cart page](docs/screenshots/cart.png) | ![QuickMan subscriptions page](docs/screenshots/subscriptions.png) |

**Arabic RTL and dark mode**

| Arabic storefront (RTL) | Dark mode storefront |
|:---:|:---:|
| ![QuickMan Arabic storefront in RTL layout](docs/screenshots/arabic-home.png) | ![QuickMan storefront in dark mode](docs/screenshots/dark-home.png) |

**Admin command center**

| Dashboard and analytics | Orders and dispatch |
|:---:|:---:|
| ![QuickMan admin dashboard](docs/screenshots/admin-dashboard.png) | ![QuickMan admin orders page](docs/screenshots/admin-orders.png) |

| Products and inventory | Grouped offers management |
|:---:|:---:|
| ![QuickMan admin products page](docs/screenshots/admin-products.png) | ![QuickMan admin grouped offers page](docs/screenshots/admin-bundles.png) |

| Advertising banners | Riders and zones |
|:---:|:---:|
| ![QuickMan admin banners page](docs/screenshots/admin-banners.png) | ![QuickMan admin riders page](docs/screenshots/admin-riders.png) |

| Stores and marketplaces | Subscriptions overview |
|:---:|:---:|
| ![QuickMan admin stores page](docs/screenshots/admin-stores.png) | ![QuickMan admin subscriptions page](docs/screenshots/admin-subscriptions.png) |

**Partner and rider dashboards**

| Store partner dashboard | Rider dashboard |
|:---:|:---:|
| ![QuickMan partner dashboard](docs/screenshots/partner-dashboard.png) | ![QuickMan rider dashboard](docs/screenshots/rider-dashboard.png) |

| Rider deliveries | Customer account |
|:---:|:---:|
| ![QuickMan rider deliveries page](docs/screenshots/rider-deliveries.png) | ![QuickMan customer account page](docs/screenshots/account.png) |

> **Database diagram:** the full entity-relationship diagram covering all 35
> tables is in [Database](#database).

---

## Why QuickMan?

Most portfolio applications stop at "users can add products to a cart."
QuickMan goes further and models the connected reality of a neighborhood
delivery marketplace.

- **Two storefronts, one codebase.** QuickMan (Cairo) and QuickMan Alexandria
  run from a shared database with tenant-aware scoping, per-store catalogs,
  orders, staff and store switchers.
- **Commerce with real rules.** QuickNow same-day delivery and QuickDawn
  scheduled morning slots, delivery-zone fees and thresholds, coupons, wallet
  payments, cashback estimates, tips, stock checks and immutable order snapshots
  all live in service classes — not in controllers.
- **A marketplace, not just a shop.** Store owners apply through
  `/join/store` and run a dedicated partner dashboard; riders apply through
  `/join/rider`, get approved with assigned zones and claim deliveries from
  their own dashboard.
- **Marketing that is scheduled and bounded.** Grouped offers carry
  per-product quantities, schedule windows and stock-aware one-tap cart
  additions. Advertising banners cover four placements with live previews,
  uploads and schedule states.
- **Bilingual from the ground up.** English and Arabic share one routing layer,
  layout system and set of Blade components, with a genuine RTL experience
  rather than a translated afterthought.
- **Administration with real numbers.** The dashboard reports live platform
  totals, a zero-filled 14-day revenue series, status breakdown, top products,
  recent orders, low stock and recent activity — scoped to the active store.
- **Security at every layer.** Dedicated staff authentication, route
  middleware, form requests, policies, gates, signed verification links,
  throttling, CSRF protection and security headers all work together.
- **A believable seeded marketplace.** Tenants, governorates, cities, delivery
  hubs, QuickPass plans, owners, riders, customers, grouped offers and banners
  are generated so the application feels alive the moment it boots.

---

## The customer journey

### A home page with a point of view

The storefront opens on a refreshed quick-commerce identity: a hero campaign
driven by the active schedule-aware `hero` banner, promo cards, featured
categories, flash deals and live grouped offers. From the header and mobile
drawer, shoppers can switch between active storefronts, pick their delivery
governorate/city/zone, switch language and toggle dark mode.

Store and rider onboarding calls to action appear in the header, footer, home
page and login page. The theme is persisted in `localStorage` under
`quickman-theme` with an inline no-flash early script, and dark mode is
available across the storefront, admin, partner and rider interfaces.

### Catalog and discovery

Anyone — signed in or not — can browse the catalog.

- Category pages and the `/shop` listing support category, price, search,
  sorting and availability filters.
- Product pages show sale pricing, live stock state, delivery information,
  nutrition and storage details, approved reviews and related offers.
- Only **approved** reviews count toward `rating_avg` and `reviews_count`;
  review moderation recalculates aggregates through an observer.
- Signed-in customers can add products to their wishlist and post reviews.
- `/deals` surfaces flash deals while `/offers` presents live grouped offers.

### Cart and checkout

The **Cart** is consistently named across the app and works for guests and
authenticated customers alike.

- Guest carts are tracked with a cookie token and merged into the customer's
  cart at login.
- Cart items include unit price snapshots, delivery-zone selection, stock
  checks and a per-item quantity limit of **1–25**.
- Coupons can be applied and removed from the cart; totals are recalculated by
  `CheckoutCalculator`.
- Checkout is available to authenticated, email-verified customers.
- **QuickNow** delivers same-day using the zone ETA; **QuickDawn** reserves a
  scheduled morning `delivery_slot` with row locking and capacity tracking.
- Payment options are **wallet**, **card** (demo gateway that never charges real
  money) and **cash on delivery**.
- Default fees in the seeded config are EGP 25 for QuickNow and EGP 15 for
  QuickDawn, with free delivery at EGP 450 or through QuickPass.
- Placing an order runs in a database transaction: stock is decremented,
  coupon usage is recorded, the slot is reserved when applicable, the wallet is
  debited for wallet payments and the cart is cleared.

An immutable shipping snapshot and order-item copies (`product_name`,
`product_sku`, `unit_price`, `line_total`) preserve each receipt even if the
product or address changes later.

### Order tracking

Every order moves through an eight-step lifecycle plus two terminal branches:

```text
Pending → Confirmed → Preparing → Packed → Ready for Pickup
        → Out for Delivery → Near You → Delivered
```

`Cancelled` and `Refunded` are also first-class statuses. Legal transitions live
in `OrderStatus::allowedTransitions()`, so invalid jumps throw
`InvalidOrderTransitionException` everywhere. Customers can cancel while an
order is still `Pending`, `Confirmed` or `Preparing`, reorder previous orders,
and follow the timeline, fulfillment timestamps and status history from their
account.

Order confirmation notifications are queued and sent over database and mail;
status changes create database notifications. The account notification inbox
supports one-click mark-as-read.

### Account and wallet

Customers maintain a profile, saved addresses, wishlist, support tickets and
subscription details from `/account`.

- The **QuickWallet** ledger records every credit and debit with balance after
  the transaction, reference and description.
- New customers receive a configurable welcome bonus (EGP 50 in the seeded
  config).
- Wallet top-ups are performed by staff from the admin customer screen, and
  wallet payments are refunded on cancellation or refund flows where
  applicable.
- Registration, login, logout, email verification notice/resend with signed
  links, and forgot/reset password flows are all implemented.

---

## Offers, banners and QuickPass

### Grouped offers

Grouped offers are built on the `Bundle` model and `bundle_product` pivot and
presented in the UI as **Grouped offers**.

- Each offer contains at least two distinct products, with per-product
  quantities between 1 and 25.
- Offers support a price, compare-at price, servings, accent color, sort order,
  optional `starts_at`/`ends_at` schedule and active/featured flags.
- `/offers` is the primary storefront route; `/bundles` remains a working alias.
- Admin create, edit, toggle and delete screens share a reusable form partial
  and show Live, Scheduled, Expired and Hidden status badges.
- Storefront cards show paid quantities, total units, stock warnings and a
  disabled state when nothing can be fulfilled.
- One-tap cart additions are **stock-aware**: `CartService::addBundle()` adds
  only active, in-stock items within the cart quantity limit, skips the rest
  and reports the skipped product names. Non-live offers return 404.

### Advertising banners

Banner management covers four placements:

| Placement | Where it renders |
| --- | --- |
| `hero` | Home page hero campaign |
| `promo` | Home page promo cards (up to two live banners) |
| `shop` | Shop and category pages |
| `offers` | Offers page |

Each banner stores a title, subtitle, badge, CTA label/URL, optional image, CSS
gradient background, placement, sort order, schedule window and active flag.
Admins get live previews, upload/replace/remove support (images up to 4 MB,
stored under `banners/`), schedule status badges and toggle/delete controls.

### QuickPass subscriptions

QuickPass is managed through `subscription_plans` and `subscriptions`, with
four seeded plans:

| Plan | Price | Discount | Perks |
| --- | --- | --- | --- |
| QuickPass Monthly | EGP 149 / 30 days | 5% | Free delivery, priority dispatch |
| QuickPass Plus Monthly | EGP 249 / 30 days | 10% | Free delivery, priority dispatch, member-only offers |
| QuickPass Yearly | EGP 1490 / 365 days | 10% | Free delivery, priority dispatch |
| QuickPass Plus Yearly | EGP 2490 / 365 days | 15% | Free delivery, priority dispatch, member-only offers |

Verified customers can subscribe from `/subscriptions`. The active plan is
resolved per customer and store at checkout and applied automatically: free
delivery, plan discount and member pricing appear on cart, checkout, order
details and account pages. Cancelling disables auto-renew while the plan keeps
providing benefits until its end date. Staff can view plans and active members
at `/admin/subscriptions`, and toggle QuickPass flags from the customer screen.

---

## Marketplace and rider dashboards

### Join as a store or restaurant

`/join/store` creates a pending store and a store-owner account, signs the
owner in, sends an email verification link and lands them on the partner
dashboard while the marketplace team reviews the application.

The **partner dashboard** at `/partner` is scoped to the owner's store and
shows revenue, orders, products, subscribers and pipeline breakdown. Approved
owners can manage categories and products, toggle product visibility, edit
product details and update order statuses within the partner-permitted set:

```text
Confirmed · Preparing · Packed · Ready for Pickup · Out for Delivery · Cancelled
```

Pending owners can browse the dashboard but cannot create products until
approved.

### Join as a rider

`/join/rider` creates a pending rider application with vehicle details and
notes, sends an email verification link and keeps the applicant signed out
until approved. Pending, rejected and suspended riders are blocked from
signing in.

The **rider dashboard** at `/rider` lists only available deliveries inside the
delivery zones assigned by an admin. Riders can claim a delivery and advance
their assigned orders to `Out for Delivery`, `Near You` and `Delivered`.
Delivery zone links use the `delivery_zone_rider` pivot.

### Admin approvals

- **Stores** at `/admin/stores`: super admins approve, reject, suspend and
  reactivate stores, edit store details, inspect per-store statistics and
  switch the active admin store. The default store cannot be deactivated.
- **Riders** at `/admin/riders`: admins review applications, approve, reject or
  suspend riders and assign delivery zones.
- **Subscriptions** at `/admin/subscriptions`: admins see plans and active
  memberships.

---

## The admin command center

The administration area has its own staff sign-in at **`/admin/login`**,
separate from the customer login at `/login`. Guests visiting `/admin` are
redirected to `/admin/login`; customers, inactive staff and wrong credentials
are rejected. Every admin route is protected by `auth` and the `admin`
(`EnsureUserIsAdmin`) middleware, with non-admins receiving `403`.

### Roles and permissions

| Role | Access |
| --- | --- |
| **Super Admin** | Full platform access, store management and admin store switching |
| **Store Admin** | Admin console scoped to their assigned store; store management disabled |
| **Operations Manager** | Orders, catalog and hub operations |
| **Support Agent** | Customers, support tickets and review moderation |
| **Store Owner** | Partner dashboard at `/partner` |
| **Rider** | Rider dashboard at `/rider` |
| **Customer** | Storefront shopping and account |

Admin capabilities are guarded by gates (`access-admin`, `manage-staff`,
`adjust-wallet`, `manage-settings`, `manage-stores`) and role permissions;
super admins pass through via `Gate::before`. Store management and the admin
topbar store switcher are restricted to super admins through the `manage-stores`
gate.

### Dashboard analytics

The admin dashboard reports live, store-scoped numbers:

- dashboard totals and today's revenue/order summaries;
- a zero-filled **14-day revenue series**;
- order status breakdown;
- top products;
- recent orders and low-stock products;
- recent activity log entries.

Low-stock and order notifications feed the notification inbox, and the
`quickman:check-low-stock --notify` command alerts the team hourly.

### Management screens

| Screen | Capabilities |
| --- | --- |
| **Products** | Filters, create/edit, image upload, stock adjustment, visibility toggle, low-stock state and CSV export |
| **Categories & brands** | Create, edit, delete and feature categories; manage brands |
| **Grouped offers** | Create/edit offers with products, quantities, pricing, schedule, sort order, toggle and delete |
| **Orders** | Filter, inspect timeline, update status, assign riders and export CSV |
| **Customers** | Search, inspect accounts, wallet credit/debit, QuickPass toggle, activate/suspend |
| **Coupons** | Percentage, fixed and free-delivery coupons with limits, minimum order and schedules |
| **Banners** | Placements, previews, uploads, gradients, CTA copy, schedules, ordering and visibility |
| **Delivery zones & slots** | Manage zones and hubs, toggle zones and generate QuickDawn slots |
| **Stores** | Super-admin store lifecycle, details, per-store statistics and switching |
| **Subscriptions** | Plan catalog and active subscriber overview |
| **Reviews** | Approve/hide or delete reviews; approved-only aggregates update automatically |
| **Support tickets** | Review threads and reply as staff |
| **Staff & audit logs** | Update staff roles, inspect activity logs |
| **Settings** | Runtime store settings with cache flush |

---

## Bilingual by design

QuickMan treats Arabic as a first-class experience.

### Locale resolution

The active locale is resolved by the `SetLocale` middleware in a clear order:

1. the locale stored in the session;
2. the authenticated user's saved `locale` preference;
3. the application default (`APP_LOCALE`, English).

The language switcher links to `/locale/{locale}`. Switching persists the
choice in the session and, for signed-in users, updates their saved locale for
future sessions. Unsupported locales return `404`. Supported locales are
defined in `config/app.php` as `en` (English) and `ar` (العربية).

### A real RTL layout

- Layouts set `dir="rtl"` and `lang="ar"` for Arabic.
- Navigation, cards, forms, tables, empty states, partner and rider
  dashboards and admin screens all respect direction.
- A shared language switcher appears in the storefront, auth, admin, partner
  and rider layouts next to the theme toggle.

### Complete string coverage

UI copy lives in `lang/en` and `lang/ar`: navigation and common labels,
authentication and validation messages, enums, flash messages, exceptions,
notifications, audit logs, exports, plans, coupons, banners, locations and
product copy.

Seeded category and product names are translated through slug-keyed maps in
`lang/{en,ar}/categories.php` and `lang/{en,ar}/products.php`. Models expose
`displayName()` and `translateName()` for display output, while the raw stored
names remain untouched in admin edit inputs, immutable order snapshots, API
resources and CSV exports. Admin-edited names are always preserved.

Adding a language means adding a locale directory and an entry in
`config/app.php` — not hunting through Blade templates for hard-coded text.

---

## Architecture

QuickMan is a standard Laravel monolith with no separate frontend app, no
repository layer and no message broker. Controllers handle HTTP, form requests
validate and authorize input, services hold business rules, and Eloquent models
handle persistence.

```text
Request
  → Route
  → Middleware        auth · admin · verified · active.account
                      store.owner · rider · ResolveStore · SetLocale
  → Form Request      validation + authorization
  → Controller        orchestration only
  → Service           cart, checkout, orders, wallet, inventory, coupons
  → Eloquent model    relationships, observers and global store scope
  → Response          Blade view, redirect, streamed CSV or JSON resource
```

### Application layers

| Layer | Responsibility |
| --- | --- |
| **Services** | `CartService`, `OrderService`, `CheckoutCalculator`, `WalletService`, `InventoryService`, `CouponService`, `PaymentService`, `SettingService`, `AnalyticsService`, `RecommendationService`, `LocationService`, `MediaUploadService`, `StoreContext`, `SubscriptionService` |
| **Form requests** | Storefront and admin validation (`Admin\ProductRequest`, `BundleRequest`, `BannerRequest`, `CouponRequest`, `ZoneRequest`, and others) |
| **Policies** | `OrderPolicy`, `AddressPolicy` and `SupportTicketPolicy` guard customer-owned resources |
| **Middleware** | `SecurityHeaders`, `EnsureAccountIsActive`, `ResolveStore`, `SetLocale`, `EnsureUserIsAdmin`, `EnsureStoreOwner`, `EnsureRider` |
| **Enums** | Order status, delivery type/period, payment method/status, coupon type, product badge, support status, user role, wallet transaction type |
| **Observers** | Cache invalidation and approved-review aggregate recalculation |
| **Rules** | `ValidEgyptianPhone`, `SufficientStock` |
| **Exports** | Streamed CSV exports for products and orders |
| **Blade** | Shared layouts and components such as `x-icon`, `x-product-card`, `x-bundle-card`, `x-ad-banner`, `x-language-switcher` |

### Design decisions

- **State machine in the enum.** `OrderStatus::allowedTransitions()` defines
  every legal status move in one place, used by admin, partner, rider and
  customer cancel flows.
- **Immutable order snapshots.** Shipping addresses and item copies are frozen
  at checkout so past receipts never change.
- **Transactions and locking.** Wallet updates, stock changes and QuickDawn slot
  reservations use `DB::transaction()` with `lockForUpdate()`.
- **Cart ownership and limits.** Cart item routes verify ownership of the
  current cart, and quantities are validated against the configured maximum.
- **Cache stores plain data.** Cache serialization of PHP classes is disabled,
  so payloads are arrays/scalars; keys are store-prefixed through
  `StoreContext::cacheKey()` and invalidated by observers and settings changes.
- **Review aggregates.** Only approved reviews count toward product ratings,
  recalculated whenever reviews are created, updated, approved, hidden or
  deleted.
- **Media handling.** Seeded assets live under `assets/…`; uploads go to the
  public disk under `products/` or `banners/` through `MediaUploadService`.
  Both resolve through a single image URL helper; replaced files are deleted.
- **Database timezone.** MySQL/MariaDB connections use `DB_TIMEZONE=+00:00`
  (default in config) to keep session timestamps aligned with UTC and avoid
  Cairo DST gap errors.

---

## Multi-store tenancy

QuickMan uses a shared database with tenant scoping instead of one database per
storefront.

- **Stores.** The `stores` table holds storefront and marketplace profiles:
  name, slug, type, status, owner, applicant details, domain, tagline, support
  details, currency, timezone, primary color, delivery areas and active/default
  flags. `StoreSeeder` creates **QuickMan** (Cairo, default) and **QuickMan
  Alexandria**.
- **Tenant columns and scope.** Tenant-owned tables carry `store_id`. The
  `BelongsToStore` trait registers a global `store` Eloquent scope, fills
  `store_id` automatically on create and provides the `store()` relation.
- **Per-store unique slugs.** `HasSlug` generates slugs unique within the
  current store while ignoring the tenant scope when checking store-owned
  models.
- **StoreContext.** A request-scoped singleton holds the active store, supports
  running callbacks inside another store via `run(Store $store, Closure $cb)`
  (used by seeders and tests) and builds store-prefixed cache keys.
  `ResolveStore` clears it after each request in a `finally` block.
- **Resolution order.** For every request, `ResolveStore` chooses:
  1. a non-super admin's assigned `store_id` (locked, ignoring overrides);
  2. API: active store matching `X-Store` header or `?store=` query slug;
  3. Web: active store from session `current_store_id`, then matching host
     domain;
  4. the authenticated user's assigned store;
  5. the default store, falling back to the first active store.
- **Switching stores.** The storefront header and mobile drawer post to
  `/store/switch`; super admins switch the admin session via
  `/admin/stores/switch`. Active stores are shared with views for the switcher.
- **Per-store seeding.** `BulkDemoSeeder` runs base seeders inside
  `StoreContext::run()` for each store, then generates balanced synthetic
  users, categories, products and orders per store.
- **Seeded delivery coverage.** Four governorates — **Cairo, Alexandria, Giza
  and Menofia** — with 30 cities/hubs and nine seeded delivery zones. The
  governorate → city → delivery zone picker persists the selected location in
  session and cart.

---

## CSV exports

Products and orders can be exported as CSV from the admin console.

- **Streamed responses** use `response()->streamDownload()` with 200-row
  chunks, keeping memory flat on the 87,000-order demo dataset.
- **Localized headers** come from `lang/en/exports.php` and
  `lang/ar/exports.php`.
- **Dated filenames** follow `quickman-products-YYYY-MM-DD.csv` and
  `quickman-orders-YYYY-MM-DD.csv`.
- **Store-scoped** through the active store's global scope.
- **Admin-only**, protected by the same middleware as the rest of `/admin`.

---

## Tech stack

### Backend

| Layer | Choice |
| --- | --- |
| Language | PHP 8.3+ |
| Framework | Laravel 13.17 |
| Database | MySQL 8+ or MariaDB (SQLite is not used) |
| ORM | Eloquent |
| Templating | Blade |
| Queue | Database queue (order confirmation mail) |
| Testing | PHPUnit 12.5 |
| Dependency manager | Composer |
| Code style | Laravel Pint |

### Frontend

| Layer | Choice |
| --- | --- |
| Markup | HTML5 |
| Styling | CSS3 with custom properties and `[data-theme="dark"]` overrides |
| Behaviour | Vanilla JavaScript |
| Assets | Served directly from `public/assets/` |

No Node.js installation or frontend build step is required to run the
application. The storefront and dashboards are server-rendered Blade with plain
CSS and vanilla JS. The repository keeps optional Vite/Tailwind source files
under `resources/`, but the running app does not depend on compiled assets.

---

## Quick start

### Requirements

- PHP 8.3 or newer with the required Laravel extensions
- Composer 2
- MySQL 8+ or MariaDB
- A terminal and a browser
- No Node.js installation required

### Install

```bash
git clone <your-repository-url> QuickMan
cd QuickMan

composer install
cp .env.example .env
php artisan key:generate
```

Or run the Composer setup shortcut, which installs dependencies, copies
`.env`, generates the app key, runs a fresh seeded migration and creates the
storage symlink:

```bash
composer setup
```

### Database

The repository includes a bootstrap script that creates the `quickman` and
`quickman_testing` databases:

```bash
mysql -u root -p < database/mysql-init.sql
```

Update the connection settings in `.env` if your MySQL user is not `root`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quickman
DB_USERNAME=root
DB_PASSWORD=
DB_TIMEZONE=+00:00
```

Then migrate and seed:

```bash
php artisan migrate --seed
php artisan storage:link   # required for uploaded product and banner images
php artisan serve          # http://127.0.0.1:8000
```

Open `http://127.0.0.1:8000` for the storefront and
`http://127.0.0.1:8000/admin/login` for the admin console.

> **Demo data is for local development only.** A fresh
> `php artisan migrate:fresh --seed` takes roughly two minutes because it
> builds 87,000 orders. Re-running `php artisan db:seed` is idempotent, takes a
> few seconds and tops the dataset up to the targets. Reset with
> `migrate:fresh --seed` only when you intend to destroy existing data.

For queued order-confirmation email, run a worker in a second terminal:

```bash
php artisan queue:work
```

Locally, `MAIL_MAILER=log` writes mail to the Laravel log so nothing leaves
your machine.

### Seeded dataset

`DatabaseSeeder` seeds two stores (QuickMan in Cairo and QuickMan Alexandria),
the four supported governorates and their cities, QuickPass plans, store
owners, riders, staff and demo accounts, and runs `BulkDemoSeeder`, which
builds a realistic reporting dataset:

- 5,000 users (about 2,500 per store)
- 140 categories (about 70 per store)
- 2,000 products (about 1,000 per store)
- 87,000 orders (about 43,500 per store), with roughly 304,000 order items and
  ~5,000 addresses

The seeders also publish grouped offers with quantities and schedules, and
advertising banners across all placements including a scheduled upcoming promo.

---

## Demo accounts

All seeded accounts use the password `password`. Staff sign in at
**`/admin/login`**; customers, store owners and riders use **`/login`**.

| Role | Email | Store / notes |
| --- | --- | --- |
| Super Admin | `admin@quickman.eg` | QuickMan (Cairo); full admin access, store management and store switcher |
| Store Admin (Alexandria) | `alex.admin@quickman.eg` | QuickMan Alexandria; admin console scoped to the Alexandria store |
| Operations Manager | `ops@quickman.eg` | QuickMan (Cairo); admin access for orders, catalog and hubs |
| Support Agent | `support@quickman.eg` | QuickMan (Cairo); support, reviews and customers |
| Store Owner (Cairo) | `store@quickman.eg` | QuickMan (Cairo); partner dashboard at `/partner` |
| Store Owner (Alexandria) | `alex.owner@quickman.eg` | QuickMan Alexandria; partner dashboard scoped to Alexandria |
| Rider | `rider1@quickman.eg` | QuickMan (Cairo); approved rider with assigned delivery zones |
| Rider (pending review) | `rider.pending@quickman.eg` | Pending application in the admin review queue; cannot sign in until approved |
| Customer (QuickPass) | `customer@quickman.eg` | QuickMan (Cairo); wallet, active QuickPass membership, orders and account |

Additional demo accounts include `rider2@quickman.eg` through
`rider4@quickman.eg`, `alex.rider1@quickman.eg` through
`alex.rider4@quickman.eg`, Alexandria staff accounts (`alex.ops@quickman.eg`,
`alex.support@quickman.eg`) and generated demo customers — all with password
`password`.

From the admin topbar, super admins can switch the active store for the admin
session without signing out. On the storefront, use the store selector in the
header or mobile drawer to switch between active storefronts. Switching stores
changes the catalog, offers, banners and data shown for that session.

---

## Troubleshooting

| Symptom | Fix |
| --- | --- |
| `Unknown database 'quickman'` | Run `mysql -u root -p < database/mysql-init.sql` or create the database manually |
| `Table 'sessions' doesn't exist` | Run `php artisan migrate --seed` |
| Uploaded images return 404 | Run `php artisan storage:link` |
| Order confirmation emails not arriving | Start `php artisan queue:work` and check `MAIL_*` / `storage/logs` |
| Cairo DST or timestamp errors | Keep `DB_TIMEZONE=+00:00` in `.env` |
| Styles look unstyled or RTL is broken | Confirm `public/assets/` is served and run `php artisan optimize:clear` |
| Stale config, routes or views after editing `.env` | Run `php artisan optimize:clear` |
| Permission denied on storage | Make `storage/` and `bootstrap/cache/` writable |
| Tests fail connecting to database | Confirm the `quickman_testing` database exists and matches `phpunit.xml` |
| Blank page after seeding | Verify you ran `php artisan migrate --seed` and `APP_KEY` is set |

---

## Testing

```bash
php artisan test
```

The suite runs PHPUnit with `RefreshDatabase` against a dedicated
`quickman_testing` MySQL database (see `phpunit.xml`). Cache, queue and session
drivers are set to array/sync in tests.

**Current status: 128 tests / 1,502 assertions passing.**

Coverage focuses on behaviour rather than template details:

- `StorefrontTest` — catalog filters, product page review visibility, cart operations, stock limits and cart ownership
- `CheckoutTest` — checkout totals, stock/cart updates, validation and order authorization
- `AccountTest` — default address handling and profile updates
- `MarketplaceOnboardingTest` — store application, pending approval, partner permissions and super-admin store lifecycle
- `RiderMarketplaceTest` — rider application, approval gating, zone assignment, zone-scoped claiming and status permissions
- `SubscriptionFeatureTest` — plans page, verified-only purchase, QuickPass flags, upgrades, discounts, cancellation retention and admin subscriptions
- `LocationFeatureTest` — governorate seeding, location JSON endpoints, session/cart persistence, validation and coverage copy
- `AuthFlowsTest` — registration verification, verification notice/resend, signed links, forgot/reset password and token validation
- `MarketplaceUiTest` — dark mode across layouts, order timeline steps and marketplace navigation
- `ReviewAggregationTest` — approved-only review aggregates and submission
- `AdminTest` — admin access, rendering, product creation, order transitions, rider assignment, wallet adjustments and review moderation
- `AdminAccessTest` — dedicated admin login rules, store permissions, store updates and store switching
- `MultiTenantIsolationTest` — store scoping, per-store catalog isolation, store context and seeded assignments
- `GroupedOfferTest` — live/scheduled/expired/hidden visibility, admin CRUD, validation and stock-aware cart additions
- `AdvertisingBannerTest` — placement visibility/order, admin uploads/removal, toggles, validation and seeded campaigns
- `BrandingTest` — brand asset presence and layout references
- `LocalizationTest` — locale persistence, Arabic RTL rendering, validation/helper translation, seeded catalog maps, raw-value preservation, order snapshots and activity-log translation
- `tests/Unit/*` — enums, order status transitions, coupon rules, Egyptian phone validation and helpers

Code style is handled by Laravel Pint:

```bash
./vendor/bin/pint
```

---

## Security

### Access control

- `auth` protects customer, checkout, account, partner, rider and admin routes;
  checkout and most account features also require `verified` email.
- `/admin/*` is protected by `auth` plus the `admin` middleware and returns
  `403` to non-staff; guests are redirected to `/admin/login`.
- The dedicated staff login rejects customers, inactive staff and wrong
  credentials; inactive sessions are logged out.
- `EnsureStoreOwner` and `EnsureRider` gate `/partner` and `/rider`.
- Policies enforce ownership for orders, addresses and support tickets.
- Gates (`access-admin`, `manage-staff`, `adjust-wallet`, `manage-settings`,
  `manage-stores`) control sensitive admin capabilities.
- Non-super admins are locked to their assigned store; store management and
  admin store switching require the `manage-stores` gate.

### Input and output

- Form requests validate sensitive operations before controller code runs.
- CSRF tokens protect every state-changing web form.
- Blade escapes output and Eloquent uses parameter binding.
- Review submission and admin changes go through validation and authorization.
- Security headers middleware sets `X-Content-Type-Options: nosniff`,
  `X-Frame-Options: SAMEORIGIN` and `Referrer-Policy:
  strict-origin-when-cross-origin`.
- API resources expose only public catalog and zone fields.

### Abuse prevention and uploads

- Email verification links are signed and throttled to **6 requests per
  minute**, as are verification resends.
- Login regenerates the session; logout invalidates the session and rotates the
  CSRF token.
- Cart quantity is capped at 25 per item; stock and slot capacity are checked
  with row-level locks where money or inventory moves.
- Product and banner uploads require image validation and a 4 MB maximum;
  replaced or removed banner images are deleted from disk.
- Passwords are hashed with Bcrypt at cost 12 (`BCRYPT_ROUNDS=12`).
- Sessions are database-backed by default.

### Production hardening

- Set `APP_DEBUG=false` and serve over HTTPS.
- Rotate `APP_KEY` and database credentials.
- Replace every demo account and password.
- Use secure, HTTP-only session cookies.
- Keep `DB_TIMEZONE=+00:00` and configure a real mail transport.
- Back up the database and uploaded media (`storage/app/public`).
- Keep Composer dependencies patched.

---

## Database

QuickMan uses normalized Eloquent relationships with foreign-key integrity and
shared-database tenant scoping.

### Entity-relationship diagram

![QuickMan ERD](erd.png)

### Relationship summary

```text
Stores ──< Users
Stores ──< Categories / Brands / Products / Bundles
Stores ──< Orders / Carts / DeliveryZones / Coupons / Banners
Stores ──< Subscriptions / StoreSettings / NewsletterSubscribers / ActivityLogs

User ──< Addresses
User ──0..1 Cart ──< CartItems >── Products
User ──< Orders ──< OrderItems >── Products
User ──< Reviews / Wishlists / WalletTransactions / SupportTickets
User ──< Subscriptions >── SubscriptionPlans
User >──< Roles >──< Permissions
User >──< DeliveryZones          (delivery_zone_rider)
Orders >── User                  (rider_id)
Orders >── DeliveryZones / DeliverySlots / Addresses / Coupons / Subscriptions
Orders ──< OrderStatusHistories / SupportTickets / Reviews / WalletTransactions

Categories ──< Products >── Brands
Bundles >──< Products            (bundle_product with quantity)
Governorates ──< Cities
Governorates / Cities ──< DeliveryZones ──< DeliverySlots / Addresses
DeliveryZones ──< Orders
SupportTickets ──< TicketMessages
```

### Core tables

`stores` · `users` · `roles` · `permissions` · `role_user` · `permission_role` ·
`addresses` · `categories` · `brands` · `products` · `bundles` ·
`bundle_product` · `carts` · `cart_items` · `coupons` · `orders` ·
`order_items` · `order_status_histories` · `wallet_transactions` · `reviews` ·
`wishlists` · `banners` · `delivery_zones` · `delivery_slots` ·
`delivery_zone_rider` · `governorates` · `cities` · `subscription_plans` ·
`subscriptions` · `support_tickets` · `ticket_messages` ·
`newsletter_subscribers` · `activity_logs` · `store_settings`

Laravel infrastructure tables cover `notifications`, `sessions`, `cache`,
`cache_locks`, `jobs`, `job_batches`, `failed_jobs` and
`password_reset_tokens`.

### Integrity rules

- Deleting a store cascades to its tenant-owned catalog, marketing, commerce,
  delivery and subscription records.
- Deleting a user cascades to their addresses, cart, reviews, wishlists,
  wallet transactions, subscriptions and support tickets; orders restrict user
  deletion to preserve financial history.
- Deleting a product nulls the order-item reference while preserving item
  snapshots; product slugs and SKUs are unique per store.
- Deleting a bundle or product cascades the `bundle_product` pivot rows.
- Deleting a delivery zone is restricted by addresses and orders; deleting a
  slot or address nulls the order reference.
- Review uniqueness is enforced per user and product.
- Seed migrations add `store_id` to tenant tables and composite unique indexes
  for store-scoped slugs, SKUs, coupon codes, hub codes and guest tokens.

---

## Read-only API

Read-only JSON endpoints live under `/api/v1`:

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | `/api/v1/health` | Service status and version |
| GET | `/api/v1/categories` | Active categories with active product counts |
| GET | `/api/v1/products` | Product list (`q`, `category`, `sort`, `on_sale`, `per_page`) |
| GET | `/api/v1/products/{product}` | Single active product by slug |
| GET | `/api/v1/zones` | Active delivery zones, fees, thresholds and ETAs |

API requests are store-scoped through the `X-Store: <store-slug>` header or
`?store=<store-slug>` query parameter, falling back to the default store
(`quickman`). `per_page` is clamped between 1 and 50. Interface copy, slugs and
stored names remain raw in API payloads; display names are localised in web
views.

---

## Application map

A quick tour of the most important web routes:

| Area | Route | Purpose |
| --- | --- | --- |
| Home | `/` | Hero campaign, promos, categories, flash deals and grouped offers |
| Shop | `/shop` | Catalog with search, category, price, sort and availability filters |
| Category | `/categories/{category}` | Category listing and shop banner |
| Deals | `/deals` | Flash deals |
| Offers | `/offers` | Grouped offers (`/bundles` alias) |
| Product | `/products/{product}` | Product detail, stock, nutrition/storage, reviews |
| Cart | `/cart` | Cart, coupons, delivery zone and grouped-offer additions |
| Checkout | `/checkout` | QuickNow/QuickDawn checkout with payment options |
| Subscriptions | `/subscriptions` | QuickPass plans and membership purchase |
| Join store | `/join/store` | Store/restaurant onboarding application |
| Join rider | `/join/rider` | Rider onboarding application |
| Orders | `/orders` | Customer order history and tracking |
| Account | `/account` | Profile, addresses, wallet, wishlist, tickets, notifications |
| Partner | `/partner` | Store-owner dashboard, products and orders |
| Rider | `/rider` | Assigned-zone deliveries and status updates |
| Admin login | `/admin/login` | Dedicated staff sign-in |
| Admin | `/admin` | Dashboard and management command center |
| Locale | `/locale/{en\|ar}` | Persist language choice |
| Store switch | `/store/switch` | Switch active storefront in session |

---

## Scheduled tasks

The scheduler is configured in `routes/console.php`:

| Command | Schedule |
| --- | --- |
| `php artisan quickman:generate-delivery-slots --days=4` | Daily at 02:00 |
| `php artisan quickman:check-low-stock --notify` | Hourly |
| `php artisan quickman:prune-abandoned-carts --days=7` | Daily at 03:30 |
| `php artisan quickman:warm-cache` | Every 15 minutes |

Run `php artisan schedule:work` locally to execute the schedule, or configure
cron with `php artisan schedule:run` in production.

---

## Project structure

```text
QuickMan/
├── app/
│   ├── Console/Commands/     # Scheduled maintenance commands
│   ├── Enums/                # Backed enums for status, roles, payments, badges
│   ├── Exceptions/           # Typed business exceptions
│   ├── Exports/              # Streamed products and orders CSV exports
│   ├── helpers.php           # Formatting, pricing and image URL helpers
│   ├── Http/
│   │   ├── Controllers/      # Store, Auth, Admin, Partner, Rider and Api\V1
│   │   ├── Middleware/       # Security headers, store, locale, access gates
│   │   ├── Requests/         # Storefront and admin validation
│   │   └── Resources/        # API resources
│   ├── Models/               # Eloquent models and relationships
│   ├── Notifications/        # Order and low-stock notifications
│   ├── Observers/            # Cache invalidation and review aggregates
│   ├── Policies/             # Order, address and support-ticket policies
│   ├── Providers/            # Service providers and view composers
│   ├── Rules/                # Egyptian phone and stock validation
│   ├── Services/             # Cart, checkout, orders, wallet, tenancy, media
│   └── Traits/               # BelongsToStore, HasSlug, LogsActivity, Filterable
│
├── database/
│   ├── factories/            # Test and demo factories
│   ├── migrations/           # Full schema, tenancy and marketplace changes
│   ├── seeders/              # Two stores, Egyptian hubs, catalog and demo volume
│   └── mysql-init.sql        # Creates quickman and quickman_testing databases
│
├── lang/
│   ├── en/                   # English UI strings
│   └── ar/                   # Arabic UI strings, seeded name maps and RTL copy
│
├── resources/
│   ├── views/                # Store, account, auth, admin, partner, rider
│   │                         # layouts and Blade components
│   ├── css/                  # Optional Vite/Tailwind source files
│   └── js/                   # Optional Vite source files
│
├── public/
│   ├── assets/
│   │   ├── css/              # Storefront quickman.css and admin.css
│   │   ├── js/               # Storefront quickman.js and admin.js
│   │   ├── images/           # Brand mark, wordmarks and favicon
│   │   └── products/         # Local seeded product photography and credits
│   └── favicon.svg
│
├── routes/
│   ├── web.php               # Storefront, auth, account, partner, rider, admin
│   ├── api.php               # Read-only /api/v1 endpoints
│   └── console.php           # Scheduled commands
│
├── tests/                    # Feature and unit coverage
├── docs/
│   ├── ARCHITECTURE.md       # Deeper architecture and design decisions
│   └── screenshots/          # README preview screenshots
├── CHANGELOG.md              # Notable changes and releases
├── erd.png                   # Database diagram
└── composer.json
```

---

## Assets and credits

- **Brand assets:** `public/assets/images/quickman-mark.svg`,
  `quickman-logo.svg`, `quickman-logo-light.svg` and `public/favicon.svg`.
- **Storefront CSS/JS:** `public/assets/css/quickman.css`,
  `public/assets/js/quickman.js` (theme toggle, location cascade, confirm
  dialogs, countdowns).
- **Admin/partner/rider CSS/JS:** `public/assets/css/admin.css`,
  `public/assets/js/admin.js` (shared shell, theme toggle, sidebar, previews and
  confirm prompts).
- **Seeded product photos:** stored in `public/assets/products/`; sources and
  licenses are listed in
  [`public/assets/products/CREDITS.md`](public/assets/products/CREDITS.md).
- **Uploads:** product images are stored on the public disk under `products/`;
  banner images are stored under `banners/`.
- **More detail:** [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) and
  [`CHANGELOG.md`](CHANGELOG.md).

---

## Production checklist

### Deploy

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

### Environment

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=quickman
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password
DB_TIMEZONE=+00:00

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### Before going live

- Point the web server at `public/`.
- Keep `storage/` and `bootstrap/cache/` writable.
- Persist `storage/app/public` and keep the `public/storage` symlink.
- Run a supervised `php artisan queue:work` process for queued order mail.
- Run `php artisan schedule:work` (or cron `schedule:run` every minute).
- Serve over HTTPS and enable secure session cookies.
- Replace all demo credentials and rotate `APP_KEY` if needed.
- Back up the database and uploaded media.
- Monitor logs, failed jobs and disk usage.
- Rebuild configuration, route and view caches after deployment.

---

## Contributing

1. Create a feature branch.
2. Keep controllers thin; put business rules in services and form requests.
3. Use policies and gates for authorization.
4. Keep tenant-owned queries store-aware and avoid bypassing `StoreContext`.
5. Preserve raw stored values for snapshots, API payloads, exports and admin
   inputs when touching localization.
6. Add or update feature or unit tests for new behaviour.
7. Run `./vendor/bin/pint` and `php artisan test`.
8. Never commit `.env`, credentials or uploaded user files.
9. Document schema changes through migrations, not manual database edits.

---

## License

QuickMan is released under the **MIT License**.

Laravel is open-source software licensed under the
[MIT License](https://opensource.org/licenses/MIT).

<div align="center">
  <sub>Fresh groceries, delivered from your neighborhood.</sub>
</div>
