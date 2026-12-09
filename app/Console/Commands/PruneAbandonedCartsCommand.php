<?php

namespace App\Console\Commands;

use App\Models\Cart;
use Illuminate\Console\Command;

class PruneAbandonedCartsCommand extends Command
{
    protected $signature = 'quickman:prune-abandoned-carts {--days=7 : Days of inactivity before deletion}';

    protected $description = 'Delete stale guest carts older than the configured retention period';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $cutoff = now()->subDays($days);

        $deleted = Cart::query()
            ->whereNull('user_id')
            ->where('last_activity_at', '<', $cutoff)
            ->delete();

        $this->components->info("Pruned {$deleted} abandoned guest cart(s) inactive for {$days}+ day(s).");

        return self::SUCCESS;
    }
}
