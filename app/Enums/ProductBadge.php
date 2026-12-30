<?php

namespace App\Enums;

enum ProductBadge: string
{
    case FreshDaily = 'fresh_daily';
    case BestSeller = 'best_seller';
    case FlashDrop = 'flash_drop';
    case Organic = 'organic';
    case ChefPick = 'chef_pick';
    case NewArrival = 'new_arrival';

    public function label(): string
    {
        return match ($this) {
            self::FreshDaily => __('enums.product_badge.fresh_daily'),
            self::BestSeller => __('enums.product_badge.best_seller'),
            self::FlashDrop => __('enums.product_badge.flash_drop'),
            self::Organic => __('enums.product_badge.organic'),
            self::ChefPick => __('enums.product_badge.chef_pick'),
            self::NewArrival => __('enums.product_badge.new_arrival'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::FreshDaily => 'teal',
            self::BestSeller => 'indigo',
            self::FlashDrop => 'orange',
            self::Organic => 'emerald',
            self::ChefPick => 'amber',
            self::NewArrival => 'sky',
        };
    }
}
