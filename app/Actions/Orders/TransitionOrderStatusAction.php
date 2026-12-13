<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Events\OrderStatusChanged;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TransitionOrderStatusAction
{
    public function execute(Order $order, OrderStatus $nextStatus, ?User $actor = null, ?string $note = null): Order
    {
        $from = $order->status;

        if ($from === $nextStatus) {
            return $order;
        }

        if (! $from->canTransitionTo($nextStatus)) {
            throw new InvalidOrderTransitionException($from, $nextStatus);
        }

        DB::transaction(function () use ($order, $from, $nextStatus, $actor, $note): void {
            $timestamps = match ($nextStatus) {
                OrderStatus::Confirmed => ['confirmed_at' => now()],
                OrderStatus::Preparing => ['preparing_at' => now()],
                OrderStatus::OutForDelivery => ['dispatched_at' => now()],
                OrderStatus::Delivered => [
                    'delivered_at' => now(),
                    'payment_status' => PaymentStatus::Paid,
                ],
                OrderStatus::Cancelled => ['cancelled_at' => now(), 'cancellation_reason' => $note],
                OrderStatus::Refunded => ['payment_status' => PaymentStatus::Refunded],
                default => [],
            };

            $order->update(array_merge(['status' => $nextStatus], $timestamps));

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'changed_by' => $actor?->id,
                'from_status' => $from,
                'to_status' => $nextStatus,
                'note' => $note ?? "Transitioned to {$nextStatus->label()}",
            ]);
        });

        $order->refresh();
        OrderStatusChanged::dispatch($order, $from, $nextStatus);

        return $order;
    }
}
