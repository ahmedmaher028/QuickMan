<?php

namespace App\Contracts;

use App\Enums\PaymentStatus;
use App\Models\Order;

interface PaymentGatewayInterface
{
    public function code(): string;

    /**
     * Execute payment charge/authorization for the given order.
     *
     * @return array{status: PaymentStatus, reference: string|null, message: string}
     */
    public function charge(Order $order): array;

    /**
     * Refund a previously captured order payment.
     */
    public function refund(Order $order, ?string $reason = null): bool;
}
