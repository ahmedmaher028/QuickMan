<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;
use App\Enums\PaymentStatus;
use App\Models\Order;

class CashOnDeliveryGateway implements PaymentGatewayInterface
{
    public function code(): string
    {
        return 'cod';
    }

    public function charge(Order $order): array
    {
        return [
            'status' => PaymentStatus::Pending,
            'reference' => 'COD-'.$order->order_number,
            'message' => 'Payment scheduled for collection upon delivery.',
        ];
    }

    public function refund(Order $order, ?string $reason = null): bool
    {
        return true;
    }
}
