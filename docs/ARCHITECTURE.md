# QuickMan Architecture Guide

## Directory Layout

```text
app/
├── Actions/          # Single-responsibility domain operations (Checkout, Wallet, Stock)
├── Console/Commands/ # Custom artisan maintenance & scheduling commands
├── Contracts/        # Interfaces (PaymentGatewayInterface)
├── DTOs/             # Readonly PHP 8.3 data transfer objects
├── Enums/            # Backed enums with labels, colors, and transition guards
├── Events/           # Domain events dispatched after state changes
├── Exceptions/       # Typed business-rule exceptions
├── Exports/          # Chunked CSV streaming export builders
├── Http/
│   ├── Controllers/  # Thin Store, Auth, Admin, and Api/V1 controllers
│   ├── Middleware/   # SecurityHeaders, EnsureUserIsAdmin, EnsureAccountIsActive
│   ├── Requests/     # Dedicated FormRequests for storefront & admin
│   └── Resources/    # Eloquent API JSON Resources
├── Jobs/             # Queued async jobs (cache warming, invoice snapshots)
├── Listeners/        # Reactions to domain events (cashback, notifications, restock)
├── Models/           # 25 Eloquent models using Laravel 13 PHP attributes
├── Notifications/    # Mail + database notifications
├── Observers/        # Cache invalidation & rating sync hooks
├── Policies/         # Resource authorization rules
├── Providers/        # AppServiceProvider & ViewComposerServiceProvider
├── Rules/            # Custom validation rules (ValidEgyptianPhone, SufficientStock)
├── Services/         # Coordinating services & payment strategy drivers
├── Support/          # Global autoloaded helper functions
└── Traits/           # HasSlug, HasActiveScope, LogsActivity, Filterable
```

## Key Design Decisions

1. **No unnecessary Repository wrappers**: Eloquent models paired with local query scopes, `Filterable`, and focused Action classes keep the codebase readable, idiomatic, and maintainable.
2. **State Machine in Enum**: `OrderStatus::allowedTransitions()` guarantees invalid transitions (e.g., `Delivered -> Preparing`) throw `InvalidOrderTransitionException` at the domain boundary.
3. **Immutable Snapshots**: Orders snapshot shipping address (`shipping_snapshot`) and item metadata (`product_name`, `unit_price`, `product_sku`) so historical receipts remain accurate even if catalog items change later.
4. **Row-level Locking**: `CreditWalletAction`, `DebitWalletAction`, and QuickDawn slot reservation execute inside `DB::transaction()` with `lockForUpdate()` to prevent race conditions.
5. **Zero-Node Asset Pipeline**: Clean custom CSS and vanilla JS inside `public/assets/` allow immediate execution on any PHP 8.3+ host without requiring npm builds.
