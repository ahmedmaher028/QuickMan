<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Observers\CategoryObserver;
use App\Observers\ProductObserver;
use App\Observers\ReviewObserver;
use App\Support\StoreContext;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(StoreContext::class);
    }

    public function boot(): void
    {
        Paginator::defaultView('components.pagination');

        Product::observe(ProductObserver::class);
        Category::observe(CategoryObserver::class);
        Review::observe(ReviewObserver::class);

        Gate::before(fn (User $user) => $user->isSuperAdmin() ? true : null);
        Gate::define('access-admin', fn (User $user) => $user->isAdmin());
        Gate::define('manage-staff', fn (User $user) => $user->isSuperAdmin() || $user->hasPermission('staff.manage'));
        Gate::define('adjust-wallet', fn (User $user) => $user->isSuperAdmin() || $user->hasPermission('wallet.adjust'));
        Gate::define('manage-settings', fn (User $user) => $user->isSuperAdmin() || $user->hasPermission('settings.manage'));
    }
}
