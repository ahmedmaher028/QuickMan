<?php

namespace App\DTOs;

readonly class AddressData
{
    public function __construct(
        public string $label,
        public int $deliveryZoneId,
        public string $street,
        public string $building,
        public ?string $floor = null,
        public ?string $apartment = null,
        public ?string $landmark = null,
        public ?string $phone = null,
        public bool $isDefault = false,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            label: trim((string) $data['label']),
            deliveryZoneId: (int) $data['delivery_zone_id'],
            street: trim((string) $data['street']),
            building: trim((string) $data['building']),
            floor: filled($data['floor'] ?? null) ? trim((string) $data['floor']) : null,
            apartment: filled($data['apartment'] ?? null) ? trim((string) $data['apartment']) : null,
            landmark: filled($data['landmark'] ?? null) ? trim((string) $data['landmark']) : null,
            phone: filled($data['phone'] ?? null) ? trim((string) $data['phone']) : null,
            isDefault: (bool) ($data['is_default'] ?? false),
        );
    }
}
