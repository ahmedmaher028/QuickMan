<?php

namespace App\Http\Controllers\Store;

use App\Actions\Orders\CancelOrderAction;
use App\Actions\Orders\ReorderAction;
use App\Exceptions\InvalidOrderTransitionException;
use App\Http\Controllers\Controller;
use App\Models\Order;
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

        $order->load(['items', 'address.deliveryZone', 'deliveryZone', 'deliverySlot', 'rider', 'statusHistories.changedBy']);

        return view('account.order-show', compact('order'));
    }

    public function cancel(Request $request, Order $order, CancelOrderAction $cancelOrder): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        try {
            $cancelOrder->execute($order, $request->user(), $request->input('reason', 'Cancelled by customer'));
        } catch (InvalidOrderTransitionException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Order {$order->order_number} has been cancelled.");
    }

    public function reorder(Order $order, ReorderAction $reorder): RedirectResponse
    {
        Gate::authorize('view', $order);
        $count = $reorder->execute($order);

        return redirect()->route('cart.index')
            ->with('success', "Re-added {$count} available item(s) from order {$order->order_number}.");
    }
}
