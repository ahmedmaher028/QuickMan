<?php

namespace App\DTOs;

readonly class CartItemData
{
    public function __construct(
        public int $productId,
        public string $name,
        public string $slug,
        public float $unitPrice,
        public int $quantity,
        public string $unitLabel,
        public ?string $imagePath = null,
        public int $availableStock = 0,
    ) {}

    public function lineTotal(): float
    {
        return round($this->unitPrice * $this->quantity, 2);
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId,
            'name' => $this->name,
            'slug' => $this->slug,
            'unit_price' => $this->unitPrice,
            'quantity' => $this->quantity,
            'unit_label' => $this->unitLabel,
            'image_path' => $this->imagePath,
            'available_stock' => $this->availableStock,
            'line_total' => $this->lineTotal(),
        ];
    }
}
