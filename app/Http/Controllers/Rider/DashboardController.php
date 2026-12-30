<?php

namespace App\Http\Controllers\Rider;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $rider = $request->user();
        $zoneIds = $rider->riderZones()->pluck('delivery_zones.id')->all();

        $activeDeliveries = Order::query()
            ->with(['user', 'deliveryZone', 'items'])
            ->where('rider_id', $rider->id)
            ->whereIn('status', OrderStatus::activeValues())
            ->orderBy('created_at')
            ->get();

        $availableDeliveries = Order::query()
            ->with(['user', 'deliveryZone', 'items'])
            ->whereNull('rider_id')
            ->whereIn('delivery_zone_id', $zoneIds)
            ->whereIn('status', [
                OrderStatus::Packed->value,
                OrderStatus::ReadyForPickup->value,
                OrderStatus::OutForDelivery->value,
            ])
            ->oldest()
            ->limit(10)
            ->get();

        $completedToday = Order::query()
            ->where('rider_id', $rider->id)
            ->where('status', OrderStatus::Delivered->value)
            ->whereDate('delivered_at', today())
            ->count();

        $completedTotal = Order::query()
            ->where('rider_id', $rider->id)
            ->where('status', OrderStatus::Delivered->value)
            ->count();

        $tipsEarned = (float) Order::query()
            ->where('rider_id', $rider->id)
            ->where('status', OrderStatus::Delivered->value)
            ->sum('tip_amount');

        $recentCompleted = Order::query()
            ->with(['deliveryZone', 'user'])
            ->where('rider_id', $rider->id)
            ->where('status', OrderStatus::Delivered->value)
            ->latest('delivered_at')
            ->limit(5)
            ->get();

        $zones = $rider->riderZones()->get();

        return view('rider.dashboard', compact(
            'rider',
            'zones',
            'activeDeliveries',
            'availableDeliveries',
            'completedToday',
            'completedTotal',
            'tipsEarned',
            'recentCompleted',
        ));
    }
}
