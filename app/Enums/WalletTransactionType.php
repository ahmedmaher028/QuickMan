<?php

namespace App\Enums;

enum WalletTransactionType: string
{
    case Credit = 'credit';
    case Debit = 'debit';
    case Cashback = 'cashback';
    case Refund = 'refund';
    case Bonus = 'bonus';

    public function label(): string
    {
        return match ($this) {
            self::Credit => 'Wallet Top-up',
            self::Debit => 'Order Payment',
            self::Cashback => 'QuickPass Cashback',
            self::Refund => 'Order Refund',
            self::Bonus => 'Welcome / Promo Bonus',
        };
    }

    public function isAddition(): bool
    {
        return $this !== self::Debit;
    }
}
