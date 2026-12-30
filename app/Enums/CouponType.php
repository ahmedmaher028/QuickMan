<?php

namespace App\Enums;

enum CouponType: string
{
    case Percentage = 'percentage';
    case Fixed = 'fixed';
    case FreeDelivery = 'free_delivery';

    public function label(): string
    {
        return match ($this) {
            self::Percentage => __('enums.coupon_type.percentage'),
            self::Fixed => __('enums.coupon_type.fixed'),
            self::FreeDelivery => __('enums.coupon_type.free_delivery'),
        };
    }
}
