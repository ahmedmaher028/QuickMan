<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Bundle;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Services\StoreContext;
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

        $context = app(StoreContext::class);

        $featuredProductIds = Cache::remember(
            $context->cacheKey('featured_products'),
            (int) config('quickman.cache.featured_products_ttl', 900),
            fn () => Product::query()->active()->featured()->inStock()->orderByDesc('sales_count')->limit(8)->pluck('id')->all()
        );

        $flashDealIds = Cache::remember(
            $context->cacheKey('flash_deals'),
            (int) config('quickman.cache.featured_products_ttl', 900),
            fn () => Product::query()->active()->flashDeals()->inStock()->limit(4)->pluck('id')->all()
        );

        $featuredProducts = Product::query()
            ->with(['category', 'brand'])
            ->whereIn('id', $featuredProductIds)
            ->get()
            ->sortBy(fn (Product $product) => array_search($product->id, $featuredProductIds, true))
            ->values();

        $flashDeals = Product::query()
            ->with(['category', 'brand'])
            ->whereIn('id', $flashDealIds)
            ->get()
            ->sortBy(fn (Product $product) => array_search($product->id, $flashDealIds, true))
            ->values();

        $bundles = Bundle::query()
            ->live()
            ->where('is_featured', true)
            ->whereHas('products', fn ($query) => $query->active())
            ->with(['products' => fn ($query) => $query->active()->orderBy('name')])
            ->ordered()
            ->limit(4)
            ->get();
        $zones = DeliveryZone::query()->active()->orderBy('city')->get();

        return view('store.home', compact(
            'heroBanner',
            'promoBanners',
            'featuredCategories',
            'featuredProducts',
            'flashDeals',
            'bundles',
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
