<?php

namespace App\Http\Controllers\Rider;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    private const CLAIMABLE_STATUSES = [
        OrderStatus::Packed,
        OrderStatus::ReadyForPickup,
        OrderStatus::OutForDelivery,
    ];

    public function index(Request $request): View
    {
        $rider = $request->user();
        $zoneIds = $rider->riderZones()->pluck('delivery_zones.id')->all();

        $assigned = Order::query()
            ->with(['user', 'deliveryZone', 'items'])
            ->where('rider_id', $rider->id)
            ->whereIn('status', OrderStatus::activeValues())
            ->orderBy('created_at')
            ->get();

        $available = Order::query()
            ->with(['user', 'deliveryZone', 'items'])
            ->whereNull('rider_id')
            ->whereIn('delivery_zone_id', $zoneIds)
            ->whereIn('status', array_map(fn (OrderStatus $status) => $status->value, self::CLAIMABLE_STATUSES))
            ->oldest()
            ->get();

        $completed = Order::query()
            ->with(['user', 'deliveryZone'])
            ->where('rider_id', $rider->id)
            ->where('status', OrderStatus::Delivered->value)
            ->latest('delivered_at')
            ->limit(12)
            ->get();

        $zones = $rider->riderZones()->get();

        return view('rider.deliveries.index', compact('rider', 'assigned', 'available', 'completed', 'zones'));
    }

    public function show(Request $request, Order $order): View
    {
        $rider = $request->user();
        $zoneIds = $rider->riderZones()->pluck('delivery_zones.id')->all();

        $isAssigned = (int) $order->rider_id === (int) $rider->id;
        $isAvailable = $order->rider_id === null
            && in_array($order->status, self::CLAIMABLE_STATUSES, true)
            && in_array((int) $order->delivery_zone_id, array_map('intval', $zoneIds), true);

        abort_unless($isAssigned || $isAvailable, 403, 'This delivery is not available in your assigned zones.');

        $order->load(['user', 'deliveryZone', 'deliverySlot', 'rider', 'items', 'statusHistories.changedBy']);

        return view('rider.deliveries.show', compact('order', 'isAssigned', 'isAvailable'));
    }

    public function claim(Request $request, Order $order): RedirectResponse
    {
        $rider = $request->user();
        $zoneIds = $rider->riderZones()->pluck('delivery_zones.id')->all();

        if ($zoneIds === []) {
            return back()->with('error', 'No delivery zones are assigned to your rider account yet. Contact QuickMan operations.');
        }

        if (! in_array((int) $order->delivery_zone_id, array_map('intval', $zoneIds), true)) {
            return back()->with('error', 'This order is outside your assigned delivery zones.');
        }

        if (! in_array($order->status, self::CLAIMABLE_STATUSES, true)) {
            return back()->with('error', 'This order is not ready for rider pickup yet.');
        }

        $updated = Order::query()
            ->whereKey($order->id)
            ->whereNull('rider_id')
            ->whereIn('status', array_map(fn (OrderStatus $status) => $status->value, self::CLAIMABLE_STATUSES))
            ->update(['rider_id' => $rider->id]);

        if (! $updated) {
            return back()->with('error', 'That delivery was just claimed by another rider.');
        }

        $order->refresh();
        $order->recordActivity('rider_claimed', "Rider {$rider->name} claimed delivery {$order->order_number}");

        return redirect()->route('rider.deliveries.show', $order)
            ->with('success', "Delivery {$order->order_number} is now yours.");
    }

    public function updateStatus(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        $rider = $request->user();

        abort_unless((int) $order->rider_id === (int) $rider->id, 403, 'Only the assigned rider can update this delivery.');

        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $next = OrderStatus::from($validated['status']);

        if (! in_array($next, [OrderStatus::OutForDelivery, OrderStatus::NearYou, OrderStatus::Delivered], true)) {
            return back()->with('error', 'Riders can only mark orders out for delivery, near the customer, or delivered.');
        }

        try {
            $orders->transition($order, $next, $rider, $validated['note'] ?? null);
        } catch (InvalidOrderTransitionException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Order {$order->order_number} updated to {$next->label()}.");
    }
}
