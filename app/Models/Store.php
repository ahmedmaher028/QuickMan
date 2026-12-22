<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use App\Traits\HasSlug;
use App\Traits\LogsActivity;
use Database\Factories\StoreFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'domain',
    'tagline',
    'description',
    'email',
    'phone',
    'address',
    'city',
    'currency',
    'timezone',
    'logo_path',
    'primary_color',
    'is_active',
    'is_default',
])]
class Store extends Model
{
    /** @use HasFactory<StoreFactory> */
    use HasActiveScope, HasFactory, HasSlug, LogsActivity;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function brands(): HasMany
    {
        return $this->hasMany(Brand::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function bundles(): HasMany
    {
        return $this->hasMany(Bundle::class);
    }

    public function banners(): HasMany
    {
        return $this->hasMany(Banner::class);
    }

    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class);
    }

    public function deliveryZones(): HasMany
    {
        return $this->hasMany(DeliveryZone::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(StoreSetting::class);
    }

    public function newsletterSubscribers(): HasMany
    {
        return $this->hasMany(NewsletterSubscriber::class);
    }

    public function scopeDefault(Builder $query): Builder
    {
        return $query->where('is_default', true);
    }

    public static function defaultStore(): self
    {
        $store = static::query()->where('is_default', true)->first()
            ?? static::query()->where('is_active', true)->orderBy('id')->first()
            ?? static::query()->orderBy('id')->first();

        if ($store) {
            return $store;
        }

        return static::query()->withoutEvents(fn (): self => static::query()->create([
            'name' => 'QuickMan',
            'slug' => 'quickman',
            'tagline' => 'Fresh groceries and everyday essentials from your neighborhood.',
            'email' => 'hello@quickman.eg',
            'phone' => '+20 100 555 0199',
            'city' => 'Cairo',
            'currency' => 'EGP',
            'timezone' => 'Africa/Cairo',
            'primary_color' => '#1F6F50',
            'is_active' => true,
            'is_default' => true,
        ]));
    }

    public function isDefault(): bool
    {
        return (bool) $this->is_default;
    }
}
