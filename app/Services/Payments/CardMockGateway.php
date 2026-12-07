<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Support\Str;

class CardMockGateway implements PaymentGatewayInterface
{
    public function code(): string
    {
        return 'card';
    }

    public function charge(Order $order): array
    {
        return [
            'status' => PaymentStatus::Paid,
            'reference' => 'QM-CARD-'.strtoupper(Str::random(10)),
            'message' => 'Card payment authorized (simulated sandbox gateway).',
        ];
    }

    public function refund(Order $order, ?string $reason = null): bool
    {
        return true;
    }
}
