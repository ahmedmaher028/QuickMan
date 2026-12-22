<?php

namespace App\Console\Commands;

use App\Jobs\WarmCatalogCacheJob;
use App\Models\Store;
use Illuminate\Console\Command;

class WarmCacheCommand extends Command
{
    protected $signature = 'quickman:warm-cache';

    protected $description = 'Pre-warm storefront categories, featured products, and flash drops caches';

    public function handle(): int
    {
        $stores = Store::query()->active()->orderBy('id')->get();

        if ($stores->isEmpty()) {
            $stores = collect([Store::defaultStore()]);
        }

        foreach ($stores as $store) {
            WarmCatalogCacheJob::dispatchSync($store->id);
        }

        $this->components->info("Storefront catalog caches warmed for {$stores->count()} store(s).");

        return self::SUCCESS;
    }
}
