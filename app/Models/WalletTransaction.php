<?php

namespace App\Models;

use App\Enums\WalletTransactionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'order_id',
    'type',
    'amount',
    'balance_after',
    'reference',
    'description',
    'metadata',
])]
class WalletTransaction extends Model
{
    private const KNOWN_DESCRIPTIONS = [
        'QuickMan welcome wallet bonus' => 'models.wallet_transaction.welcome_bonus',
    ];

    protected function casts(): array
    {
        return [
            'type' => WalletTransactionType::class,
            'amount' => 'decimal:2',
            'balance_after' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function displayDescription(): ?string
    {
        $description = $this->description;

        if ($description === null || $description === '') {
            return $description;
        }

        $translated = translate_known_copy($description, self::KNOWN_DESCRIPTIONS);

        if ($translated !== $description) {
            return $translated;
        }

        if (preg_match('/^Refund for order (\S+) \((.+)\)$/u', $description, $matches) === 1) {
            return __('flash.order.refund_description_with_reason', ['number' => $matches[1], 'reason' => $matches[2]]);
        }

        if (preg_match('/^Refund for order (\S+)$/u', $description, $matches) === 1) {
            return __('flash.order.refund_description', ['number' => $matches[1]]);
        }

        if (preg_match('/^Payment for QuickMan order (\S+)$/u', $description, $matches) === 1) {
            return __('flash.order.payment_description', ['number' => $matches[1]]);
        }

        if (preg_match('/^Cashback earned on order (\S+)$/u', $description, $matches) === 1) {
            return __('flash.order.cashback_description', ['number' => $matches[1]]);
        }

        return $description;
    }
}
