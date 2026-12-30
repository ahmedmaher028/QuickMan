<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use App\Models\User;
use App\Services\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RiderController extends Controller
{
    public function index(Request $request): View
    {
        $storeId = app(StoreContext::class)->id();

        $riders = User::query()
            ->where('store_id', $storeId)
            ->where('role', UserRole::Rider->value)
            ->with('riderZones')
            ->withCount([
                'assignedDeliveries as active_deliveries_count' => fn ($query) => $query->whereIn('status', OrderStatus::activeValues()),
                'assignedDeliveries as completed_deliveries_count' => fn ($query) => $query->where('status', OrderStatus::Delivered->value),
            ])
            ->when($request->filled('status'), fn ($query) => $query->where('rider_status', $request->input('status')))
            ->orderByRaw("FIELD(rider_status, 'pending', 'approved', 'suspended', 'rejected')")
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $zones = DeliveryZone::query()->orderBy('city')->orderBy('name')->get();

        $statusCounts = User::query()
            ->where('store_id', $storeId)
            ->where('role', UserRole::Rider->value)
            ->selectRaw("COALESCE(rider_status, 'approved') as status, COUNT(*) as total")
            ->groupByRaw("COALESCE(rider_status, 'approved')")
            ->pluck('total', 'status');

        return view('admin.riders.index', compact('riders', 'zones', 'statusCounts'));
    }

    public function approve(User $rider): RedirectResponse
    {
        $this->authorizeRider($rider);

        $rider->update([
            'rider_status' => 'approved',
            'rider_approved_at' => now(),
            'is_active' => true,
        ]);

        return back()->with('success', __('flash.admin.rider_approved', ['name' => $rider->name]));
    }

    public function reject(Request $request, User $rider): RedirectResponse
    {
        $this->authorizeRider($rider);

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $rider->update([
            'rider_status' => 'rejected',
            'rider_notes' => $validated['reason'] ?? $rider->rider_notes,
            'is_active' => true,
        ]);

        return back()->with('success', __('flash.admin.rider_rejected', ['name' => $rider->name]));
    }

    public function suspend(User $rider): RedirectResponse
    {
        $this->authorizeRider($rider);

        $rider->update([
            'rider_status' => 'suspended',
            'is_active' => true,
        ]);

        return back()->with('success', __('flash.admin.rider_suspended', ['name' => $rider->name]));
    }

    public function assignZones(Request $request, User $rider): RedirectResponse
    {
        $this->authorizeRider($rider);
        $storeId = app(StoreContext::class)->id();

        $validated = $request->validate([
            'zone_ids' => ['nullable', 'array'],
            'zone_ids.*' => ['integer', Rule::exists('delivery_zones', 'id')->where('store_id', $storeId)],
        ]);

        $zoneIds = array_values(array_unique($validated['zone_ids'] ?? []));
        $rider->riderZones()->sync($zoneIds);

        return back()->with('success', __('flash.admin.zones_updated', ['name' => $rider->name, 'count' => count($zoneIds)]));
    }

    private function authorizeRider(User $rider): void
    {
        abort_unless((int) $rider->store_id === app(StoreContext::class)->id() && $rider->isRider(), 404);
    }
}
