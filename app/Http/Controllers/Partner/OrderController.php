<?php

namespace App\Http\Controllers\Partner;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $store = app(StoreContext::class)->store();

        $orders = Order::query()
            ->with(['user', 'deliveryZone', 'rider'])
            ->withCount('items')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('search'), function ($query) use ($request): void {
                $term = trim((string) $request->input('search'));
                $query->where(function ($q) use ($term): void {
                    $q->where('order_number', 'like', "%{$term}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $statuses = OrderStatus::cases();

        return view('partner.orders.index', compact('store', 'orders', 'statuses'));
    }

    public function show(Order $order): View
    {
        $store = app(StoreContext::class)->store();
        $order->load(['user', 'deliveryZone', 'deliverySlot', 'rider', 'items', 'subscription.plan', 'statusHistories.changedBy']);

        return view('partner.orders.show', compact('store', 'order'));
    }

    public function updateStatus(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        $store = app(StoreContext::class)->store();
        abort_unless($store->isApproved(), 403, __('flash.partner.store_approved_orders'));

        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $next = OrderStatus::from($validated['status']);
        $partnerStatuses = [
            OrderStatus::Confirmed,
            OrderStatus::Preparing,
            OrderStatus::Packed,
            OrderStatus::ReadyForPickup,
            OrderStatus::OutForDelivery,
            OrderStatus::Cancelled,
        ];

        if (! in_array($next, $partnerStatuses, true)) {
            return back()->with('error', __('flash.partner.order_status_restricted'));
        }

        try {
            if ($next === OrderStatus::Cancelled) {
                $orders->cancel($order, $request->user(), $validated['note'] ?? __('flash.order.cancelled_by_store'));
            } else {
                $orders->transition($order, $next, $request->user(), $validated['note'] ?? null);
            }
        } catch (InvalidOrderTransitionException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('flash.order.status_updated', ['number' => $order->order_number, 'status' => $next->label()]));
    }
}
