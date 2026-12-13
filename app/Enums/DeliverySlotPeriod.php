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
            self::EarlyMorning => 'Early Rise',
            self::Morning => 'Fresh Morning',
            self::LateMorning => 'Brunch Drop',
            self::Midday => 'Midday Run',
        };
    }
}
