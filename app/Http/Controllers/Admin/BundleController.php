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
        $bundles = Bundle::query()->with('products')->latest()->get();
        $products = Product::query()->active()->orderBy('name')->get();

        return view('admin.bundles.index', compact('bundles', 'products'));
    }

    public function store(BundleRequest $request): RedirectResponse
    {
        $data = collect($request->validated())->except('product_ids')->all();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);

        $bundle = Bundle::query()->create($data);

        $sync = collect($request->input('product_ids', []))->mapWithKeys(fn ($id) => [$id => ['quantity' => 1]])->all();
        $bundle->products()->sync($sync);

        return back()->with('success', "Bundle \"{$bundle->name}\" created.");
    }

    public function destroy(Bundle $bundle): RedirectResponse
    {
        $bundle->delete();

        return back()->with('success', 'Bundle deleted.');
    }
}
