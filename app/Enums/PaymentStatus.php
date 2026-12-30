<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Pending => __('enums.payment_status.pending'),
            self::Paid => __('enums.payment_status.paid'),
            self::Failed => __('enums.payment_status.failed'),
            self::Refunded => __('enums.payment_status.refunded'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'amber',
            self::Paid => 'teal',
            self::Failed => 'rose',
            self::Refunded => 'slate',
        };
    }
}
