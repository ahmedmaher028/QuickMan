<?php

namespace App\Services\Payments;

use App\Actions\Wallet\CreditWalletAction;
use App\Actions\Wallet\DebitWalletAction;
use App\Contracts\PaymentGatewayInterface;
use App\Enums\PaymentStatus;
use App\Enums\WalletTransactionType;
use App\Models\Order;

class WalletPaymentGateway implements PaymentGatewayInterface
{
    public function __construct(
        private readonly DebitWalletAction $debitWallet,
        private readonly CreditWalletAction $creditWallet,
    ) {}

    public function code(): string
    {
        return 'wallet';
    }

    public function charge(Order $order): array
    {
        $tx = $this->debitWallet->execute(
            user: $order->user,
            amount: (float) $order->total,
            description: "Payment for QuickMan order {$order->order_number}",
            order: $order,
        );

        return [
            'status' => PaymentStatus::Paid,
            'reference' => $tx->reference,
            'message' => 'Paid instantly via QuickWallet balance.',
        ];
    }

    public function refund(Order $order, ?string $reason = null): bool
    {
        $this->creditWallet->execute(
            user: $order->user,
            amount: (float) $order->total,
            type: WalletTransactionType::Refund,
            description: "Refund for order {$order->order_number}".($reason ? " ({$reason})" : ''),
            order: $order,
        );

        return true;
    }
}
