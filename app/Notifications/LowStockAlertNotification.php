<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LowStockAlertNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly Product $product) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => __('notifications.low_stock.title', ['product' => $this->product->displayName()]),
            'message' => __('notifications.low_stock.message', ['count' => $this->product->stock_quantity, 'sku' => $this->product->sku]),
            'product_id' => $this->product->id,
            'url' => '/admin/products?stock_state=low',
        ];
    }
}
