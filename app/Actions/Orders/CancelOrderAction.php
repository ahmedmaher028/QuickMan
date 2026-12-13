<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Events\OrderCancelled;
use App\Models\Order;
use App\Models\User;
use App\Services\Payments\PaymentGatewayManager;

class CancelOrderAction
{
    public function __construct(
        private readonly TransitionOrderStatusAction $transition,
        private readonly PaymentGatewayManager $payments,
    ) {}

    public function execute(Order $order, ?User $actor = null, ?string $reason = null): Order
    {
        $order->loadMissing('items.product', 'user');

        $cancelled = $this->transition->execute($order, OrderStatus::Cancelled, $actor, $reason ?? 'Order cancelled');

        if ($order->payment_status === PaymentStatus::Paid) {
            $this->payments->driver($order->payment_method)->refund($order, $reason);
            $cancelled->update(['payment_status' => PaymentStatus::Refunded]);
        }

        OrderCancelled::dispatch($cancelled);

        return $cancelled;
    }
}
