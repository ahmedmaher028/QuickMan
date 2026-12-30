<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-stores');

        $stores = Store::query()
            ->with('owner')
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'suspended', 'rejected')")
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        $storeIds = $stores->pluck('id');

        $customerCounts = DB::table('users')
            ->selectRaw('store_id, COUNT(*) as total')
            ->whereIn('store_id', $storeIds)
            ->where('role', 'customer')
            ->whereNull('deleted_at')
            ->groupBy('store_id')
            ->pluck('total', 'store_id');

        $productCounts = DB::table('products')
            ->selectRaw('store_id, COUNT(*) as total')
            ->whereIn('store_id', $storeIds)
            ->whereNull('deleted_at')
            ->groupBy('store_id')
            ->pluck('total', 'store_id');

        $orderStats = DB::table('orders')
            ->selectRaw("store_id, COUNT(*) as orders_count, SUM(CASE WHEN status NOT IN ('cancelled', 'refunded') THEN total ELSE 0 END) as revenue")
            ->whereIn('store_id', $storeIds)
            ->whereNull('deleted_at')
            ->groupBy('store_id')
            ->get()
            ->keyBy('store_id');

        $storeStats = $stores->mapWithKeys(function (Store $store) use ($customerCounts, $productCounts, $orderStats): array {
            $orders = $orderStats->get($store->id);

            return [$store->id => [
                'customers' => (int) ($customerCounts[$store->id] ?? 0),
                'products' => (int) ($productCounts[$store->id] ?? 0),
                'orders' => (int) ($orders->orders_count ?? 0),
                'revenue' => (float) ($orders->revenue ?? 0),
            ]];
        });

        return view('admin.stores.index', compact('stores', 'storeStats'));
    }

    public function update(Request $request, Store $store): RedirectResponse
    {
        Gate::authorize('manage-stores');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'domain' => ['nullable', 'string', 'max:190', Rule::unique('stores', 'domain')->ignore($store->id)],
            'tagline' => ['nullable', 'string', 'max:220'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:190'],
            'city' => ['nullable', 'string', 'max:80'],
            'primary_color' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($store->is_default && ! $validated['is_active']) {
            return back()
                ->withErrors(['store' => __('flash.admin.default_store_active')])
                ->withInput();
        }

        $store->update($validated);

        return back()->with('success', __('flash.admin.store_updated', ['name' => $store->name]));
    }

    public function approve(Store $store): RedirectResponse
    {
        Gate::authorize('manage-stores');

        if ($store->isDefault()) {
            return back()->withErrors(['store' => __('flash.admin.default_store_approved')]);
        }

        $store->update([
            'status' => 'approved',
            'is_active' => true,
            'approved_at' => now(),
            'suspended_at' => null,
            'rejection_reason' => null,
        ]);

        return back()->with('success', __('flash.admin.store_approved', ['name' => $store->name]));
    }

    public function reject(Request $request, Store $store): RedirectResponse
    {
        Gate::authorize('manage-stores');

        if ($store->isDefault()) {
            return back()->withErrors(['store' => __('flash.admin.default_store_cannot_reject')]);
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $store->update([
            'status' => 'rejected',
            'is_active' => false,
            'rejection_reason' => $validated['rejection_reason'],
            'suspended_at' => null,
        ]);

        return back()->with('success', __('flash.admin.store_rejected', ['name' => $store->name]));
    }

    public function suspend(Store $store): RedirectResponse
    {
        Gate::authorize('manage-stores');

        if ($store->isDefault()) {
            return back()->withErrors(['store' => __('flash.admin.default_store_active')]);
        }

        $store->update([
            'status' => 'suspended',
            'is_active' => false,
            'suspended_at' => now(),
        ]);

        return back()->with('success', __('flash.admin.store_suspended', ['name' => $store->name]));
    }

    public function reactivate(Store $store): RedirectResponse
    {
        Gate::authorize('manage-stores');

        $store->update([
            'status' => 'approved',
            'is_active' => true,
            'approved_at' => $store->approved_at ?? now(),
            'suspended_at' => null,
            'rejection_reason' => null,
        ]);

        return back()->with('success', __('flash.admin.store_reactivated', ['name' => $store->name]));
    }

    public function switch(Request $request): RedirectResponse
    {
        Gate::authorize('manage-stores');

        $validated = $request->validate([
            'store_id' => ['required', 'integer', Rule::exists('stores', 'id')->where('is_active', true)->where('status', 'approved')],
        ]);

        $store = Store::query()->findOrFail($validated['store_id']);
        $request->session()->put('current_store_id', $store->id);

        return back()->with('success', __('flash.admin.viewing_store', ['name' => $store->name]));
    }
}
