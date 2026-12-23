<?php

namespace App\Services;

use App\Enums\DeliveryType;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\DeliveryZone;
use App\Models\User;

class CheckoutCalculator
{
    public function calculate(
        Cart $cart,
        DeliveryType $deliveryType = DeliveryType::QuickNow,
        ?DeliveryZone $zone = null,
        ?Coupon $coupon = null,
        ?User $user = null,
        float $tipAmount = 0.0,
    ): array {
        $cart->loadMissing('items.product');

        $subtotal = $cart->subtotal();
        $threshold = (float) ($zone?->free_delivery_threshold ?? setting('free_delivery_threshold', config('quickman.delivery.free_delivery_threshold', 450)));

        $baseFee = match ($deliveryType) {
            DeliveryType::QuickDawn => (float) setting('quickdawn_fee', config('quickman.delivery.quickdawn_fee', 15)),
            DeliveryType::QuickNow => (float) ($zone?->delivery_fee ?? setting('quicknow_fee', config('quickman.delivery.quicknow_fee', 25))),
        };

        $freeDeliveryApplied = $subtotal >= $threshold && $subtotal > 0;
        $deliveryFee = $freeDeliveryApplied ? 0.0 : $baseFee;

        $discountAmount = 0.0;
        if ($coupon && $coupon->isCurrentlyValid() && $subtotal >= (float) $coupon->min_order_amount) {
            $discountAmount = $coupon->calculateDiscount($subtotal, $deliveryFee);
            if ($coupon->type->value === 'free_delivery') {
                $deliveryFee = 0.0;
                $freeDeliveryApplied = true;
            }
        }

        $taxableAmount = max(0.0, $subtotal - ($coupon?->type->value === 'free_delivery' ? 0.0 : $discountAmount));
        $vatRate = (float) config('quickman.tax.vat_rate', 0);
        $taxAmount = round($taxableAmount * $vatRate, 2);

        $effectiveDiscount = $coupon?->type->value === 'free_delivery' ? 0.0 : $discountAmount;
        $total = round(max(0.0, $subtotal - $effectiveDiscount + $deliveryFee + $taxAmount + max(0.0, $tipAmount)), 2);

        $cashbackRate = $user ? $user->cashbackRate() : (float) config('quickman.loyalty.cashback_rate_standard', 0.015);
        $estimatedCashback = round($total * $cashbackRate, 2);

        return [
            'subtotal' => round($subtotal, 2),
            'discount_amount' => round($discountAmount, 2),
            'delivery_fee' => round($deliveryFee, 2),
            'tax_amount' => round($taxAmount, 2),
            'tip_amount' => round(max(0.0, $tipAmount), 2),
            'total' => $total,
            'estimated_cashback' => $estimatedCashback,
            'free_delivery_applied' => $freeDeliveryApplied,
            'coupon_code' => $coupon?->code,
        ];
    }
}
