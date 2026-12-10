<?php

namespace App\Listeners;

use App\Actions\Wallet\CreditWalletAction;
use App\Enums\OrderStatus;
use App\Enums\WalletTransactionType;
use App\Events\OrderStatusChanged;
use App\Notifications\OrderStatusUpdatedNotification;
use App\Services\AnalyticsService;

class HandleOrderStatusChangedListener
{
    public function __construct(
        private readonly CreditWalletAction $creditWallet,
        private readonly AnalyticsService $analytics,
    ) {}

    public function handle(OrderStatusChanged $event): void
    {
        $this->analytics->forgetCache();
        $order = $event->order->loadMissing('user');

        if ($order->user) {
            $order->user->notify(new OrderStatusUpdatedNotification($order, $event->toStatus));

            if ($event->toStatus === OrderStatus::Delivered && (float) $order->cashback_earned > 0) {
                $points = (int) round((float) $order->total * config('quickman.loyalty.points_per_egp', 1));
                $order->user->increment('loyalty_points', $points);

                $this->creditWallet->execute(
                    user: $order->user,
                    amount: (float) $order->cashback_earned,
                    type: WalletTransactionType::Cashback,
                    description: "Cashback earned on order {$order->order_number}",
                    order: $order,
                );
            }
        }
    }
}
