<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\DeliveryZone;
use App\Services\CartService;
use App\Support\StoreContext;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewComposerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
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

                $view->with([
                    'navCategories' => $navCategories,
                    'activeZones' => $activeZones,
                    'currentCart' => $cart,
                    'cartCount' => $cart->itemCount(),
                ]);
            } catch (\Throwable) {
                $view->with([
                    'navCategories' => collect(),
                    'activeZones' => collect(),
                    'currentCart' => null,
                    'cartCount' => 0,
                ]);
            }
        });
    }
}
