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
            self::Credit => __('enums.wallet_transaction_type.credit'),
            self::Debit => __('enums.wallet_transaction_type.debit'),
            self::Cashback => __('enums.wallet_transaction_type.cashback'),
            self::Refund => __('enums.wallet_transaction_type.refund'),
            self::Bonus => __('enums.wallet_transaction_type.bonus'),
        };
    }

    public function isAddition(): bool
    {
        return $this !== self::Debit;
    }
}
