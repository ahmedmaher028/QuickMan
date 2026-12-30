<?php

namespace App\Models;

use App\Traits\BelongsToStore;
use App\Traits\HasActiveScope;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'store_id',
    'title',
    'subtitle',
    'badge_text',
    'cta_label',
    'cta_url',
    'image_path',
    'bg_gradient',
    'placement',
    'sort_order',
    'starts_at',
    'ends_at',
    'is_active',
])]
class Banner extends Model
{
    use BelongsToStore, HasActiveScope, LogsActivity;

    public const PLACEMENTS = [
        'hero' => 'Hero banner',
        'promo' => 'Promo card',
        'shop' => 'Shop banner',
        'offers' => 'Offers banner',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function scopePlacement(Builder $query, string $placement): Builder
    {
        return $query->where('placement', $placement)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }

    public function isLive(): bool
    {
        return $this->is_active
            && (! $this->starts_at || $this->starts_at->lte(now()))
            && (! $this->ends_at || $this->ends_at->gte(now()));
    }

    public function placementLabel(): string
    {
        return isset(self::PLACEMENTS[$this->placement])
            ? __('models.banner.placement.'.$this->placement)
            : ucfirst((string) $this->placement);
    }

    public function scheduleStatus(): string
    {
        if (! $this->is_active) {
            return 'hidden';
        }

        if ($this->starts_at && $this->starts_at->isFuture()) {
            return 'scheduled';
        }

        if ($this->ends_at && $this->ends_at->isPast()) {
            return 'expired';
        }

        return 'live';
    }

    public function scheduleLabel(): string
    {
        return match ($this->scheduleStatus()) {
            'live' => __('models.schedule.live'),
            'scheduled' => __('models.schedule.scheduled'),
            'expired' => __('models.schedule.expired'),
            default => __('models.schedule.hidden'),
        };
    }

    public function scheduleBadgeClass(): string
    {
        return match ($this->scheduleStatus()) {
            'live' => 'teal',
            'scheduled' => 'amber',
            'expired' => 'rose',
            default => 'slate',
        };
    }
}
