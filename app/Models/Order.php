<?php

namespace App\Models;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Traits\BelongsToStore;
use App\Traits\Filterable;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'store_id',
    'order_number',
    'user_id',
    'rider_id',
    'delivery_zone_id',
    'delivery_slot_id',
    'address_id',
    'coupon_id',
    'subscription_id',
    'delivery_type',
    'status',
    'payment_method',
    'payment_status',
    'payment_reference',
    'subtotal',
    'discount_amount',
    'subscription_discount_amount',
    'delivery_fee',
    'tax_amount',
    'tip_amount',
    'total',
    'cashback_earned',
    'coupon_code',
    'shipping_snapshot',
    'notes',
    'leave_at_door',
    'estimated_delivery_at',
    'confirmed_at',
    'preparing_at',
    'packed_at',
    'ready_for_pickup_at',
    'dispatched_at',
    'near_you_at',
    'delivered_at',
    'cancelled_at',
    'cancellation_reason',
])]
class Order extends Model
{
    use BelongsToStore, Filterable, HasFactory, LogsActivity, SoftDeletes;

    private const KNOWN_CANCELLATION_REASONS = [
        'Customer updated schedule' => 'models.order.cancel_reason_customer_schedule',
        'Cancelled by admin' => 'flash.order.cancelled_by_admin',
        'Cancelled by store partner' => 'flash.order.cancelled_by_store',
        'Cancelled by customer' => 'flash.order.cancelled_by_customer',
        'Order cancelled' => 'flash.order.cancelled_default',
    ];

    protected function casts(): array
    {
        return [
            'delivery_type' => DeliveryType::class,
            'status' => OrderStatus::class,
            'payment_method' => PaymentMethod::class,
            'payment_status' => PaymentStatus::class,
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'subscription_discount_amount' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'tip_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'cashback_earned' => 'decimal:2',
            'shipping_snapshot' => 'array',
            'leave_at_door' => 'boolean',
            'estimated_delivery_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'preparing_at' => 'datetime',
            'packed_at' => 'datetime',
            'ready_for_pickup_at' => 'datetime',
            'dispatched_at' => 'datetime',
            'near_you_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rider_id');
    }

    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    public function deliverySlot(): BelongsTo
    {
        return $this->belongsTo(DeliverySlot::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    public function canBeCancelledByCustomer(): bool
    {
        return $this->status instanceof OrderStatus && $this->status->isCancellable();
    }

    public function displayCancellationReason(): ?string
    {
        return translate_known_copy($this->cancellation_reason, self::KNOWN_CANCELLATION_REASONS);
    }

    public function displayShippingAddress(): ?string
    {
        $snapshot = $this->shipping_snapshot;

        if (! is_array($snapshot) || $snapshot === []) {
            return $this->address?->formatted_address;
        }

        if (! isset($snapshot['street']) && ! isset($snapshot['building'])) {
            return $snapshot['formatted'] ?? $this->address?->formatted_address;
        }

        $zone = $this->deliveryZone?->displayName()
            ?? translate_location_name('zones', $snapshot['zone_name'] ?? null);

        $parts = [
            $snapshot['street'] ?? null,
            ! empty($snapshot['building']) ? __('models.address.building', ['value' => $snapshot['building']]) : null,
            ! empty($snapshot['floor']) ? __('models.address.floor', ['value' => $snapshot['floor']]) : null,
            ! empty($snapshot['apartment']) ? __('models.address.apartment', ['value' => $snapshot['apartment']]) : null,
            $zone,
        ];

        return implode(', ', array_filter($parts)) ?: ($snapshot['formatted'] ?? null);
    }

    public function scopeDelivered(Builder $query): Builder
    {
        return $query->where('status', OrderStatus::Delivered->value);
    }

    public function scopeActivePipeline(Builder $query): Builder
    {
        return $query->whereIn('status', OrderStatus::activeValues());
    }

    /**
     * Human-friendly status timestamp map used by tracking timelines.
     *
     * @return array<string, mixed>
     */
    public function statusTimestamps(): array
    {
        return [
            OrderStatus::Pending->value => $this->created_at,
            OrderStatus::Confirmed->value => $this->confirmed_at,
            OrderStatus::Preparing->value => $this->preparing_at,
            OrderStatus::Packed->value => $this->packed_at,
            OrderStatus::ReadyForPickup->value => $this->ready_for_pickup_at,
            OrderStatus::OutForDelivery->value => $this->dispatched_at,
            OrderStatus::NearYou->value => $this->near_you_at,
            OrderStatus::Delivered->value => $this->delivered_at,
        ];
    }

    protected function filterBySearch(Builder $query, string $value): void
    {
        $query->where(function (Builder $q) use ($value): void {
            $q->where('order_number', 'like', "%{$value}%")
                ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$value}%")->orWhere('email', 'like', "%{$value}%"));
        });
    }

    protected function filterByStatus(Builder $query, string $value): void
    {
        $query->where('status', $value);
    }

    protected function filterByDeliveryType(Builder $query, string $value): void
    {
        $query->where('delivery_type', $value);
    }

    protected function filterByPaymentStatus(Builder $query, string $value): void
    {
        $query->where('payment_status', $value);
    }

    protected function filterByZone(Builder $query, string|int $value): void
    {
        $query->where('delivery_zone_id', $value);
    }
}
