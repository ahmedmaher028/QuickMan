<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\ProductFilterData;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogApiController extends Controller
{
    public function health(): JsonResponse
    {
        return response()->json([
            'app' => config('quickman.brand.name', 'QuickMan'),
            'status' => 'operational',
            'version' => '1.0.1',
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    public function categories(): AnonymousResourceCollection
    {
        $categories = Category::query()->active()->withCount(['products' => fn ($q) => $q->active()])->orderBy('sort_order')->get();

        return CategoryResource::collection($categories);
    }

    public function products(Request $request): AnonymousResourceCollection
    {
        $filters = ProductFilterData::fromArray($request->all());
        $products = Product::query()
            ->with(['category', 'brand'])
            ->active()
            ->filter($filters->toArray())
            ->paginate(min(50, max(1, $request->integer('per_page', 12))));

        return ProductResource::collection($products);
    }

    public function product(Product $product): ProductResource
    {
        abort_unless($product->is_active, 404);

        return new ProductResource($product->load(['category', 'brand']));
    }

    public function zones(): JsonResponse
    {
        $zones = DeliveryZone::query()->active()->orderBy('city')->get([
            'id', 'name', 'slug', 'city', 'hub_name', 'hub_code', 'delivery_fee', 'free_delivery_threshold', 'eta_minutes',
        ]);

        return response()->json(['data' => $zones]);
    }
}
