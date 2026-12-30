<?php

namespace App\Exceptions;

use RuntimeException;

class InvalidCouponException extends RuntimeException
{
    public static function notFound(string $code): self
    {
        return new self(__('exceptions.coupon.not_found', ['code' => $code]));
    }

    public static function expired(string $code): self
    {
        return new self(__('exceptions.coupon.expired', ['code' => $code]));
    }

    public static function minimumNotMet(float $minimum): self
    {
        return new self(__('exceptions.coupon.minimum', ['amount' => format_egp($minimum)]));
    }

    public static function usageLimitReached(string $code): self
    {
        return new self(__('exceptions.coupon.usage_limit', ['code' => $code]));
    }

    public static function userLimitReached(string $code): self
    {
        return new self(__('exceptions.coupon.user_limit', ['code' => $code]));
    }
}
