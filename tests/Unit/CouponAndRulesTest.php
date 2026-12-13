<?php

namespace Tests\Unit;

use App\Enums\CouponType;
use App\Models\Coupon;
use App\Rules\ValidEgyptianPhone;
use PHPUnit\Framework\TestCase;

class CouponAndRulesTest extends TestCase
{
    public function test_percentage_coupon_respects_max_discount_cap(): void
    {
        $coupon = new Coupon([
            'type' => CouponType::Percentage,
            'value' => 25,
            'max_discount_amount' => 100,
        ]);

        $this->assertSame(100.0, $coupon->calculateDiscount(600.0, 25.0));
        $this->assertSame(50.0, $coupon->calculateDiscount(200.0, 25.0));
    }

    public function test_fixed_coupon_never_exceeds_subtotal(): void
    {
        $coupon = new Coupon([
            'type' => CouponType::Fixed,
            'value' => 150,
        ]);

        $this->assertSame(90.0, $coupon->calculateDiscount(90.0, 20.0));
    }

    public function test_free_delivery_coupon_waives_delivery_fee(): void
    {
        $coupon = new Coupon([
            'type' => CouponType::FreeDelivery,
            'value' => 0,
        ]);

        $this->assertSame(25.0, $coupon->calculateDiscount(300.0, 25.0));
    }

    public function test_valid_egyptian_phone_rule(): void
    {
        $rule = new ValidEgyptianPhone;

        $passed = true;
        $rule->validate('phone', '01012345678', function () use (&$passed): void {
            $passed = false;
        });
        $this->assertTrue($passed);

        $invalidPassed = true;
        $rule->validate('phone', '12345', function () use (&$invalidPassed): void {
            $invalidPassed = false;
        });
        $this->assertFalse($invalidPassed);
    }
}
