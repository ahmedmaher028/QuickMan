<div align="center">

```
   ____        _      _    __  __
  / __ \ _   _(_) ___| | _|  \/  | __ _ _ __
 | |  | | | | | |/ __| |/ / |\/| |/ _` | '_ \
 | |__| | |_| | | (__|   <| |  | | (_| | | | |
  \___\_\\__,_|_|\___|_|\_\_|  |_|\__,_|_| |_|
```

### ⚡ **Your neighborhood, delivered at lightning speed.**

A full-stack **quick-commerce grocery & bakery platform** inspired by Breadfast's rapid fulfillment model — engineered with a **distinctive QuickMan identity**, **Laravel 13**, **Blade**, clean **Action/Service/DTO architecture**, a **comprehensive Admin Command Center**, **versioned REST API v1**, and **170+ atomic Git Flow commits**.

![Laravel](https://img.shields.io/badge/Laravel-13.49-FF6B2B?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-0F172A?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL%208.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Blade](https://img.shields.io/badge/Frontend-Blade%20%2B%20Custom%20CSS-0D9488?style=for-the-badge)
![Git Flow](https://img.shields.io/badge/Git%20Flow-180%2B%20Commits-FFB020?style=for-the-badge&logo=git&logoColor=0F172A)
![License](https://img.shields.io/badge/License-MIT-334155?style=for-the-badge)

</div>

---

## 🎨 Unique Brand Identity

QuickMan steps away from generic grocery templates with a warm, high-energy editorial identity:

| Token | Hex | Role |
|---|---|---|
| **Midnight Slate** | `#0F172A` | Primary ink, dark navigation, admin sidebar & QuickWallet card |
| **Tangerine Blaze** | `#FF6B2B` | Primary CTAs, QuickDrops flash badges & lightning logo mark |
| **Saffron Gold** | `#FFB020` | Ratings, QuickPass perks, cart counters & highlights |
| **Teal Fresh** | `#0D9488` | QuickNow 20–30 min ETA badges, cashback & stock indicators |
| **Warm Cream** | `#FAF7F2` | Artisan market canvas (never sterile flat white) |

### Signature Product Concepts
- **⚡ QuickNow** — Instant 20–30 min delivery from chilled neighborhood **QuickHub** dark stores
- **🌅 QuickDawn** — Scheduled next-morning delivery slots (5:00 AM – 1:00 PM) with live capacity tracking
- **💳 QuickPass & QuickWallet** — Membership tier (4% cashback vs 1.5% standard), loyalty points & transactional wallet ledger
- **🔥 QuickDrops** — Flash deals with live JavaScript countdown timers
- **🥗 Chef-Curated Bundles** — One-click themed boxes (Cairo Morning Ritual, High-Protein Work Week, Friday Grill Night, Farm Harvest Box)
- **📍 8 Egyptian QuickHubs** — Maadi, Zamalek, New Cairo, Heliopolis, Dokki & Mohandessin, Sheikh Zayed, Smouha (Alexandria), and Mansoura Central

---

## 🏗️ Architecture & Laravel Best Practices

Built with pragmatic, real-world patterns practiced by **2+ year Laravel engineers** (no bloated abstractions — pure clean domain boundaries):

```mermaid
flowchart LR
    HTTP["Web / API v1 Request"] --> MW["Middleware\n(SecurityHeaders · ActiveAccount · Admin)"]
    MW --> FR["FormRequest\n(Validation + Custom Rules)"]
    FR --> CTRL["Thin Controller"]
    CTRL --> ACT["Action / Service Layer\n(PlaceOrder · CartService · CheckoutCalculator)"]
    ACT --> PAY["PaymentGatewayManager\n(Strategy: COD · Wallet · Card)"]
    ACT --> MOD["Eloquent Models\n(PHP 8.3 Attributes · Scopes · Enums)"]
    ACT --> EVT["Domain Events\n(OrderPlaced · StatusChanged · LowStock)"]
    EVT --> LST["Listeners & Notifications\n(Mail + Database · Cashback · Restock)"]
    MOD --> OBS["Observers\n(Cache Invalidation · Rating Sync)"]
    ACT --> AUD["ActivityLog Audit Trail"]
```

### Real-World Laravel Features Showcased

| Feature | Implementation in QuickMan |
|---|---|
| **Laravel 13 Attributes** | `#[Fillable]` & `#[Hidden]` across all 25 Eloquent models |
| **Backed PHP 8.3 Enums** | 10 domain enums (`OrderStatus` state machine, `DeliveryType`, `PaymentMethod`, `UserRole`, `ProductBadge`, etc.) |
| **Readonly DTOs** | `CartItemData`, `CheckoutData`, `OrderSummaryData`, `ProductFilterData`, `AddressData` |
| **Single-Responsibility Actions** | `PlaceOrderAction`, `TransitionOrderStatusAction`, `CancelOrderAction`, `ReorderAction`, `CreditWalletAction`, `DebitWalletAction`, `ApplyCouponAction`, `AdjustStockAction` |
| **Strategy Pattern (Contracts)** | `PaymentGatewayInterface` with `CashOnDeliveryGateway`, `WalletPaymentGateway` & `CardMockGateway` |
| **DB Transactions & Row Locking** | Atomic `lockForUpdate()` wallet debits/credits & QuickDawn slot capacity reservation |
| **Events, Listeners & Notifications** | Order confirmation (Mail + Database), cashback & loyalty points payout, stock restoration on cancel, low-stock staff alerts |
| **Eloquent Observers** | `ProductObserver`, `CategoryObserver`, `ReviewObserver` (auto cache invalidation & product rating recalculation) |
| **Queued Jobs** | `WarmCatalogCacheJob`, `ProcessOrderInvoiceJob` |
| **Custom Artisan Commands + Scheduler** | `quickman:check-low-stock`, `quickman:prune-abandoned-carts`, `quickman:generate-delivery-slots`, `quickman:warm-cache` in `routes/console.php` |
| **Authorization (Policies & Gates)** | `OrderPolicy`, `AddressPolicy`, `SupportTicketPolicy` + RBAC `Role` / `Permission` matrix & Gates |
| **Custom Middleware** | `EnsureUserIsAdmin`, `EnsureAccountIsActive`, `SecurityHeaders` |
| **Custom Validation Rules** | `ValidEgyptianPhone`, `SufficientStock` |
| **Custom Domain Exceptions** | `InsufficientStockException`, `InvalidCouponException`, `EmptyCartException`, `InvalidOrderTransitionException`, `ZoneUnavailableException`, `InsufficientWalletBalanceException` |
| **Reusable Traits** | `HasSlug`, `HasActiveScope`, `LogsActivity`, `Filterable` |
| **View Composers** | `ViewComposerServiceProvider` injects cached categories, active QuickHubs & live cart count |
| **Streamed CSV Exports** | Chunked memory-safe `OrdersCsvExport` & `ProductsCsvExport` |
| **Versioned REST API v1** | `/api/v1/*` with Eloquent API Resources (`ProductResource`, `CategoryResource`) |
| **Global Autoloaded Helpers** | `format_egp()`, `setting()`, `active_route()`, `quickman_initials()`, `discount_percent()`, `delivery_eta_label()` |

---

## 🛠️ Comprehensive Admin Command Center (`/admin`)

A full operations back-office built with a dedicated dark-slate sidebar UI:

- **Operations Overview Dashboard** — Revenue KPIs, 14-day interactive revenue bar chart, order pipeline breakdown, top moving SKUs, low-stock alert panel & live audit trail
- **Orders & Dispatch Console** — Search/filter by hub or status, state-machine guarded transitions, QuickMan rider assignment, full timeline history & CSV export
- **Products & Inventory** — Full CRUD, image upload, inline stock updates, low/out-of-stock filters, one-click visibility toggle & CSV export
- **Categories, Brands & Chef Bundles** — Hierarchical categories, local artisan brand tags & multi-product bundle builder
- **Customers & QuickWallet** — Lifetime spend analytics, QuickPass grant/revoke, account suspension & transactional wallet credit/debit ledger
- **Coupons & Campaign Banners** — Percentage/fixed/free-delivery promo engine & live hero/promo storefront banners
- **QuickHub Zones & Slots** — Dark-store coverage toggles + one-click **4-day QuickDawn slot generator**
- **Reviews Moderation** — Approve/hide/delete customer reviews with automatic product rating recalculation
- **Support Tickets Desk** — Multi-message threaded customer help desk with priority & resolution states
- **Staff, Riders & RBAC Matrix** — Role assignments backed by granular permissions
- **System Audit Logs** — Full searchable history of creations, updates, deletions, rider assignments & stock adjustments
- **Store Settings & Cache Controls** — Grouped runtime configuration + one-click flush & warm cache

---

## 🚀 Getting Started

```bash
# 1. Install PHP dependencies
composer install

# 2. Configure environment & MySQL database
cp .env.example .env
php artisan key:generate
mysql -u root -p < database/mysql-init.sql   # creates `quickman` & `quickman_testing` (utf8mb4)

# 3. Migrate & seed the rich QuickMan demo dataset into MySQL
php artisan migrate --seed

# 4. Link storage (for product image uploads)
php artisan storage:link

# 5. Launch local server
php artisan serve
```

> **Note:** No Node.js / npm build step is required — QuickMan ships with a crisp custom CSS design system (`public/assets/css/`) and lightweight vanilla JS (`public/assets/js/quickman.js`) ready out of the box.

### Demo Credentials (password: `password`)
| Role | Email | Access |
|---|---|---|
| **Super Admin** | `admin@quickman.eg` | Full Admin Command Center + Storefront |
| **Operations Manager** | `ops@quickman.eg` | Orders, Inventory, Hubs & Dispatch |
| **Support Agent** | `support@quickman.eg` | Tickets, Reviews & Customer Lookup |
| **Customer (QuickPass)** | `customer@quickman.eg` | Storefront, Wallet (`EGP 380`), Orders |

### Useful Artisan Commands
```bash
php artisan quickman:generate-delivery-slots --days=4
php artisan quickman:check-low-stock --notify
php artisan quickman:prune-abandoned-carts --days=7
php artisan quickman:warm-cache
php artisan test
```

---

## 🌐 API v1 Quick Reference

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/v1/health` | Service status & version heartbeat |
| `GET` | `/api/v1/categories` | Active departments with product counts |
| `GET` | `/api/v1/products` | Filterable catalog (`?q=&category=&sort=&on_sale=1`) |
| `GET` | `/api/v1/products/{slug}` | Single product resource payload |
| `GET` | `/api/v1/zones` | Active QuickHub delivery zones & ETAs |

---

## 🌿 Git Flow & Commit History

QuickMan was developed using **Git Flow** with feature branches (`chore/*`, `feature/*`, `test/*`, `docs/*`) merged cleanly into `develop` via `--no-ff`, tagged on `main` as `v1.0.0`, following **Conventional Commits** (`feat`, `fix`, `chore`, `style`, `test`, `docs`, `refactor`).

See [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) and [`CHANGELOG.md`](CHANGELOG.md) for deep technical notes.
