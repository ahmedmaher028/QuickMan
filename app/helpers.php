<?php

use App\Services\SettingService;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Route;

if (! function_exists('format_egp')) {
    /**
     * Format a numeric value as Egyptian Pounds (e.g., "EGP 145.50").
     */
    function format_egp(float|int|string|null $amount, bool $showDecimals = true): string
    {
        $numeric = (float) ($amount ?? 0);
        $formatted = $showDecimals
            ? number_format($numeric, 2)
            : number_format($numeric, floor($numeric) == $numeric ? 0 : 2);

        return __('common.currency_symbol').' '.$formatted;
    }
}

if (! function_exists('setting')) {
    /**
     * Fetch a cached store setting with a fallback default.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            return app(SettingService::class)->get($key, $default);
        } catch (Throwable) {
            return $default;
        }
    }
}

if (! function_exists('active_route')) {
    /**
     * Return a CSS class when the current route matches any given pattern.
     */
    function active_route(string|array $patterns, string $activeClass = 'is-active', string $inactiveClass = ''): string
    {
        foreach ((array) $patterns as $pattern) {
            if (Route::is($pattern)) {
                return $activeClass;
            }
        }

        return $inactiveClass;
    }
}

if (! function_exists('quickman_initials')) {
    /**
     * Build up to two uppercase initials from a full name.
     */
    function quickman_initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : 'QM';
    }
}

if (! function_exists('discount_percent')) {
    /**
     * Compute whole-number discount percentage between regular and sale prices.
     */
    function discount_percent(float $regularPrice, ?float $compareAtPrice): ?int
    {
        if ($compareAtPrice === null || $compareAtPrice <= $regularPrice || $compareAtPrice <= 0) {
            return null;
        }

        return (int) round((($compareAtPrice - $regularPrice) / $compareAtPrice) * 100);
    }
}

if (! function_exists('product_image_url')) {
    /**
     * Build a public URL for seeded catalog images or uploaded media.
     */
    function product_image_url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        if (str_starts_with($path, 'assets/')) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }
}

if (! function_exists('delivery_eta_label')) {
    /**
     * Format an ETA minute count into a concise storefront label.
     */
    function delivery_eta_label(int $minutes): string
    {
        $max = $minutes + 10;

        return __('common.eta_label', ['min' => $minutes, 'max' => $max]);
    }
}

if (! function_exists('format_local_datetime')) {
    /**
     * Format a date and time with a localized connector word.
     */
    function format_local_datetime(?CarbonInterface $date, bool $longMonth = false): string
    {
        if (! $date) {
            return '';
        }

        return __('common.datetime_format', [
            'date' => $date->translatedFormat($longMonth ? 'F j, Y' : 'M j, Y'),
            'time' => $date->translatedFormat('g:i A'),
        ]);
    }
}

if (! function_exists('translate_seeded_value')) {
    /**
     * Translate a stored seeded value only while it still matches the English default.
     */
    function translate_seeded_value(string $key, ?string $value): ?string
    {
        if ($value === null || $value === '' || ! Lang::has($key, 'en')) {
            return $value;
        }

        if ($value !== Lang::get($key, [], 'en')) {
            return $value;
        }

        return __($key);
    }
}

if (! function_exists('translate_known_copy')) {
    /**
     * Translate a stored value that matches one of the known English defaults.
     *
     * @param  array<string, string>  $keys
     */
    function translate_known_copy(?string $value, array $keys): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        $key = $keys[$value] ?? null;

        if (! $key || ! Lang::has($key, 'en') || $value !== Lang::get($key, [], 'en')) {
            return $value;
        }

        return __($key);
    }
}

if (! function_exists('translate_exact_map')) {
    /**
     * Translate a value using an exact English-to-localized lookup map,
     * returning custom values and English values unchanged.
     *
     * @param  array<string, string>  $map
     */
    function translate_exact_map(array $map, ?string $value): ?string
    {
        if ($value === null || $value === '' || app()->getLocale() === 'en') {
            return $value;
        }

        return isset($map[$value]) ? (string) $map[$value] : $value;
    }
}

if (! function_exists('translate_location_name')) {
    /**
     * Translate a seeded Egyptian location name in the given group
     * (governorates, cities, zones, hubs), preserving custom names.
     */
    function translate_location_name(string $group, ?string $value): ?string
    {
        if ($value === null || $value === '' || app()->getLocale() === 'en') {
            return $value;
        }

        $english = Lang::get('locations.'.$group, [], 'en');

        if (is_array($english)) {
            $slug = array_search($value, $english, true);

            if ($slug !== false) {
                return __('locations.'.$group.'.'.$slug);
            }
        }

        return $value;
    }
}
