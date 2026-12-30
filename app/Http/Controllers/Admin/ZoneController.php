<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ZoneRequest;
use App\Models\DeliveryZone;
use App\Services\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ZoneController extends Controller
{
    public function index(): View
    {
        $zones = DeliveryZone::query()->withCount(['deliverySlots', 'orders'])->orderBy('city')->get();

        return view('admin.zones.index', compact('zones'));
    }

    public function store(ZoneRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        DeliveryZone::query()->create($data);
        $this->forgetZoneCache();

        return back()->with('success', __('flash.admin.zone_added', ['name' => translate_seeded_value('locations.zones.'.($data['slug'] ?? ''), $data['name'])]));
    }

    public function toggle(DeliveryZone $zone): RedirectResponse
    {
        $zone->update(['is_active' => ! $zone->is_active]);
        $this->forgetZoneCache();

        return back()->with('success', $zone->is_active
            ? __('flash.admin.zone_live', ['name' => $zone->displayName()])
            : __('flash.admin.zone_paused', ['name' => $zone->displayName()]));
    }

    public function generateSlots(): RedirectResponse
    {
        Artisan::call('quickman:generate-delivery-slots', ['--days' => 4]);

        Artisan::output();

        return back()->with('success', __('flash.admin.slots_refreshed'));
    }

    private function forgetZoneCache(): void
    {
        Cache::forget(app(StoreContext::class)->cacheKey('active_zones'));
    }
}
