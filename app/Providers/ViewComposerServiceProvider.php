<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\DeliveryZone;
use App\Services\CartService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewComposerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer(['layouts.store', 'store.*'], function ($view): void {
            try {
                $navCategories = Cache::remember(
                    'quickman.nav_categories',
                    (int) config('quickman.cache.categories_ttl', 3600),
                    fn () => Category::query()->active()->root()->orderBy('sort_order')->limit(8)->get()
                );

                $activeZones = Cache::remember(
                    'quickman.active_zones',
                    (int) config('quickman.cache.zones_ttl', 3600),
                    fn () => DeliveryZone::query()->active()->orderBy('city')->orderBy('name')->get()
                );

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
