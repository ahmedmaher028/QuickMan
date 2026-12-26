<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Observers\CategoryObserver;
use App\Observers\ProductObserver;
use App\Observers\ReviewObserver;
use App\Services\CartService;
use App\Services\LocationService;
use App\Services\StoreContext;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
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
        Gate::define('manage-stores', fn (User $user) => $user->isSuperAdmin());

        View::composer(['layouts.store', 'store.*'], function ($view): void {
            try {
                // Cache plain arrays, not Eloquent models: Laravel 13 blocks
                // unserializing model classes from the cache by default.
                $context = app(StoreContext::class);

                $navCategoryRows = Cache::remember(
                    $context->cacheKey('nav_categories'),
                    (int) config('quickman.cache.categories_ttl', 3600),
                    fn () => Category::query()->active()->root()->orderBy('sort_order')->limit(8)->get()->toArray()
                );
                $navCategories = Category::hydrate($navCategoryRows);

                $activeZoneRows = Cache::remember(
                    $context->cacheKey('active_zones'),
                    (int) config('quickman.cache.zones_ttl', 3600),
                    fn () => DeliveryZone::query()->active()->orderBy('city')->orderBy('name')->get()->toArray()
                );
                $activeZones = DeliveryZone::hydrate($activeZoneRows);

                $cart = app(CartService::class)->current();
                $locationData = app(LocationService::class)->tree();

                $view->with([
                    'navCategories' => $navCategories,
                    'activeZones' => $activeZones,
                    'currentCart' => $cart,
                    'cartCount' => $cart->itemCount(),
                    'locationData' => $locationData,
                    'selectedGovernorateId' => session('quickman_governorate_id'),
                    'selectedCityId' => session('quickman_city_id'),
                    'selectedZoneId' => session('quickman_delivery_zone_id') ?? $cart->delivery_zone_id,
                ]);
            } catch (\Throwable) {
                $view->with([
                    'navCategories' => collect(),
                    'activeZones' => collect(),
                    'currentCart' => null,
                    'cartCount' => 0,
                    'locationData' => [],
                    'selectedGovernorateId' => null,
                    'selectedCityId' => null,
                    'selectedZoneId' => null,
                ]);
            }
        });
    }
}
