<?php

namespace App\Console\Commands;

use App\Enums\DeliverySlotPeriod;
use App\Models\DeliverySlot;
use App\Models\DeliveryZone;
use App\Models\Store;
use App\Services\StoreContext;
use Illuminate\Console\Command;

class GenerateDeliverySlotsCommand extends Command
{
    protected $signature = 'quickman:generate-delivery-slots {--days=4 : Number of upcoming days to populate}';

    protected $description = 'Generate upcoming QuickDawn morning delivery windows across all active hubs';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $windows = config('quickman.delivery.dawn_slot_windows', []);
        $context = app(StoreContext::class);
        $stores = Store::query()->active()->orderBy('id')->get();
        $created = 0;
        $zoneCount = 0;

        foreach ($stores as $store) {
            $context->run($store, function () use ($days, $windows, &$created, &$zoneCount): void {
                $zones = DeliveryZone::query()->active()->get();
                $zoneCount += $zones->count();

                foreach ($zones as $zone) {
                    for ($d = 1; $d <= $days; $d++) {
                        $date = today()->addDays($d)->toDateString();

                        foreach ($windows as $window) {
                            $slot = DeliverySlot::query()->firstOrCreate(
                                [
                                    'delivery_zone_id' => $zone->id,
                                    'slot_date' => $date,
                                    'starts_at' => $window['starts_at'].':00',
                                    'ends_at' => $window['ends_at'].':00',
                                ],
                                [
                                    'period' => DeliverySlotPeriod::from($window['period']),
                                    'label' => $window['label'],
                                    'capacity' => (int) config('quickman.delivery.max_slot_capacity', 40),
                                    'reserved_count' => 0,
                                    'is_active' => true,
                                ]
                            );

                            if ($slot->wasRecentlyCreated) {
                                $created++;
                            }
                        }
                    }
                }
            });
        }

        $this->components->info("Generated {$created} new QuickDawn delivery slot(s) across {$zoneCount} active zone(s).");

        return self::SUCCESS;
    }
}
