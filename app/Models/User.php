<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Traits\Filterable;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'store_id',
    'name',
    'email',
    'password',
    'role',
    'phone',
    'avatar_path',
    'wallet_balance',
    'loyalty_points',
    'is_quickpass_member',
    'quickpass_expires_at',
    'is_active',
    'rider_status',
    'vehicle_type',
    'vehicle_plate',
    'rider_notes',
    'rider_approved_at',
    'locale',
    'last_login_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements HasLocalePreference, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use Filterable, HasFactory, Notifiable, SoftDeletes;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'quickpass_expires_at' => 'datetime',
            'rider_approved_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'wallet_balance' => 'decimal:2',
            'loyalty_points' => 'integer',
            'is_quickpass_member' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function preferredLocale(): ?string
    {
        return $this->locale;
    }

    public function ownedStores(): HasMany
    {
        return $this->hasMany(Store::class, 'owner_id');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class)->latest();
    }

    public function riderZones(): BelongsToMany
    {
        return $this->belongsToMany(DeliveryZone::class, 'delivery_zone_rider', 'user_id', 'delivery_zone_id')->withTimestamps();
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class)->latest('is_default')->latest();
    }

    public function defaultAddress(): HasOne
    {
        return $this->hasOne(Address::class)->where('is_default', true);
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class)->latest();
    }

    public function assignedDeliveries(): HasMany
    {
        return $this->hasMany(Order::class, 'rider_id')->latest();
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class)->latest();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function wishlistItems(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class)->latest();
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class)->latest();
    }

    public function isAdmin(): bool
    {
        return $this->role instanceof UserRole && $this->role->canAccessAdmin();
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SuperAdmin;
    }

    public function isRider(): bool
    {
        return $this->role === UserRole::Rider;
    }

    public function isStoreOwner(): bool
    {
        return $this->role === UserRole::StoreOwner;
    }

    public function isApprovedRider(): bool
    {
        if (! $this->isRider() || ! $this->is_active) {
            return false;
        }

        return $this->rider_status === null
            || ! in_array($this->rider_status, ['pending', 'rejected', 'suspended'], true);
    }

    public function activeSubscription(?int $storeId = null): ?Subscription
    {
        return $this->subscriptions()
            ->with('plan')
            ->whereIn('status', ['active', 'cancelled'])
            ->when($storeId, fn (Builder $query) => $query->where('store_id', $storeId))
            ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->orderByDesc('starts_at')
            ->orderByDesc('id')
            ->first();
    }

    public function activeSubscriptionPlan(?int $storeId = null): ?SubscriptionPlan
    {
        return $this->activeSubscription($storeId)?->plan;
    }

    public function isActiveQuickPass(): bool
    {
        return $this->is_quickpass_member
            && ($this->quickpass_expires_at === null || $this->quickpass_expires_at->isFuture());
    }

    public function hasRole(string|UserRole $role): bool
    {
        $slug = $role instanceof UserRole ? $role->value : $role;

        if ($this->role?->value === $slug) {
            return true;
        }

        return $this->roles->contains('slug', $slug);
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->roles()
            ->whereHas('permissions', fn (Builder $query) => $query->where('slug', $permissionSlug))
            ->exists();
    }

    public function cashbackRate(): float
    {
        return $this->isActiveQuickPass()
            ? (float) config('quickman.loyalty.cashback_rate_quickpass', 0.04)
            : (float) config('quickman.loyalty.cashback_rate_standard', 0.015);
    }

    protected function initials(): Attribute
    {
        return Attribute::get(fn () => quickman_initials($this->name));
    }

    public function scopeCustomers(Builder $query): Builder
    {
        return $query->where('role', UserRole::Customer->value);
    }

    public function scopeStaff(Builder $query): Builder
    {
        return $query->where('role', '!=', UserRole::Customer->value);
    }

    public function scopeRiders(Builder $query): Builder
    {
        return $query->where('role', UserRole::Rider->value);
    }

    public function scopeStoreOwners(Builder $query): Builder
    {
        return $query->where('role', UserRole::StoreOwner->value);
    }

    protected function filterBySearch(Builder $query, string $value): void
    {
        $query->where(function (Builder $q) use ($value): void {
            $q->where('name', 'like', "%{$value}%")
                ->orWhere('email', 'like', "%{$value}%")
                ->orWhere('phone', 'like', "%{$value}%");
        });
    }

    protected function filterByRole(Builder $query, string $value): void
    {
        $query->where('role', $value);
    }

    protected function filterByStatus(Builder $query, string $value): void
    {
        if ($value === 'active') {
            $query->where('is_active', true);
        } elseif ($value === 'suspended') {
            $query->where('is_active', false);
        } elseif ($value === 'quickpass') {
            $query->where('is_quickpass_member', true);
        }
    }
}
