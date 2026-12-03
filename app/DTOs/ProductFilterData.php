<?php

namespace App\DTOs;

readonly class ProductFilterData
{
    public function __construct(
        public ?string $search = null,
        public ?string $categorySlug = null,
        public ?string $brandSlug = null,
        public ?string $badge = null,
        public ?float $minPrice = null,
        public ?float $maxPrice = null,
        public bool $inStockOnly = false,
        public bool $onSaleOnly = false,
        public string $sort = 'featured',
    ) {}

    public static function fromArray(array $input): self
    {
        return new self(
            search: filled($input['q'] ?? null) ? trim((string) $input['q']) : null,
            categorySlug: filled($input['category'] ?? null) ? trim((string) $input['category']) : null,
            brandSlug: filled($input['brand'] ?? null) ? trim((string) $input['brand']) : null,
            badge: filled($input['badge'] ?? null) ? trim((string) $input['badge']) : null,
            minPrice: isset($input['min_price']) && $input['min_price'] !== '' ? (float) $input['min_price'] : null,
            maxPrice: isset($input['max_price']) && $input['max_price'] !== '' ? (float) $input['max_price'] : null,
            inStockOnly: filter_var($input['in_stock'] ?? false, FILTER_VALIDATE_BOOLEAN),
            onSaleOnly: filter_var($input['on_sale'] ?? false, FILTER_VALIDATE_BOOLEAN),
            sort: in_array($input['sort'] ?? '', ['featured', 'price_asc', 'price_desc', 'newest', 'rating'], true)
                ? $input['sort']
                : 'featured',
        );
    }

    public function toArray(): array
    {
        return [
            'search' => $this->search,
            'category' => $this->categorySlug,
            'brand' => $this->brandSlug,
            'badge' => $this->badge,
            'min_price' => $this->minPrice,
            'max_price' => $this->maxPrice,
            'in_stock' => $this->inStockOnly ?: null,
            'on_sale' => $this->onSaleOnly ?: null,
            'sort' => $this->sort,
        ];
    }
}
