<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

#[Fillable([
    'store_id',
    'user_id',
    'event',
    'subject_type',
    'subject_id',
    'description',
    'properties',
    'ip_address',
    'user_agent',
])]
class ActivityLog extends Model
{
    use BelongsToStore;

    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function displayEvent(): string
    {
        $key = 'audit.events.'.$this->event;

        if (Lang::has($key, 'en')) {
            return __($key);
        }

        return Str::headline((string) $this->event);
    }

    public function displayDescription(): string
    {
        $description = (string) $this->description;

        if ($description === '') {
            return '';
        }

        if ($description === Lang::get('audit.seeded_description', [], 'en')) {
            return __('audit.seeded_description');
        }

        if (preg_match('/^(Created|Updated|Deleted) (.+)$/u', $description, $matches) === 1) {
            $verb = match ($matches[1]) {
                'Created' => 'flash.activity.created',
                'Updated' => 'flash.activity.updated',
                'Deleted' => 'flash.activity.deleted',
            };

            return __($verb, ['subject' => $this->translateSubject($matches[2])]);
        }

        if (preg_match('/^Restocked (.+) \(\+(\d+)\)$/u', $description, $matches) === 1) {
            return __('flash.activity.restocked', ['product' => $matches[1], 'quantity' => $matches[2]]);
        }

        if (preg_match('/^Updated stock for (.+) \((\d+) → (\d+)\)$/u', $description, $matches) === 1) {
            return __('flash.activity.stock_updated', [
                'product' => $matches[1],
                'previous' => $matches[2],
                'quantity' => $matches[3],
            ]);
        }

        if (preg_match('/^Assigned rider (.+) to (.+)$/u', $description, $matches) === 1) {
            return __('flash.order.rider_assigned_activity', ['rider' => $matches[1], 'order' => $matches[2]]);
        }

        if (preg_match('/^Rider (.+) claimed delivery (.+)$/u', $description, $matches) === 1) {
            return __('flash.order.rider_claimed_activity', ['rider' => $matches[1], 'order' => $matches[2]]);
        }

        return $description;
    }

    private function translateSubject(string $subject): string
    {
        if (str_starts_with($subject, 'Banner ')) {
            $title = substr($subject, strlen('Banner '));
            $english = Lang::get('banners.items', [], 'en');
            $localized = Lang::get('banners.items');
            $translated = is_array($english) && isset($english[$title]) && is_array($localized)
                ? ($localized[$title]['title'] ?? null)
                : null;

            return __('audit.subjects.Banner').' '.($translated ?: $title);
        }

        if (str_starts_with($subject, 'Coupon ')) {
            $title = substr($subject, strlen('Coupon '));
            $english = Lang::get('coupons.items', [], 'en');
            $localized = Lang::get('coupons.items');
            $translated = null;

            if (is_array($english) && is_array($localized)) {
                foreach ($english as $code => $entry) {
                    if (($entry['title'] ?? null) === $title) {
                        $translated = $localized[$code]['title'] ?? null;
                        break;
                    }
                }
            }

            return __('audit.subjects.Coupon').' '.($translated ?: $title);
        }

        return preg_replace_callback('/^([A-Za-z]+) /', function (array $matches): string {
            $key = 'audit.subjects.'.$matches[1];

            return Lang::has($key, 'en') ? __($key).' ' : $matches[0];
        }, $subject, 1) ?? $subject;
    }
}
