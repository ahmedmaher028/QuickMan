<?php

namespace App\Notifications;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Order $order,
        public readonly OrderStatus $status,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => __('notifications.order_status.title', ['number' => $this->order->order_number, 'status' => $this->status->label()]),
            'message' => __('notifications.order_status.message', ['number' => $this->order->order_number, 'status' => $this->status->label()]),
            'order_number' => $this->order->order_number,
            'status' => $this->status->value,
            'url' => '/orders/'.$this->order->order_number,
        ];
    }
}
