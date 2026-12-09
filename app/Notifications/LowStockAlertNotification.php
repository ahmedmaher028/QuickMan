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
            'title' => "Low stock: {$this->product->name}",
            'message' => "Only {$this->product->stock_quantity} unit(s) left (SKU: {$this->product->sku}).",
            'product_id' => $this->product->id,
            'url' => '/admin/products?stock_state=low',
        ];
    }
}
