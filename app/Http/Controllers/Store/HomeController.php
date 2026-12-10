<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Bundle;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $heroBanner = Banner::query()->live()->placement('hero')->first();
        $promoBanners = Banner::query()->live()->placement('promo')->limit(2)->get();

        $featuredCategories = Category::query()->active()->featured()->withCount(['products' => fn ($q) => $q->active()])->limit(8)->get();

        $featuredProducts = Cache::remember(
            'quickman.featured_products',
            (int) config('quickman.cache.featured_products_ttl', 900),
            fn () => Product::query()->with(['category', 'brand'])->active()->featured()->inStock()->limit(8)->get()
        );

        $flashDeals = Cache::remember(
            'quickman.flash_deals',
            (int) config('quickman.cache.featured_products_ttl', 900),
            fn () => Product::query()->with(['category', 'brand'])->active()->flashDeals()->inStock()->limit(4)->get()
        );

        $bakeryPicks = Product::query()
            ->with(['category', 'brand'])
            ->active()
            ->whereHas('category', fn ($q) => $q->whereIn('slug', ['quick-bakery', 'quick-kitchen']))
            ->limit(4)
            ->get();

        $bundles = Bundle::query()->active()->where('is_featured', true)->with('products')->limit(4)->get();
        $artisanBrands = Brand::query()->active()->artisan()->limit(6)->get();
        $zones = DeliveryZone::query()->active()->orderBy('city')->get();

        return view('store.home', compact(
            'heroBanner',
            'promoBanners',
            'featuredCategories',
            'featuredProducts',
            'flashDeals',
            'bakeryPicks',
            'bundles',
            'artisanBrands',
            'zones',
        ));
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'zone_preference' => ['nullable', 'string', 'max:80'],
        ]);

        NewsletterSubscriber::query()->updateOrCreate(
            ['email' => $validated['email']],
            [
                'zone_preference' => $validated['zone_preference'] ?? null,
                'is_subscribed' => true,
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ]
        );

        return back()->with('success', 'You are subscribed to QuickMan morning drops & flash coupons!');
    }
}
