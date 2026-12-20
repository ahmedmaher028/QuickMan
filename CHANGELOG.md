# Changelog

Notable changes to QuickMan. Releases follow `vMAJOR.MINOR.PATCH` tags.

## Unreleased

### Changed
- Reworked the storefront templates, CSS and JS into a cleaner, consistent design system with shared Blade components (`x-icon`, product and bundle cards) and local product photography.
- Reworked the admin UI around `.adm-*` classes, a shared sidebar layout, clearer tables, filters and form error states.
- Rewrote account and auth pages to match the updated storefront.
- Rewrote README, architecture notes and this changelog in a plainer project voice.
- Simplified notification, payment method and settings copy.

### Fixed
- Fixed home page 500 caused by cached catalog data and cache serialization settings.
- Fixed product rating aggregates to count approved reviews only, including after moderation changes.
- Fixed cart item ownership checks and added quantity validation (1–25 per item).
- Made default address handling transactional.
- Restricted admin rider assignment to active, non-deleted users with the rider role.
- Eager loaded delivery address/zone data on order details.
- Updated factories so users are active by default and products, orders and zones create valid related records.

### Added
- Feature tests for storefront, checkout, account, review aggregation and admin flows.
- Factory states/factories for categories and delivery zones.
- Local product images under `public/assets/products/` with attribution in `public/assets/products/CREDITS.md`.
- Admin product form support for weight and storage instructions.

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
