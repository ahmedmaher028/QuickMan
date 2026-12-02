<?php

namespace App\DTOs;

readonly class OrderSummaryData
{
    public function __construct(
        public float $subtotal,
        public float $discountAmount,
        public float $deliveryFee,
        public float $taxAmount,
        public float $tipAmount,
        public float $total,
        public float $estimatedCashback,
        public bool $freeDeliveryApplied = false,
        public ?string $couponCode = null,
    ) {}

    public function toArray(): array
    {
        return [
            'subtotal' => round($this->subtotal, 2),
            'discount_amount' => round($this->discountAmount, 2),
            'delivery_fee' => round($this->deliveryFee, 2),
            'tax_amount' => round($this->taxAmount, 2),
            'tip_amount' => round($this->tipAmount, 2),
            'total' => round($this->total, 2),
            'estimated_cashback' => round($this->estimatedCashback, 2),
            'free_delivery_applied' => $this->freeDeliveryApplied,
            'coupon_code' => $this->couponCode,
        ];
    }
}
