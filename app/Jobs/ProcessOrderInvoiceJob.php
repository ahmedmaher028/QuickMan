<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessOrderInvoiceJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Order $order) {}

    public function handle(): void
    {
        Log::info('QuickMan invoice snapshot generated', [
            'order_number' => $this->order->order_number,
            'total' => $this->order->total,
            'zone' => $this->order->deliveryZone?->hub_code,
        ]);
    }
}
