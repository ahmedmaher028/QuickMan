<?php

namespace App\Services;

use App\Models\StoreSetting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    private const CACHE_KEY = 'quickman.store_settings';

    public function all(): array
    {
        return Cache::remember(
            self::CACHE_KEY,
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

    public function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
