# Architecture

QuickMan is a standard Laravel monolith. There is no separate frontend app, no repository layer, and no message broker. The structure is meant to be easy to follow for someone joining the project: controllers handle HTTP, form requests validate input, actions and services hold business rules, and Eloquent models handle persistence.

## Directory Layout

```text
app/
├── Actions/            # Focused write operations (orders, wallet, stock, coupons)
├── Console/Commands/   # Scheduled maintenance commands
├── Contracts/          # Payment gateway interface
├── DTOs/               # Readonly input/output objects
├── Enums/              # Backed enums for status, payment, roles, badges
├── Events/             # Domain events (order placed, status changed, low stock)
├── Exceptions/         # Typed business exceptions
├── Exports/            # Streamed CSV exports
├── Http/
│   ├── Controllers/    # Store, Auth, Admin and Api\V1 controllers
│   ├── Middleware/     # Security headers, admin access, active account check
│   ├── Requests/       # Storefront and admin form requests
│   └── Resources/      # API resources
├── Jobs/               # Queued jobs (cache warming, invoice processing)
├── Listeners/          # Event reactions (notifications, cashback, stock restore)
├── Models/             # Eloquent models
├── Notifications/      # Database/mail notifications
├── Observers/          # Cache invalidation and review aggregate updates
├── Policies/           # Order, address and support ticket authorization
├── Providers/          # App service provider and view composer provider
├── Rules/              # ValidEgyptianPhone, SufficientStock
├── Services/           # Cart, checkout calculator, settings, payments, analytics
├── Support/            # Autoloaded helpers (helpers.php)
└── Traits/             # HasSlug, HasActiveScope, LogsActivity, Filterable
```

Views are split into `resources/views/store`, `account`, `auth`, `admin`, `layouts` and `components`. The storefront and admin each have their own layout and stylesheet; components such as `x-icon`, `product-card` and `bundle-card` are shared Blade components.

## Request Flow

1. Routes in `routes/web.php` map storefront, account, auth, admin and API requests. Admin routes sit behind `auth` and the `admin` middleware.
2. Controllers keep HTTP concerns only: loading data, calling an action/service and returning a view or redirect.
3. Form requests validate and authorize input where rules are non-trivial.
4. Actions and services own the business rules:
   - `PlaceOrderAction` calculates totals, reserves stock, creates the order and items, and dispatches `OrderPlaced`.
   - `TransitionOrderStatusAction` and `CancelOrderAction` enforce the order state machine and restore stock/cashback where relevant.
   - `CreditWalletAction` / `DebitWalletAction` wrap balance changes and ledger rows in a transaction with row locking.
   - `CheckoutCalculator` centralizes subtotal, discount, delivery fee, VAT and tip math.
5. Payments go through `PaymentGatewayManager`, which resolves the gateway for `cod`, `wallet` or `card`. Card is a demo gateway and never charges real money.
6. Listeners react to order events: sending notifications, awarding cashback/loyalty, invalidating analytics caches and restoring stock on cancellation.

## Design Decisions

**State machine in the enum.** `OrderStatus::allowedTransitions()` defines which transitions are legal. Invalid jumps throw `InvalidOrderTransitionException`, both in the admin status form and in the customer cancel flow, so the rule lives in one place.

**Immutable order snapshots.** Orders store `shipping_snapshot` and item copies (`product_name`, `product_sku`, `unit_price`, `line_total`). Editing a product or deleting an address later does not change past receipts.

**Transactions and locking.** Wallet updates and QuickDawn slot reservations use `DB::transaction()` with `lockForUpdate()` so concurrent requests cannot overspend a wallet or overbook a slot. Address defaulting is also transactional.

**Cart ownership and limits.** Cart item update/remove routes verify the item belongs to the current cart before changing it, and quantity is validated against `quickman.cart.max_quantity_per_item`.

**Cache stores plain data.** `config/cache.php` disables PHP class serialization (`serializable_classes => false`), so cached catalog and analytics payloads are plain arrays/scalars rather than Eloquent models. Cache keys are invalidated by observers and the settings service when underlying records change.

**Review aggregates.** Only approved reviews count toward `products.rating_avg` and `products.reviews_count`. `ReviewObserver` recalculates these when reviews are created, updated, approved, hidden or deleted.

**Filtering.** List screens use the `Filterable` trait and explicit `filterBy*` scopes. Admin controllers pass only the filter keys their forms expose (`search`, `status`, `priority`, `zone`, `delivery_type`, `payment_status`, etc.).

**Product images.** Seeded products use paths under `assets/products/...`; uploaded images use the public disk under `storage/...`. Both resolve through the `product_image_url()` helper.

**Authorization.** `OrderPolicy`, `AddressPolicy` and `SupportTicketPolicy` guard customer-owned resources. Admin capabilities use `UserRole::canAccessAdmin()` plus gates for sensitive actions such as wallet adjustments and staff role changes (super admins pass via `Gate::before`).

## Testing

Feature tests run against MySQL `quickman_testing` with `RefreshDatabase`. Tests create only the fixtures they need (zone, category, product, user) instead of running full seeders, which keeps them fast and independent of demo content. Factories exist for users, categories, delivery zones, products and orders.

Unit tests cover pure logic: order status transitions, coupon and checkout math, Egyptian phone validation, DTOs and helpers.

## Frontend Assets

The storefront and admin are server-rendered Blade templates. Styles and small scripts are served directly from `public/assets/`:

- `quickman.css` / `quickman.js` — storefront design tokens, layout, product cards, cart interactions, countdowns
- `admin.css` / `admin.js` — admin layout, sidebar toggle, tables, forms, confirmation prompts

There is no dependency on Vite for the running application. Dynamic inline styles are limited to data-driven values (for example progress widths or chart bar heights).
