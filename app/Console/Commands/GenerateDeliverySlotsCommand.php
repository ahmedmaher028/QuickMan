<?php

namespace App\Console\Commands;

use App\Enums\DeliverySlotPeriod;
use App\Models\DeliverySlot;
use App\Models\DeliveryZone;
use Illuminate\Console\Command;

class GenerateDeliverySlotsCommand extends Command
{
    protected $signature = 'quickman:generate-delivery-slots {--days=4 : Number of upcoming days to populate}';

    protected $description = 'Generate upcoming QuickDawn morning delivery windows across all active hubs';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $zones = DeliveryZone::query()->active()->get();
        $windows = config('quickman.delivery.dawn_slot_windows', []);
        $created = 0;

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

        $this->components->info("Generated {$created} new QuickDawn delivery slot(s) across {$zones->count()} active zone(s).");

        return self::SUCCESS;
    }
}
