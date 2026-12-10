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
            ->subject("QuickMan Order {$this->order->order_number} Confirmed!")
            ->greeting("Hi {$notifiable->name},")
            ->line("We received your order {$this->order->order_number} totaling ".format_egp($this->order->total).'.')
            ->line('Fulfillment: '.$this->order->delivery_type->label())
            ->action('Track Live Order', url('/orders/'.$this->order->order_number))
            ->line('Thank you for shopping at lightning speed with QuickMan!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => "Order {$this->order->order_number} placed",
            'message' => 'Total '.format_egp($this->order->total).' · '.$this->order->delivery_type->label(),
            'order_number' => $this->order->order_number,
            'url' => '/orders/'.$this->order->order_number,
        ];
    }
}
