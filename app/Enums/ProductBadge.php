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
            self::FreshDaily => 'Fresh Daily',
            self::BestSeller => 'Best Seller',
            self::FlashDrop => 'QuickDrop',
            self::Organic => 'Organic',
            self::ChefPick => "Chef's Pick",
            self::NewArrival => 'New',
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
