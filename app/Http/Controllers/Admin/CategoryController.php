<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()->with('parent')->withCount('products')->orderBy('sort_order')->paginate(20);
        $parents = Category::query()->root()->orderBy('name')->get();

        return view('admin.categories.index', compact('categories', 'parents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $storeId = app(StoreContext::class)->id();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('store_id', $storeId)],
            'description' => ['nullable', 'string', 'max:400'],
            'icon' => ['nullable', 'string', 'max:60'],
            'color_hex' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);

        Category::query()->create($data);

        return back()->with('success', __('flash.admin.category_created'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $storeId = app(StoreContext::class)->id();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('store_id', $storeId)->whereNot('id', $category->id)],
            'description' => ['nullable', 'string', 'max:400'],
            'color_hex' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        $category->update($data);

        return back()->with('success', __('flash.admin.category_updated', ['name' => $category->displayName()]));
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', __('flash.admin.category_deleted', ['name' => $category->displayName()]));
    }
}
