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
            fputcsv($handle, ['SKU', 'Name', 'Category', 'Brand', 'Price (EGP)', 'Compare Price', 'Stock', 'Sales', 'Active']);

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
                        $product->is_active ? 'Yes' : 'No',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
