<?php

namespace App\Http\Controllers\Store;

use App\Enums\ProductBadge;
use App\Http\Controllers\Controller;
use App\Http\Requests\Store\ReviewRequest;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Bundle;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Services\RecommendationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = Product::normalizeFilters($request->all());

        $products = Product::query()
            ->with(['category', 'brand'])
            ->active()
            ->filter($filters)
            ->paginate((int) config('quickman.pagination.storefront_products', 12))
            ->withQueryString();

        $categories = Category::query()->active()->root()->withCount(['products' => fn ($q) => $q->active()])->orderBy('sort_order')->get();
        $brands = Brand::query()->active()->orderBy('name')->get();
        $badges = ProductBadge::cases();
        $shopBanner = Banner::query()->live()->placement('shop')->first();

        return view('store.shop', compact('products', 'categories', 'brands', 'badges', 'filters', 'shopBanner'));
    }

    public function category(Category $category, Request $request): View
    {
        $request->merge(['category' => $category->slug]);

        return $this->index($request);
    }

    public function deals(): View
    {
        $flashDeals = Product::query()->with(['category', 'brand'])->active()->flashDeals()->get();
        $onSaleProducts = Product::query()->with(['category', 'brand'])->active()->onSale()->orderByDesc('sales_count')->paginate(12);

        return view('store.deals', compact('flashDeals', 'onSaleProducts'));
    }

    public function bundles(): View
    {
        $bundles = Bundle::query()
            ->live()
            ->whereHas('products', fn ($query) => $query->active())
            ->with(['products' => fn ($query) => $query->active()->with('category')->orderBy('name')])
            ->ordered()
            ->get();
        $offerBanner = Banner::query()->live()->placement('offers')->first();

        return view('store.bundles', compact('bundles', 'offerBanner'));
    }

    public function show(Product $product, RecommendationService $recommendations): View
    {
        abort_unless($product->is_active, 404);

        $product->increment('views_count');
        $product->load(['category', 'brand', 'approvedReviews.user']);

        $related = $recommendations->relatedTo($product, 4);
        $paired = $recommendations->frequentlyBoughtTogether($product, 4);

        return view('store.product', compact('product', 'related', 'paired'));
    }

    public function storeReview(Product $product, ReviewRequest $request): RedirectResponse
    {
        $hasPurchased = Order::query()
            ->where('user_id', $request->user()->id)
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->exists();

        Review::query()->updateOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $product->id],
            [
                'rating' => $request->integer('rating'),
                'title' => $request->string('title')->toString(),
                'body' => $request->string('body')->toString(),
                'is_verified_purchase' => $hasPurchased,
                'is_approved' => true,
            ]
        );

        return back()->with('success', __('flash.catalog.review_posted'));
    }
}
