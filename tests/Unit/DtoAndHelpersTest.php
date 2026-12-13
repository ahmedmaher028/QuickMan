<?php

namespace Tests\Unit;

use App\DTOs\CartItemData;
use App\DTOs\ProductFilterData;
use Tests\TestCase;

class DtoAndHelpersTest extends TestCase
{
    public function test_cart_item_data_calculates_line_total(): void
    {
        $dto = new CartItemData(
            productId: 1,
            name: 'Country Sourdough Boule',
            slug: 'country-sourdough-boule',
            unitPrice: 85.50,
            quantity: 3,
            unitLabel: '650g loaf',
        );

        $this->assertSame(256.50, $dto->lineTotal());
    }

    public function test_product_filter_dto_sanitizes_invalid_sort(): void
    {
        $dto = ProductFilterData::fromArray([
            'q' => '  croissant  ',
            'sort' => 'drop_table_hack',
            'in_stock' => '1',
        ]);

        $this->assertSame('croissant', $dto->search);
        $this->assertSame('featured', $dto->sort);
        $this->assertTrue($dto->inStockOnly);
    }

    public function test_quickman_helpers_format_currency_and_discounts(): void
    {
        $this->assertSame('EGP 145.50', format_egp(145.5));
        $this->assertSame(20, discount_percent(80, 100));
        $this->assertNull(discount_percent(100, 90));
        $this->assertSame('QM', quickman_initials(''));
        $this->assertSame('AM', quickman_initials('Ahmed Maher'));
        $this->assertSame('25-35 min', delivery_eta_label(25));
    }
}
