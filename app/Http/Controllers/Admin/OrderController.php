<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Exceptions\InvalidOrderTransitionException;
use App\Exports\OrdersCsvExport;
use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use App\Services\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with(['user', 'deliveryZone', 'rider'])
            ->filter($request->only(['search', 'status', 'delivery_type', 'payment_status', 'zone']))
            ->latest()
            ->paginate((int) config('quickman.pagination.admin_default', 15))
            ->withQueryString();

        $zones = DeliveryZone::query()->orderBy('name')->get();
        $statuses = OrderStatus::cases();

        return view('admin.orders.index', compact('orders', 'zones', 'statuses'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'rider', 'deliveryZone', 'deliverySlot', 'items', 'subscription.plan', 'statusHistories.changedBy', 'coupon']);
        $storeId = app(StoreContext::class)->id();
        $riders = User::query()
            ->where('store_id', $storeId)
            ->where('role', UserRole::Rider->value)
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('rider_status')->orWhere('rider_status', 'approved'))
            ->orderBy('name')
            ->get();

        return view('admin.orders.show', compact('order', 'riders'));
    }

    public function updateStatus(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $next = OrderStatus::from($validated['status']);

        try {
            if ($next === OrderStatus::Cancelled) {
                $orders->cancel($order, $request->user(), $validated['note'] ?? __('flash.order.cancelled_by_admin'));
            } else {
                $orders->transition($order, $next, $request->user(), $validated['note'] ?? null);
            }
        } catch (InvalidOrderTransitionException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('flash.order.status_updated', ['number' => $order->order_number, 'status' => $next->label()]));
    }

    public function assignRider(Request $request, Order $order): RedirectResponse
    {
        $storeId = app(StoreContext::class)->id();

        $validated = $request->validate([
            'rider_id' => [
                'required',
                Rule::exists('users', 'id')
                    ->where('store_id', $storeId)
                    ->where('role', UserRole::Rider->value)
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],
        ], [
            'rider_id.exists' => __('flash.validation.active_rider'),
        ]);

        $rider = User::query()
            ->where('store_id', $storeId)
            ->where('role', UserRole::Rider->value)
            ->where('is_active', true)
            ->findOrFail((int) $validated['rider_id']);
        $order->update(['rider_id' => $rider->id]);
        $order->recordActivity('rider_assigned', __('flash.order.rider_assigned_activity', ['rider' => $rider->name, 'order' => $order->order_number]));

        return back()->with('success', __('flash.order.rider_assigned', ['rider' => $rider->name, 'number' => $order->order_number]));
    }

    public function export(OrdersCsvExport $export): StreamedResponse
    {
        return $export->download();
    }
}
