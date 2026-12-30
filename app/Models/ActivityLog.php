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

        if (preg_match('/^Restocked (.+) \(\+(\d+)\)$/u', $description, $matches) === 1) {
            return __('flash.activity.restocked', [
                'product' => Product::translateName($matches[1]) ?? $matches[1],
                'quantity' => $matches[2],
            ]);
        }

        if (preg_match('/^Updated stock for (.+) \((\d+) → (\d+)\)$/u', $description, $matches) === 1) {
            return __('flash.activity.stock_updated', [
                'product' => Product::translateName($matches[1]) ?? $matches[1],
                'previous' => $matches[2],
                'quantity' => $matches[3],
            ]);
        }

        if (preg_match('/^تمت إعادة تعبئة المخزون لـ (.+) \(\+(\d+)\)$/u', $description, $matches) === 1) {
            return __('flash.activity.restocked', [
                'product' => Product::translateName($matches[1]) ?? $matches[1],
                'quantity' => $matches[2],
            ]);
        }

        if (preg_match('/^تم تحديث مخزون (.+) \((\d+) → (\d+)\)$/u', $description, $matches) === 1) {
            return __('flash.activity.stock_updated', [
                'product' => Product::translateName($matches[1]) ?? $matches[1],
                'previous' => $matches[2],
                'quantity' => $matches[3],
            ]);
        }

        if (preg_match('/^(Created|Updated|Deleted) (.+)$/u', $description, $matches) === 1) {
            $verb = match ($matches[1]) {
                'Created' => 'flash.activity.created',
                'Updated' => 'flash.activity.updated',
                'Deleted' => 'flash.activity.deleted',
            };

            return __($verb, ['subject' => $this->translateSubject($matches[2])]);
        }

        if (preg_match('/^(تم الإنشاء|تم التحديث|تم الحذف): (.+)$/u', $description, $matches) === 1) {
            $verb = match ($matches[1]) {
                'تم الإنشاء' => 'flash.activity.created',
                'تم التحديث' => 'flash.activity.updated',
                'تم الحذف' => 'flash.activity.deleted',
            };

            return __($verb, ['subject' => $this->translateSubject($matches[2])]);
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
        foreach (['Product ', 'منتج '] as $prefix) {
            if (str_starts_with($subject, $prefix)) {
                $name = substr($subject, strlen($prefix));
                $translated = Product::translateName($name);

                return __('audit.subjects.Product').' '.($translated ?? $name);
            }
        }

        foreach (['Category ', 'فئة '] as $prefix) {
            if (str_starts_with($subject, $prefix)) {
                $name = substr($subject, strlen($prefix));
                $translated = Category::translateName($name);

                return __('audit.subjects.Category').' '.($translated ?? $name);
            }
        }

        if (str_starts_with($subject, 'Banner ')) {
            $title = substr($subject, strlen('Banner '));
            $translated = $this->translateBannerTitle($title);

            return __('audit.subjects.Banner').' '.($translated ?: $title);
        }

        if (str_starts_with($subject, 'Coupon ')) {
            $title = substr($subject, strlen('Coupon '));
            $translated = $this->translateCouponTitle($title);

            return __('audit.subjects.Coupon').' '.($translated ?: $title);
        }

        foreach (['DeliveryZone ', 'Delivery zone ', 'منطقة توصيل '] as $prefix) {
            if (str_starts_with($subject, $prefix)) {
                $name = substr($subject, strlen($prefix));
                $translated = translate_location_name('zones', $name);

                return __('audit.subjects.DeliveryZone').' '.($translated ?: $name);
            }
        }

        return preg_replace_callback('/^([A-Za-z]+) /', function (array $matches): string {
            $key = 'audit.subjects.'.$matches[1];

            return Lang::has($key, 'en') ? __($key).' ' : $matches[0];
        }, $subject, 1) ?? $subject;
    }

    private function translateBannerTitle(string $title): ?string
    {
        foreach (['items', 'legacy'] as $section) {
            $english = Lang::get('banners.'.$section, [], 'en');
            $localized = Lang::get('banners.'.$section);

            if (! is_array($english) || ! is_array($localized) || ! isset($english[$title])) {
                continue;
            }

            if (isset($localized[$title]['title'])) {
                return (string) $localized[$title]['title'];
            }
        }

        return null;
    }

    private function translateCouponTitle(string $title): ?string
    {
        foreach (['items', 'legacy'] as $section) {
            $english = Lang::get('coupons.'.$section, [], 'en');
            $localized = Lang::get('coupons.'.$section);

            if (! is_array($english) || ! is_array($localized)) {
                continue;
            }

            foreach ($english as $code => $entry) {
                if (($entry['title'] ?? null) === $title) {
                    return isset($localized[$code]['title'])
                        ? (string) $localized[$code]['title']
                        : null;
                }
            }
        }

        return null;
    }
}
