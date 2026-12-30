<?php

namespace Tests\Unit;

use App\Models\Product;
use Tests\TestCase;

class HelpersTest extends TestCase
{
    public function test_product_filters_are_normalized_from_request_input(): void
    {
        $filters = Product::normalizeFilters([
            'q' => '  croissant  ',
            'sort' => 'drop_table_hack',
            'in_stock' => '1',
            'min_price' => '50',
        ]);

        $this->assertSame('croissant', $filters['search']);
        $this->assertSame('featured', $filters['sort']);
        $this->assertTrue($filters['in_stock']);
        $this->assertEquals(50.0, $filters['min_price']);
        $this->assertNull($filters['on_sale']);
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
