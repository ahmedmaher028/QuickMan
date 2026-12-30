<?php

namespace App\Http\Controllers\Store;

use App\Exceptions\InvalidOrderTransitionException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()
            ->with(['deliveryZone', 'items'])
            ->paginate(10);

        return view('account.orders', compact('orders'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['items', 'address.deliveryZone', 'deliveryZone', 'deliverySlot', 'rider', 'subscription.plan', 'statusHistories.changedBy']);

        return view('account.order-show', compact('order'));
    }

    public function cancel(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        try {
            $orders->cancel($order, $request->user(), $request->input('reason', __('flash.order.cancelled_by_customer')));
        } catch (InvalidOrderTransitionException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('flash.order.cancelled', ['number' => $order->order_number]));
    }

    public function reorder(Order $order, OrderService $orders): RedirectResponse
    {
        Gate::authorize('view', $order);
        $count = $orders->reorder($order);

        return redirect()->route('cart.index')
            ->with('success', __('flash.order.reordered', ['count' => $count, 'number' => $order->order_number]));
    }
}
