<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\WalletTransactionType;
use App\Models\Order;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PaymentService
{
    public function __construct(private readonly WalletService $wallet) {}

    public function charge(Order $order, PaymentMethod|string $method): array
    {
        $key = $method instanceof PaymentMethod ? $method->value : $method;

        return match ($key) {
            PaymentMethod::Wallet->value => $this->chargeWallet($order),
            PaymentMethod::Card->value => [
                'status' => PaymentStatus::Paid,
                'reference' => 'QM-CARD-'.strtoupper(Str::random(10)),
                'message' => __('flash.order.payment_message_card'),
            ],
            PaymentMethod::CashOnDelivery->value => [
                'status' => PaymentStatus::Pending,
                'reference' => 'COD-'.$order->order_number,
                'message' => __('flash.order.payment_message_cod'),
            ],
            default => throw new InvalidArgumentException(__('exceptions.unsupported_payment', ['gateway' => $key])),
        };
    }

    public function refund(Order $order, ?string $reason = null): bool
    {
        $method = $order->payment_method instanceof PaymentMethod ? $order->payment_method->value : $order->payment_method;

        if ($method !== PaymentMethod::Wallet->value) {
            return true;
        }

        $this->wallet->credit(
            user: $order->user,
            amount: (float) $order->total,
            type: WalletTransactionType::Refund,
            description: $reason
                ? __('flash.order.refund_description_with_reason', ['number' => $order->order_number, 'reason' => $reason])
                : __('flash.order.refund_description', ['number' => $order->order_number]),
            order: $order,
        );

        return true;
    }

    private function chargeWallet(Order $order): array
    {
        $tx = $this->wallet->debit(
            user: $order->user,
            amount: (float) $order->total,
            description: __('flash.order.payment_description', ['number' => $order->order_number]),
            order: $order,
        );

        return [
            'status' => PaymentStatus::Paid,
            'reference' => $tx->reference,
            'message' => __('flash.order.payment_message_wallet'),
        ];
    }
}
