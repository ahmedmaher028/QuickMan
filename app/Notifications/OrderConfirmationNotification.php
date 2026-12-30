<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfirmationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Order $order) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('notifications.order_confirmation.subject', ['number' => $this->order->order_number]))
            ->greeting(__('notifications.order_confirmation.greeting', ['name' => $notifiable->name]))
            ->line(__('notifications.order_confirmation.received', ['number' => $this->order->order_number, 'total' => format_egp($this->order->total)]))
            ->line(__('notifications.order_confirmation.delivery', ['type' => $this->order->delivery_type->label()]))
            ->action(__('notifications.order_confirmation.action'), url('/orders/'.$this->order->order_number))
            ->line(__('notifications.order_confirmation.footer'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => __('notifications.order_confirmation.title', ['number' => $this->order->order_number]),
            'message' => __('notifications.order_confirmation.message', ['total' => format_egp($this->order->total), 'type' => $this->order->delivery_type->label()]),
            'order_number' => $this->order->order_number,
            'url' => '/orders/'.$this->order->order_number,
        ];
    }
}
