<?php

namespace App\Actions\Coupons;

use App\Exceptions\InvalidCouponException;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;

class ApplyCouponAction
{
    public function execute(string $code, float $subtotal, ?User $user = null): Coupon
    {
        $normalized = strtoupper(trim($code));
        $coupon = Coupon::query()->where('code', $normalized)->first();

        if (! $coupon) {
            throw InvalidCouponException::notFound($normalized);
        }

        if (! $coupon->is_active || ($coupon->starts_at && $coupon->starts_at->isFuture()) || ($coupon->expires_at && $coupon->expires_at->isPast())) {
            throw InvalidCouponException::expired($normalized);
        }

        if ($coupon->usage_limit !== null && $coupon->times_used >= $coupon->usage_limit) {
            throw InvalidCouponException::usageLimitReached($normalized);
        }

        if ($subtotal < (float) $coupon->min_order_amount) {
            throw InvalidCouponException::minimumNotMet((float) $coupon->min_order_amount);
        }

        if ($user) {
            $usedByUser = Order::query()
                ->where('user_id', $user->id)
                ->where('coupon_id', $coupon->id)
                ->whereNotIn('status', ['cancelled'])
                ->count();

            if ($usedByUser >= $coupon->usage_limit_per_user) {
                throw InvalidCouponException::userLimitReached($normalized);
            }
        }

        return $coupon;
    }
}
