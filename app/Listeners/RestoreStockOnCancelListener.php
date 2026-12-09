<?php

namespace App\Listeners;

use App\Events\OrderCancelled;
use App\Services\AnalyticsService;

class RestoreStockOnCancelListener
{
    public function __construct(private readonly AnalyticsService $analytics) {}

    public function handle(OrderCancelled $event): void
    {
        $event->order->loadMissing('items.product', 'deliverySlot');

        foreach ($event->order->items as $item) {
            if ($item->product) {
                $item->product->increment('stock_quantity', $item->quantity);
            }
        }

        if ($event->order->deliverySlot && $event->order->deliverySlot->reserved_count > 0) {
            $event->order->deliverySlot->decrement('reserved_count');
        }

        $this->analytics->forgetCache();
    }
}
