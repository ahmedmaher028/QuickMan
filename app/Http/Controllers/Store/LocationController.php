<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\DeliveryZone;
use App\Models\Governorate;
use App\Services\CartService;
use App\Services\LocationService;
use App\Services\StoreContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function set(Request $request, CartService $cartService): RedirectResponse
    {
        $storeId = app(StoreContext::class)->id();

        $validated = $request->validate([
            'governorate_id' => ['nullable', 'integer', Rule::exists('governorates', 'id')->where('is_active', true)],
            'city_id' => ['nullable', 'integer', Rule::exists('cities', 'id')->where('is_active', true)],
            'delivery_zone_id' => ['nullable', 'integer', Rule::exists('delivery_zones', 'id')->where('store_id', $storeId)->where('is_active', true)],
        ], [
            'delivery_zone_id.exists' => __('flash.location.invalid_zone'),
        ]);

        $governorateId = $validated['governorate_id'] ?? null;
        $cityId = $validated['city_id'] ?? null;
        $zoneId = $validated['delivery_zone_id'] ?? null;

        if ($governorateId && $cityId) {
            $city = City::query()->find($cityId);
            if (! $city || (int) $city->governorate_id !== (int) $governorateId) {
                return back()->withErrors(['city_id' => __('flash.location.invalid_city')])->withInput();
            }
        }

        $zone = null;
        if ($zoneId) {
            $zone = DeliveryZone::query()->findOrFail($zoneId);
        }

        if (! $zone && $cityId) {
            $zone = DeliveryZone::query()->active()->where('city_id', $cityId)->orderBy('delivery_fee')->first();
            $zoneId = $zone?->id;
        }

        if ($zone && $governorateId && $zone->governorate_id && (int) $zone->governorate_id !== (int) $governorateId) {
            return back()->withErrors(['delivery_zone_id' => __('flash.location.zone_other_governorate')])->withInput();
        }

        $session = $request->session();

        foreach ([
            'quickman_governorate_id' => $governorateId,
            'quickman_city_id' => $cityId,
            'quickman_delivery_zone_id' => $zoneId,
        ] as $key => $value) {
            if ($value) {
                $session->put($key, (int) $value);
            } else {
                $session->forget($key);
            }
        }

        if ($zone) {
            $cartService->setDeliveryZone($zone);

            return back()->with('success', __('flash.location.zone_set', [
                'hub' => $zone->displayHubName(),
                'area' => $zone->displayName(),
                'eta' => $zone->eta_label,
            ]));
        }

        return back()->with('success', __('flash.location.saved'));
    }

    public function data(LocationService $locations): JsonResponse
    {
        return response()->json([
            'governorates' => $locations->tree(),
            'selected' => [
                'governorate_id' => session('quickman_governorate_id'),
                'city_id' => session('quickman_city_id'),
                'delivery_zone_id' => session('quickman_delivery_zone_id'),
            ],
        ]);
    }

    public function governorates(): JsonResponse
    {
        $governorates = Governorate::query()
            ->where('is_active', true)
            ->with(['cities' => fn ($query) => $query->where('is_active', true)->orderBy('name')])
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return response()->json(['governorates' => $governorates]);
    }
}
