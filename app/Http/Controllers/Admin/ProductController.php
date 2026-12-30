<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ProductsCsvExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\InventoryService;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['category', 'brand'])
            ->filter($request->only(['search', 'category', 'brand', 'stock_state', 'sort']))
            ->latest()
            ->paginate((int) config('quickman.pagination.admin_default', 15))
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();
        $brands = Brand::query()->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $brands = Brand::query()->orderBy('name')->get();

        return view('admin.products.form', ['product' => new Product(['is_active' => true, 'low_stock_threshold' => 10, 'unit_label' => '1 pc']), 'categories' => $categories, 'brands' => $brands]);
    }

    public function store(ProductRequest $request, MediaUploadService $media): RedirectResponse
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_flash_deal'] = $request->boolean('is_flash_deal');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image_path'] = $media->upload($request->file('image'), 'products');
        }
        unset($data['image']);

        $product = Product::query()->create($data);

        return redirect()->route('admin.products.index')
            ->with('success', __('flash.admin.product_created', ['name' => $product->displayName()]));
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $brands = Brand::query()->orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories', 'brands'));
    }

    public function update(ProductRequest $request, Product $product, MediaUploadService $media): RedirectResponse
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_flash_deal'] = $request->boolean('is_flash_deal');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $media->delete($product->image_path);
            $data['image_path'] = $media->upload($request->file('image'), 'products');
        }
        unset($data['image']);

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', __('flash.admin.product_updated', ['name' => $product->displayName()]));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return back()->with('success', __('flash.admin.product_trashed', ['name' => $product->displayName()]));
    }

    public function adjustStock(Request $request, Product $product, InventoryService $inventory): RedirectResponse
    {
        $validated = $request->validate([
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:99999'],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        $inventory->setExact($product, (int) $validated['stock_quantity'], $validated['note'] ?? null);

        return back()->with('success', __('flash.admin.stock_updated', ['name' => $product->displayName(), 'quantity' => $validated['stock_quantity']]));
    }

    public function toggleActive(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('success', $product->is_active
            ? __('flash.admin.product_active', ['name' => $product->displayName()])
            : __('flash.admin.product_hidden', ['name' => $product->displayName()]));
    }

    public function export(ProductsCsvExport $export): StreamedResponse
    {
        return $export->download();
    }
}
