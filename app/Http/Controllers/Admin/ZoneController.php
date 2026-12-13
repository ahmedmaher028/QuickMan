<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ZoneRequest;
use App\Models\DeliveryZone;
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
        Cache::forget('quickman.active_zones');

        return back()->with('success', "QuickHub zone \"{$data['name']}\" added.");
    }

    public function toggle(DeliveryZone $zone): RedirectResponse
    {
        $zone->update(['is_active' => ! $zone->is_active]);
        Cache::forget('quickman.active_zones');

        return back()->with('success', "{$zone->name} is now ".($zone->is_active ? 'live' : 'paused').'.');
    }

    public function generateSlots(): RedirectResponse
    {
        Artisan::call('quickman:generate-delivery-slots', ['--days' => 4]);

        return back()->with('success', trim(Artisan::output()) ?: 'Delivery slots refreshed.');
    }
}
