<?php

namespace App\Exceptions;

use RuntimeException;

class InvalidCouponException extends RuntimeException
{
    public static function notFound(string $code): self
    {
        return new self("Coupon code \"{$code}\" was not found.");
    }

    public static function expired(string $code): self
    {
        return new self("Coupon code \"{$code}\" has expired or is not active yet.");
    }

    public static function minimumNotMet(float $minimum): self
    {
        return new self('Minimum order amount of '.format_egp($minimum).' is required for this coupon.');
    }

    public static function usageLimitReached(string $code): self
    {
        return new self("Coupon code \"{$code}\" has reached its maximum usage limit.");
    }

    public static function userLimitReached(string $code): self
    {
        return new self("You have already used coupon code \"{$code}\" the maximum number of times.");
    }
}
