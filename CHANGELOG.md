# Changelog

Notable changes to QuickMan. Releases follow `vMAJOR.MINOR.PATCH` tags.

## Unreleased

### Added
- Multi-store tenancy on a shared database: `stores` table, `store_id` columns on tenant tables, `BelongsToStore` global `store` scope, request-scoped `StoreContext`, `ResolveStore` middleware, per-store slug uniqueness and store-prefixed cache keys.
- Seeded QuickMan Alexandria storefront alongside the default QuickMan (Cairo) storefront, with store-scoped catalog, marketing, orders and staff/customers.
- Storefront store selector (header and mobile drawer) and admin topbar store switcher; super-admin store management page at `/admin/stores` with scoped store statistics and store detail updates, protected by the `manage-stores` gate.
- Dedicated staff login at `/admin/login` with a guest layout, staff-only authentication, inactive/customer rejection, guest redirects from `/admin` to the staff login, and store-scoped admin sessions.
- Grouped offers (built on the `Bundle` model and `bundle_product` pivot): per-product quantities, offer schedule (`starts_at`, `ends_at`), sort order, live/scheduled/expired/hidden status badges, admin create/edit/update/toggle/delete screens and validation.
- Primary `/offers` storefront route with `/bundles` retained as an alias; storefront grouped-offer cards show per-product quantities, total units, stock warnings and disabled states.
- Stock-aware grouped-offer cart additions: `CartService::addBundle()` adds only active, in-stock items within quantity limits, returns added units and skipped product names, rejects non-live offers with 404 and reports unavailable items in the flash message.
- Advertising banner management: edit/update workflow, image upload with replacement/removal (stored under `banners/`), background gradient, CTA fields, scheduling (`starts_at`, `ends_at`), sort order, placement support for `hero`, `promo`, `shop` and `offers`, live/scheduled/expired/hidden status badges and richer admin previews.
- Storefront banner rendering for all four placements: homepage hero (gradient/background image), homepage promo cards (with images), shop/category banner strip via `x-ad-banner`, and offers banner strip.
- Brand identity: custom SVG mark, full/light wordmarks and favicon in `public/assets/images/` and `public/favicon.svg`, wired into storefront, admin and auth layouts.
- Bulk demo dataset via `BulkDemoSeeder`: 5,000 users, 140 categories, 2,000 products and 87,000 orders (about 304k order items and ~5k addresses), balanced across two stores and idempotent on re-run.
- Feature test coverage for store scoping (`MultiTenantIsolationTest`), branding (`BrandingTest`), admin login/store management/switching (`AdminAccessTest`), grouped offers (`GroupedOfferTest`) and advertising banners (`AdvertisingBannerTest`).
- Local product images under `public/assets/products/` with attribution in `public/assets/products/CREDITS.md`.

### Changed
- Reworked the storefront templates, CSS and JS into a cleaner, consistent design system with shared Blade components (`x-icon`, product and bundle cards, `x-ad-banner`) and local product photography.
- Reworked the admin UI around `.adm-*` classes, a shared sidebar layout, clearer tables, filters, form error states, grouped-offer product/quantity picker and banner previews.
- Rewrote account and auth pages to match the updated storefront, and added a dedicated admin guest layout.
- Replaced "Basket" wording with "Cart" consistently across the app and views.
- Simplified the service layer by consolidating actions, DTOs, events, jobs and listeners into `app/Services`, and removed the obsolete layers.
- Rewrote README, architecture notes and this changelog in a plainer project voice with explicit admin access instructions and demo credentials.
- Simplified notification, payment method and settings copy.
- Updated marketing seed copy to present grouped offers and `/offers` links.

### Fixed
- Fixed MySQL/MariaDB session timezone handling with `DB_TIMEZONE=+00:00` to prevent Cairo DST gap errors.
- Fixed home page 500 caused by cached catalog data and cache serialization settings.
- Fixed product rating aggregates to count approved reviews only, including after moderation changes.
- Fixed cart item ownership checks and added quantity validation (1–25 per item).
- Made default address handling transactional.
- Restricted admin rider assignment to active, non-deleted users with the rider role.
- Eager loaded delivery address/zone data on order details.
- Updated factories so users are active by default and products, orders and zones create valid related records.

## [1.0.1] - 2026-12-28

### Changed
- Switched the default database configuration to MySQL 8 and added `database/mysql-init.sql`.
- Pointed the test environment at the `quickman_testing` MySQL database.
- Fixed analytics grouping queries for MySQL `ONLY_FULL_GROUP_BY`.
- Updated database setup documentation.

## [1.0.0] - 2026-12-28

### Added
- Storefront with catalog, search/filtering, product pages, cart, checkout, bundles, flash deals and customer account.
- Admin panel covering dashboard, products, categories, brands, bundles, orders, riders, customers, wallet, coupons, banners, delivery zones, reviews, support tickets, staff, audit logs and settings.
- Domain layer with enums, DTOs, actions, payment gateway strategies, events/listeners, observers, policies and custom validation rules.
- Read-only JSON API under `/api/v1`.
- Seeders for Egyptian hubs, catalog, customers, orders and marketing content.
- Initial unit tests for order transitions, coupons, phone validation, DTOs and helpers.
