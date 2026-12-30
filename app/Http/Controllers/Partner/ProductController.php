<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Services\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $store = $this->currentStore();
        $categories = Category::query()->orderBy('name')->get();

        $products = Product::query()
            ->with('category')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $term = trim((string) $request->input('search'));
                $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('sku', 'like', "%{$term}%"));
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('is_active', $request->input('status') === 'active');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('partner.products.index', compact('store', 'products', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $store = $this->currentStore();
        $this->ensureApproved($store);

        $validated = $this->validated($request, $store->id);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_featured'] = false;
        $validated['low_stock_threshold'] = $validated['low_stock_threshold'] ?? 10;

        $product = Product::query()->create($validated);

        return redirect()->route('partner.products.index')
            ->with('success', __('flash.partner.product_added', ['name' => $product->displayName()]));
    }

    public function edit(Product $product): View
    {
        $store = $this->currentStore();
        $categories = Category::query()->orderBy('name')->get();

        return view('partner.products.edit', compact('store', 'product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $store = $this->currentStore();
        $this->ensureApproved($store);

        $validated = $this->validated($request, $store->id, $product->id);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['low_stock_threshold'] = $validated['low_stock_threshold'] ?? 10;

        $product->update($validated);

        return redirect()->route('partner.products.index')
            ->with('success', __('flash.partner.product_updated', ['name' => $product->displayName()]));
    }

    public function toggle(Product $product): RedirectResponse
    {
        $this->ensureApproved($this->currentStore());

        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('success', $product->is_active
            ? __('flash.partner.product_available', ['name' => $product->displayName()])
            : __('flash.partner.product_hidden', ['name' => $product->displayName()]));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $store = $this->currentStore();
        $this->ensureApproved($store);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('categories', 'name')->where('store_id', $store->id)->whereNull('deleted_at'),
            ],
        ]);

        $category = Category::query()->create([
            'name' => $validated['name'],
            'icon' => 'bag',
            'color_hex' => '#1F6F50',
            'sort_order' => (int) Category::query()->max('sort_order') + 1,
            'is_featured' => true,
            'is_active' => true,
        ]);

        return back()->with('success', __('flash.partner.category_created', ['name' => $category->displayName()]));
    }

    private function currentStore(): Store
    {
        return app(StoreContext::class)->store();
    }

    private function ensureApproved(Store $store): void
    {
        abort_unless(
            $store->isApproved(),
            403,
            __('flash.partner.store_approved_products')
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, int $storeId, ?int $productId = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('store_id', $storeId)],
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'required',
                'string',
                'max:60',
                Rule::unique('products', 'sku')->where('store_id', $storeId)->ignore($productId),
            ],
            'short_description' => ['nullable', 'string', 'max:280'],
            'description' => ['nullable', 'string', 'max:4000'],
            'price' => ['required', 'numeric', 'min:0.5'],
            'compare_at_price' => ['nullable', 'numeric', 'gt:price'],
            'unit_label' => ['required', 'string', 'max:50'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
