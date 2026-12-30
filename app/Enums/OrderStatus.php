<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Preparing = 'preparing';
    case Packed = 'packed';
    case ReadyForPickup = 'ready_for_pickup';
    case OutForDelivery = 'out_for_delivery';
    case NearYou = 'near_you';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Pending => __('enums.order_status.pending'),
            self::Confirmed => __('enums.order_status.confirmed'),
            self::Preparing => __('enums.order_status.preparing'),
            self::Packed => __('enums.order_status.packed'),
            self::ReadyForPickup => __('enums.order_status.ready_for_pickup'),
            self::OutForDelivery => __('enums.order_status.out_for_delivery'),
            self::NearYou => __('enums.order_status.near_you'),
            self::Delivered => __('enums.order_status.delivered'),
            self::Cancelled => __('enums.order_status.cancelled'),
            self::Refunded => __('enums.order_status.refunded'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'amber',
            self::Confirmed => 'sky',
            self::Preparing => 'indigo',
            self::Packed => 'teal',
            self::ReadyForPickup => 'sky',
            self::OutForDelivery => 'orange',
            self::NearYou => 'indigo',
            self::Delivered => 'teal',
            self::Cancelled => 'rose',
            self::Refunded => 'slate',
        };
    }

    public function step(): int
    {
        return match ($this) {
            self::Pending => 1,
            self::Confirmed => 2,
            self::Preparing => 3,
            self::Packed => 4,
            self::ReadyForPickup => 5,
            self::OutForDelivery => 6,
            self::NearYou => 7,
            self::Delivered => 8,
            self::Cancelled, self::Refunded => 0,
        };
    }

    /**
     * Valid next states for the order state machine.
     *
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::Preparing, self::Cancelled],
            self::Preparing => [self::Packed, self::OutForDelivery, self::Cancelled],
            self::Packed => [self::ReadyForPickup, self::OutForDelivery, self::Cancelled],
            self::ReadyForPickup => [self::OutForDelivery, self::Cancelled],
            self::OutForDelivery => [self::NearYou, self::Delivered, self::Cancelled],
            self::NearYou => [self::Delivered, self::Cancelled],
            self::Delivered => [self::Refunded],
            self::Cancelled, self::Refunded => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    public function isCancellable(): bool
    {
        return in_array($this, [self::Pending, self::Confirmed, self::Preparing], true);
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Delivered, self::Cancelled, self::Refunded], true);
    }

    /**
     * Ordered pipeline steps used to render customer-facing progress bars.
     *
     * @return list<self>
     */
    public static function pipelineSteps(): array
    {
        return [
            self::Pending,
            self::Confirmed,
            self::Preparing,
            self::Packed,
            self::ReadyForPickup,
            self::OutForDelivery,
            self::NearYou,
            self::Delivered,
        ];
    }

    /**
     * Active statuses that still require operational attention.
     *
     * @return list<string>
     */
    public static function activeValues(): array
    {
        return array_map(
            fn (self $status) => $status->value,
            array_filter(self::pipelineSteps(), fn (self $status) => $status !== self::Delivered),
        );
    }
}
