<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\Store;
use App\Services\InventoryService;
use App\Services\StoreContext;
use Illuminate\Console\Command;

class CheckLowStockCommand extends Command
{
    protected $signature = 'quickman:check-low-stock {--notify : Send database alerts to staff}';

    protected $description = 'Inspect QuickHub inventory and report products at or below low-stock thresholds';

    public function handle(InventoryService $inventory): int
    {
        $context = app(StoreContext::class);
        $stores = Store::query()->active()->orderBy('id')->get();
        $rows = [];
        $notified = 0;

        foreach ($stores as $store) {
            $products = $context->run($store, fn () => Product::query()
                ->with('category')
                ->lowStock()
                ->orderBy('stock_quantity')
                ->get());

            foreach ($products as $product) {
                $rows[] = [
                    $store->name,
                    $product->sku,
                    $product->displayName(),
                    $product->category?->displayName(),
                    $product->stock_quantity,
                    $product->low_stock_threshold,
                ];

                if ($this->option('notify')) {
                    $inventory->notifyLowStock($product);
                    $notified++;
                }
            }
        }

        if ($rows === []) {
            $this->components->info('All active products are comfortably stocked.');

            return self::SUCCESS;
        }

        $this->table(
            ['Store', 'SKU', 'Product', 'Category', 'Stock', 'Threshold'],
            $rows
        );

        if ($this->option('notify')) {
            $this->components->info("Dispatched alerts for {$notified} low-stock SKU(s).");
        }

        return self::SUCCESS;
    }
}
