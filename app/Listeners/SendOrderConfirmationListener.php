<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Notifications\OrderConfirmationNotification;
use App\Services\AnalyticsService;

class SendOrderConfirmationListener
{
    public function __construct(private readonly AnalyticsService $analytics) {}

    public function handle(OrderPlaced $event): void
    {
        $this->analytics->forgetCache();

        if ($event->order->user) {
            $event->order->user->notify(new OrderConfirmationNotification($event->order));
        }
    }
}
