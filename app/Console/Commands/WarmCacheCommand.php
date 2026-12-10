<?php

namespace App\Console\Commands;

use App\Jobs\WarmCatalogCacheJob;
use Illuminate\Console\Command;

class WarmCacheCommand extends Command
{
    protected $signature = 'quickman:warm-cache';

    protected $description = 'Pre-warm storefront categories, featured products, and flash drops caches';

    public function handle(): int
    {
        WarmCatalogCacheJob::dispatchSync();
        $this->components->info('QuickMan storefront catalog cache warmed successfully.');

        return self::SUCCESS;
    }
}
