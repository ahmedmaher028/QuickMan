<?php

namespace App\Console\Commands;

use App\Events\LowStockDetected;
use App\Models\Product;
use Illuminate\Console\Command;

class CheckLowStockCommand extends Command
{
    protected $signature = 'quickman:check-low-stock {--notify : Send database alerts to staff}';

    protected $description = 'Inspect QuickHub inventory and report products at or below low-stock thresholds';

    public function handle(): int
    {
        $products = Product::query()->with('category')->lowStock()->orderBy('stock_quantity')->get();

        if ($products->isEmpty()) {
            $this->components->info('All active products are comfortably stocked.');

            return self::SUCCESS;
        }

        $this->table(
            ['SKU', 'Product', 'Category', 'Stock', 'Threshold'],
            $products->map(fn (Product $p) => [$p->sku, $p->name, $p->category?->name, $p->stock_quantity, $p->low_stock_threshold])->all()
        );

        if ($this->option('notify')) {
            foreach ($products as $product) {
                LowStockDetected::dispatch($product);
            }
            $this->components->info("Dispatched alerts for {$products->count()} low-stock SKU(s).");
        }

        return self::SUCCESS;
    }
}
