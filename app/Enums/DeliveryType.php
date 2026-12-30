<?php

namespace App\Enums;

enum DeliveryType: string
{
    case QuickNow = 'quick_now';
    case QuickDawn = 'quick_dawn';

    public function label(): string
    {
        return match ($this) {
            self::QuickNow => __('enums.delivery_type.quick_now'),
            self::QuickDawn => __('enums.delivery_type.quick_dawn'),
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::QuickNow => __('enums.delivery_type.badge_quick_now'),
            self::QuickDawn => __('enums.delivery_type.badge_quick_dawn'),
        };
    }

    public function baseFee(): float
    {
        return match ($this) {
            self::QuickNow => (float) config('quickman.delivery.quicknow_fee', 25.00),
            self::QuickDawn => (float) config('quickman.delivery.quickdawn_fee', 15.00),
        };
    }
}
