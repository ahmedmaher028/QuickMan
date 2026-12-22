<?php

namespace App\Services;

use App\Models\StoreSetting;
use App\Support\StoreContext;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    public function all(): array
    {
        return Cache::remember(
            $this->cacheKey(),
            (int) config('quickman.cache.settings_ttl', 3600),
            fn () => StoreSetting::query()->get()->mapWithKeys(
                fn (StoreSetting $setting) => [$setting->key => $setting->typedValue()]
            )->all()
        );
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->all();

        return array_key_exists($key, $settings) ? $settings[$key] : $default;
    }

    public function set(string $key, mixed $value): void
    {
        $serialized = is_bool($value) ? ($value ? '1' : '0') : (is_array($value) ? json_encode($value) : (string) $value);

        StoreSetting::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $serialized]
        );

        $this->forgetCache();
    }

    public function forgetCache(?int $storeId = null): void
    {
        Cache::forget($this->cacheKey($storeId));
    }

    private function cacheKey(?int $storeId = null): string
    {
        return app(StoreContext::class)->cacheKey('store_settings', $storeId);
    }
}
