<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BundleRequest;
use App\Models\Bundle;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BundleController extends Controller
{
    public function index(): View
    {
        $bundles = Bundle::query()->with('products')->ordered()->get();
        $products = Product::query()->orderBy('name')->get();

        return view('admin.bundles.index', compact('bundles', 'products'));
    }

    public function store(BundleRequest $request): RedirectResponse
    {
        $bundle = Bundle::query()->create($this->prepareData($request, true));
        $this->syncProducts($bundle, $request);

        return redirect()->route('admin.bundles.index')
            ->with('success', __('flash.admin.bundle_created', ['name' => $bundle->name]));
    }

    public function edit(Bundle $bundle): View
    {
        $bundle->load('products');
        $products = Product::query()->orderBy('name')->get();

        return view('admin.bundles.edit', compact('bundle', 'products'));
    }

    public function update(BundleRequest $request, Bundle $bundle): RedirectResponse
    {
        $bundle->update($this->prepareData($request, $bundle->is_active));
        $this->syncProducts($bundle, $request);

        return redirect()->route('admin.bundles.index')
            ->with('success', __('flash.admin.bundle_updated', ['name' => $bundle->name]));
    }

    public function toggle(Bundle $bundle): RedirectResponse
    {
        $bundle->update(['is_active' => ! $bundle->is_active]);

        return back()->with('success', $bundle->is_active
            ? __('flash.admin.bundle_active', ['name' => $bundle->name])
            : __('flash.admin.bundle_hidden', ['name' => $bundle->name]));
    }

    public function destroy(Bundle $bundle): RedirectResponse
    {
        $name = $bundle->name;
        $bundle->delete();

        return back()->with('success', __('flash.admin.bundle_deleted', ['name' => $name]));
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(BundleRequest $request, bool $defaultActive): array
    {
        $data = $request->safe()->except(['product_ids', 'quantities']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : $defaultActive;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['starts_at'] = $request->filled('starts_at') ? $data['starts_at'] : null;
        $data['ends_at'] = $request->filled('ends_at') ? $data['ends_at'] : null;

        return $data;
    }

    private function syncProducts(Bundle $bundle, BundleRequest $request): void
    {
        $quantities = collect($request->input('quantities', []));

        $sync = collect($request->input('product_ids', []))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->mapWithKeys(fn (int $id) => [
                $id => ['quantity' => max(1, min(25, (int) $quantities->get($id, 1)))],
            ])
            ->all();

        $bundle->products()->sync($sync);
    }
}
