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
            self::CashOnDelivery => __('enums.payment_method.cod'),
            self::Wallet => __('enums.payment_method.wallet'),
            self::Card => __('enums.payment_method.card'),
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::CashOnDelivery => __('enums.payment_method.description_cod'),
            self::Wallet => __('enums.payment_method.description_wallet'),
            self::Card => __('enums.payment_method.description_card'),
        };
    }
}
