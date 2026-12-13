<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CashOnDelivery = 'cod';
    case Wallet = 'wallet';
    case Card = 'card';

    public function label(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'Cash on Delivery',
            self::Wallet => 'QuickWallet Balance',
            self::Card => 'Credit / Debit Card',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'Pay your QuickMan rider with cash or POS on arrival.',
            self::Wallet => 'Instant checkout using your QuickWallet & cashback balance.',
            self::Card => 'Simulated secure card payment (Visa / Mastercard / Meeza).',
        };
    }
}
