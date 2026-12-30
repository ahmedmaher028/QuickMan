<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Lang;

#[Fillable([
    'order_id',
    'changed_by',
    'from_status',
    'to_status',
    'note',
])]
class OrderStatusHistory extends Model
{
    private const KNOWN_NOTES = [
        'Order placed via QuickMan storefront.' => 'models.order_history.order_placed',
        'Status updated by QuickHub operations.' => 'models.order_history.status_updated',
        'Card payment authorized (simulated sandbox gateway).' => 'flash.order.payment_message_card',
        'Payment scheduled for collection upon delivery.' => 'flash.order.payment_message_cod',
        'Paid instantly via QuickWallet balance.' => 'flash.order.payment_message_wallet',
        'Cancelled by admin' => 'flash.order.cancelled_by_admin',
        'Cancelled by store partner' => 'flash.order.cancelled_by_store',
        'Cancelled by customer' => 'flash.order.cancelled_by_customer',
        'Order cancelled' => 'flash.order.cancelled_default',
        'Customer updated schedule' => 'models.order.cancel_reason_customer_schedule',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => OrderStatus::class,
            'to_status' => OrderStatus::class,
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function displayNote(): ?string
    {
        if ($this->note === null || $this->note === '') {
            return $this->note;
        }

        $translated = translate_known_copy($this->note, self::KNOWN_NOTES);

        if ($translated !== $this->note) {
            return $translated;
        }

        if ($this->to_status instanceof OrderStatus) {
            $englishStatus = Lang::get('enums.order_status.'.$this->to_status->value, [], 'en');
            $englishNote = is_string($englishStatus)
                ? __('flash.order.transitioned', ['status' => $englishStatus], 'en')
                : null;

            if ($englishNote !== null && $this->note === $englishNote) {
                return __('flash.order.transitioned', ['status' => $this->to_status->label()]);
            }
        }

        return $this->note;
    }
}
