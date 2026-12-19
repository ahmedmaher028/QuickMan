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
            self::CashOnDelivery => 'Pay the rider with cash or card on arrival.',
            self::Wallet => 'Pay using your QuickWallet balance and cashback.',
            self::Card => 'Visa, Mastercard or Meeza. No real charge is made in this demo.',
        };
    }
}
