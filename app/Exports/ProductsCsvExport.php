<?php

namespace App\Exports;

use App\Models\Product;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductsCsvExport
{
    public function download(): StreamedResponse
    {
        $filename = 'quickman-products-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                __('exports.products.sku'),
                __('exports.products.name'),
                __('exports.products.category'),
                __('exports.products.brand'),
                __('exports.products.price', ['currency' => __('common.currency_symbol')]),
                __('exports.products.compare_price'),
                __('exports.products.stock'),
                __('exports.products.sales'),
                __('exports.products.active'),
            ]);

            Product::query()->with(['category', 'brand'])->orderBy('id')->chunk(200, function ($products) use ($handle): void {
                foreach ($products as $product) {
                    fputcsv($handle, [
                        $product->sku,
                        $product->name,
                        $product->category?->name,
                        $product->brand?->name,
                        number_format((float) $product->price, 2, '.', ''),
                        $product->compare_at_price,
                        $product->stock_quantity,
                        $product->sales_count,
                        $product->is_active ? __('exports.yes') : __('exports.no'),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
