# Architecture

QuickMan is a standard Laravel monolith. There is no separate frontend app, no repository layer and no message broker. The structure is meant to be easy to follow for someone joining the project: controllers handle HTTP, form requests validate input, services hold business rules, and Eloquent models handle persistence. Tenant awareness is built into the request lifecycle through middleware and a scoped trait rather than a separate database per store.

## Directory Layout

```text
app/
├── Console/Commands/   # Scheduled maintenance commands
├── Enums/              # Backed enums for status, payment, roles, badges
├── Exceptions/         # Typed business exceptions
├── Exports/            # Streamed CSV exports
├── helpers.php         # Global formatting, pricing and image URL helpers
├── Http/
│   ├── Controllers/    # Store, Auth, Admin and Api\V1 controllers
│   ├── Middleware/     # Security headers, admin access, active account, store resolution
│   ├── Requests/       # Storefront and admin form requests
│   └── Resources/      # API resources
├── Models/             # Eloquent models
├── Notifications/      # Order and low-stock notifications
├── Observers/          # Cache invalidation and review aggregate updates
├── Policies/           # Order, address and support ticket authorization
├── Providers/          # App service provider and view composers
├── Rules/              # ValidEgyptianPhone, SufficientStock
├── Services/           # Cart, checkout, orders, wallet, inventory, settings, media, store context
└── Traits/             # HasSlug, HasActiveScope, LogsActivity, Filterable, BelongsToStore
```

Views are split into `resources/views/store`, `account`, `auth`, `admin`, `layouts` and `components`. The storefront and admin each have their own layout and stylesheet; shared components include `x-icon`, `x-product-card`, `x-bundle-card` and `x-ad-banner`.

## Request Flow

1. Routes in `routes/web.php` map storefront, account, auth, admin and API requests. Admin console routes sit behind `auth` and the `admin` (`EnsureUserIsAdmin`) middleware. The staff login at `/admin/login` is handled separately by `Admin\AuthController`.
2. Global web middleware appends `SecurityHeaders`, `EnsureAccountIsActive` and `ResolveStore`. `ResolveStore` also runs on API routes.
3. Controllers keep HTTP concerns only: loading data, calling a service and returning a view or redirect.
4. Form requests validate and authorize input where rules are non-trivial (for example `Admin\ProductRequest`, `Admin\BundleRequest`, `Admin\BannerRequest`).
5. Services own the business rules:
   - `CartService` manages carts, cart items, quantity/stock checks and stock-aware grouped-offer additions.
   - `OrderService` places orders, reserves stock, applies wallet/coupon effects and transitions order state where relevant.
   - `CheckoutCalculator` centralizes subtotal, discount, delivery fee, VAT and tip math.
   - `WalletService` and `InventoryService` wrap balance and stock mutations in transactions with row locking.
   - `CouponService`, `PaymentService`, `SettingService`, `AnalyticsService` and `RecommendationService` isolate their respective domains.
   - `MediaUploadService` stores uploaded product and banner images on the configured disk and deletes replaced files.
   - `StoreContext` exposes the active tenant to models, caches and view composers.
6. Payments go through `PaymentService`, which resolves the gateway for `cod`, `wallet` or `card`. Card is a demo gateway and never charges real money.

## Multi-Store Tenancy

QuickMan uses a shared database with tenant scoping instead of one database per storefront.

- **Stores.** The `stores` table holds storefront profiles (`name`, `slug`, `domain`, `tagline`, support details, currency, timezone, primary color, active/default flags). `StoreSeeder` creates the default QuickMan (Cairo) store and QuickMan Alexandria.
- **Tenant columns and scope.** Tenant-owned tables carry `store_id`. Models use the `BelongsToStore` trait, which:
  - registers a global Eloquent scope named `store` filtering queries by `store_id = app(StoreContext::class)->id()`;
  - fills `store_id` from the context automatically on `creating` when unset;
  - provides the `store()` relation.
- **Slug uniqueness.** `HasSlug` generates slugs unique within the current store (and ignores the tenant scope when checking existing slugs for store-owned models).
- **StoreContext.** A singleton holding the active `Store`. It can run callbacks inside another store's context via `run(Store $store, Closure $callback)` (used by seeders and tests) and builds store-prefixed cache keys with `cacheKey()`. `ResolveStore` calls `forget()` after each request in a `finally` block.
- **ResolveStore order.** For each request, `ResolveStore` resolves the active store in this priority:
  1. A non-super admin (`role` can access admin but is not super admin) with a `store_id` is always locked to their assigned store, ignoring session/request overrides.
  2. A requested store:
     - API: active store matching the `X-Store` header or `store` query parameter (by slug).
     - Web: active store matching session `current_store_id`, otherwise an active store whose `domain` matches the request host.
  3. The authenticated user's assigned `store_id`, if any.
  4. The default store (`Store::defaultStore()`, falling back to the first active store).
- **Switching stores.** `Store\StoreSwitchController` (`POST /store/switch`) updates the session `current_store_id` to an active store for the storefront. `Admin\StoreController@switch` (`POST /admin/stores/switch`) does the same for the admin session and is restricted to super admins through the `manage-stores` gate. The storefront header/drawer and the admin topbar expose these forms. Super admins can also view and update stores on `/admin/stores`; other admin roles receive a 403.
- **View data.** For non-API requests, `ResolveStore` shares `currentStore` and `availableStores` (active stores) with views so layouts can render the store switcher and store name.
- **Seeding per store.** `BulkDemoSeeder` runs store base seeders inside `StoreContext::run()` for each store, then generates synthetic products, categories, users and orders scoped to that store, producing balanced demo data across both storefronts.

## Grouped Offers

Grouped offers are stored on the `Bundle` model and `bundle_product` pivot table, presented in the UI as **Grouped offers**.

- **Schema.** `bundles` holds name, slug, copy, price, compare-at price, servings, `sort_order`, schedule fields (`starts_at`, `ends_at`) and visibility/featured flags. The `bundle_product` pivot holds `quantity` per product so an offer can include multiple units of each item.
- **Scheduling and ordering.** `Bundle::scopeLive()` requires `is_active = true` with nullable `starts_at <= now` and `ends_at >= now`. `scopeOrdered()` sorts by `sort_order` then name. Helpers (`isLive()`, `scheduleStatus()`, `scheduleLabel()`, `scheduleBadgeClass()`, `totalUnits()`) drive admin status badges and storefront unit counts.
- **Routes.** `/offers` (`offers.index`) is the primary storefront link; `/bundles` (`bundles.index`) remains a working alias to the same controller action. Admin routes live under `/admin/bundles` (`index`, `store`, `edit`, `update`, `toggle`, `destroy`) and are labelled "Grouped offers" in the sidebar.
- **Admin validation and syncing.** `Admin\BundleRequest` requires at least two distinct products belonging to the current store, quantities between 1 and 25, a valid price/compare-at price, optional schedule dates where `ends_at` must be on/after `starts_at`, and sort order. `Admin\BundleController` prepares the data and syncs pivot quantities on create/update. Create and edit share the reusable `admin/bundles/_form.blade.php` partial.
- **Storefront visibility.** `CatalogController@bundles` and `HomeController` query live offers that have active products, ordered by sort order, and eager load active products with their pivot quantities. `x-bundle-card` shows per-product quantities, total units, stock warnings, and disables the add button when nothing can be fulfilled.
- **Stock-aware cart addition.** `CartService::addBundle()` returns `['units' => int, 'skipped' => list<string>]`. It adds each active product at its configured quantity only when existing cart quantity + required quantity stays within stock and the per-item cart limit; inactive, insufficient-stock or over-limit items are skipped and listed back to the customer. `CartController@addBundle` returns 404 for offers that are not live and flashes an error if zero units could be added.

## Advertising Banners

- **Model.** `Banner` stores title, subtitle, badge, CTA label/URL, optional image path, CSS gradient background, placement, sort order, `starts_at`/`ends_at` and active flag. `Banner::PLACEMENTS` defines `hero` (homepage hero), `promo` (homepage promo cards), `shop` (shop and category pages) and `offers` (offers page).
- **Live filtering and ordering.** `scopeLive()` filters active banners within their schedule window; `scopePlacement($placement)` orders by `sort_order` then `id`; schedule helpers (`scheduleStatus()`, `scheduleLabel()`, `scheduleBadgeClass()`) power admin status badges (Live, Scheduled, Expired, Hidden).
- **Admin management.** `Admin\BannerRequest` validates placement, dates (`ends_at` on/after `starts_at`), image uploads up to 4 MB and sort order. `Admin\BannerController` supports index, create, edit, update, toggle and delete. Uploads use `MediaUploadService` into `banners/`; replacing or removing an image deletes the old file. `admin/banners/_form.blade.php` is shared by the create panel on the index and the edit page, and the index renders gradient previews with thumbnails, placement/status badges, schedule windows and sort order.
- **Storefront rendering.** `HomeController` loads the first live `hero` banner and up to two live `promo` banners. `CatalogController` passes the live `shop` banner to shop/category pages and the live `offers` banner to the offers page. The hero and promo cards accept background images and gradients; `x-ad-banner` renders the strip banner used on shop and offers pages.

## Brand Identity

Brand assets are local SVGs: `public/assets/images/quickman-mark.svg` (green rounded tile with cream Q ring and amber leaf tail), `quickman-logo.svg`, `quickman-logo-light.svg` and `public/favicon.svg`. Storefront, admin, admin guest and auth layouts include the favicon and render the mark image alongside an HTML wordmark, while CSS tokens and layout accents follow the brand palette. `BrandingTest` verifies the assets exist and are referenced.

## Design Decisions

**State machine in the enum.** `OrderStatus::allowedTransitions()` defines which transitions are legal. Invalid jumps throw `InvalidOrderTransitionException`, both in the admin status form and in the customer cancel flow, so the rule lives in one place.

**Immutable order snapshots.** Orders store `shipping_snapshot` and item copies (`product_name`, `product_sku`, `unit_price`, `line_total`). Editing a product or deleting an address later does not change past receipts.

**Transactions and locking.** Wallet updates, stock changes and QuickDawn slot reservations use `DB::transaction()` with `lockForUpdate()` so concurrent requests cannot overspend a wallet or overbook a slot. Address defaulting is also transactional.

**Cart ownership and limits.** Cart item update/remove routes verify the item belongs to the current cart before changing it, and quantity is validated against `quickman.cart.max_quantity_per_item`.

**Cache stores plain data.** `config/cache.php` disables PHP class serialization (`serializable_classes => false`), so cached catalog and analytics payloads are plain arrays/scalars rather than Eloquent models. Cache keys are store-prefixed through `StoreContext::cacheKey()` and invalidated by observers and the settings service when underlying records change.

**Review aggregates.** Only approved reviews count toward `products.rating_avg` and `products.reviews_count`. `ReviewObserver` recalculates these when reviews are created, updated, approved, hidden or deleted.

**Filtering.** List screens use the `Filterable` trait and explicit `filterBy*` scopes. Admin controllers pass only the filter keys their forms expose (`search`, `status`, `priority`, `zone`, `delivery_type`, `payment_status`, etc.).

**Product and banner images.** Seeded products and banners use paths under `assets/...`; uploaded files use the public disk (`products/` or `banners/`). Both resolve through the `product_image_url()` helper so views can render a single URL regardless of source.

**Database timezone.** MySQL and MariaDB connections use `DB_TIMEZONE`, defaulting to `+00:00` in `config/database.php`, to keep session timestamps aligned with UTC and avoid DST gap errors for Cairo-localized data.

**Authorization.** `OrderPolicy`, `AddressPolicy` and `SupportTicketPolicy` guard customer-owned resources. Admin capabilities use `UserRole::canAccessAdmin()` plus gates (`access-admin`, `manage-staff`, `adjust-wallet`, `manage-settings`, `manage-stores`) where super admins pass via `Gate::before`. Store management and the admin store switcher are restricted to super admins with `manage-stores`.

## Testing

Feature tests run against MySQL `quickman_testing` with `RefreshDatabase`. Most tests create only the fixtures they need (zone, category, product, banner, user) instead of running full seeders, keeping them fast and independent of demo content. Seeder-focused tests use `StoreSeeder`/`MarketingSeeder` where seeding behaviour is the subject, and `MultiTenantIsolationTest` verifies store scoping across contexts.

The suite currently covers 64 tests / 369 assertions across storefront, checkout, account, review aggregation, admin operations, admin access and store switching, multi-tenant isolation, grouped offers, advertising banners, branding and unit tests for pure logic (order status transitions, coupon rules, Egyptian phone validation, helpers).

## Frontend Assets

The storefront and admin are server-rendered Blade templates. Styles and small scripts are served directly from `public/assets/`:

- `quickman.css` / `quickman.js` — storefront design tokens, layout, product cards, offer cards, ad banners, hero/promo image treatments, cart interactions, countdowns
- `admin.css` / `admin.js` — admin layout, sidebar toggle, tables, forms, banner previews, grouped-offer product pickers, confirmation prompts

Brand marks and logos live in `public/assets/images/` with `public/favicon.svg`. There is no dependency on Vite for the running application. Dynamic inline styles are limited to data-driven values such as banner gradients and image URLs, progress widths or chart bar heights.
