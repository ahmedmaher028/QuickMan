<?php

namespace App\Enums;

enum DeliverySlotPeriod: string
{
    case EarlyMorning = 'early_morning';
    case Morning = 'morning';
    case LateMorning = 'late_morning';
    case Midday = 'midday';

    public function label(): string
    {
        return match ($this) {
            self::EarlyMorning => __('enums.delivery_slot_period.early_morning'),
            self::Morning => __('enums.delivery_slot_period.morning'),
            self::LateMorning => __('enums.delivery_slot_period.late_morning'),
            self::Midday => __('enums.delivery_slot_period.midday'),
        };
    }
}
