# Changelog

All notable changes to **QuickMan** are documented here following [Conventional Commits](https://www.conventionalcommits.org/).

## [v1.0.0] - 2026-12-28

### Added
- **Brand & Storefront**: Unique Midnight Slate + Tangerine Blaze + Warm Cream identity with Blade templates, QuickNow/QuickDawn dual delivery modes, QuickDrops countdown deals, chef-curated bundles, product filtering, wishlist, and verified reviews.
- **Admin Command Center**: Full operations console for dashboard analytics, orders dispatch & rider assignment, products & inline inventory control, categories, brands, bundles, customers & QuickWallet adjustments, coupons, banners, QuickHub zones & slot generator, reviews moderation, support tickets, staff RBAC, audit logs, and store settings.
- **Laravel Domain Architecture**: 10 backed enums, 5 readonly DTOs, 25 Eloquent models, 19 normalized migrations, rich Egyptian seeders, 8 action classes, 3 payment gateway strategies, 4 custom exceptions, 4 traits, 3 observers, 4 domain events + listeners, 3 notifications, 2 queued jobs, 3 policies, 3 middleware, 4 Artisan commands, and scheduled tasks.
- **REST API v1**: Versioned `/api/v1/*` JSON endpoints powered by Eloquent API Resources.
- **Unit Test Suite**: PHPUnit tests covering OrderStatus state transitions, Coupon math, ValidEgyptianPhone rule, DTOs, and helpers.
