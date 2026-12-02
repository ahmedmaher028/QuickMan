<?php

namespace App\DTOs;

use App\Enums\DeliveryType;
use App\Enums\PaymentMethod;

readonly class CheckoutData
{
    public function __construct(
        public int $userId,
        public int $addressId,
        public int $zoneId,
        public DeliveryType $deliveryType,
        public PaymentMethod $paymentMethod,
        public ?int $deliverySlotId = null,
        public ?string $couponCode = null,
        public ?string $notes = null,
        public float $tipAmount = 0.0,
        public bool $leaveAtDoor = false,
    ) {}

    public static function fromArray(int $userId, array $data): self
    {
        return new self(
            userId: $userId,
            addressId: (int) $data['address_id'],
            zoneId: (int) $data['delivery_zone_id'],
            deliveryType: DeliveryType::from($data['delivery_type']),
            paymentMethod: PaymentMethod::from($data['payment_method']),
            deliverySlotId: isset($data['delivery_slot_id']) ? (int) $data['delivery_slot_id'] : null,
            couponCode: filled($data['coupon_code'] ?? null) ? strtoupper(trim($data['coupon_code'])) : null,
            notes: $data['notes'] ?? null,
            tipAmount: max(0.0, (float) ($data['tip_amount'] ?? 0)),
            leaveAtDoor: (bool) ($data['leave_at_door'] ?? false),
        );
    }
}
