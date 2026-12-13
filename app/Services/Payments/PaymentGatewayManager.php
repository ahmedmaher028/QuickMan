<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;
use App\Enums\PaymentMethod;
use InvalidArgumentException;

class PaymentGatewayManager
{
    public function __construct(
        private readonly CashOnDeliveryGateway $cod,
        private readonly WalletPaymentGateway $wallet,
        private readonly CardMockGateway $card,
    ) {}

    public function driver(PaymentMethod|string $method): PaymentGatewayInterface
    {
        $key = $method instanceof PaymentMethod ? $method->value : $method;

        return match ($key) {
            PaymentMethod::CashOnDelivery->value => $this->cod,
            PaymentMethod::Wallet->value => $this->wallet,
            PaymentMethod::Card->value => $this->card,
            default => throw new InvalidArgumentException("Unsupported payment gateway [{$key}]."),
        };
    }
}
