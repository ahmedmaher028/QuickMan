<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        $brands = Brand::query()->withCount('products')->orderBy('name')->paginate(20);

        return view('admin.brands.index', compact('brands'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'origin_country' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:400'],
        ]);

        $data['is_local_artisan'] = $request->boolean('is_local_artisan');
        $data['is_active'] = true;

        Brand::query()->create($data);

        return back()->with('success', __('flash.admin.brand_added'));
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $brand->delete();

        return back()->with('success', __('flash.admin.brand_deleted', ['name' => $brand->name]));
    }
}
