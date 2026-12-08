<?php

namespace App\Actions\Wallet;

use App\Enums\WalletTransactionType;
use App\Exceptions\InsufficientWalletBalanceException;
use App\Models\Order;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DebitWalletAction
{
    public function execute(
        User $user,
        float $amount,
        string $description,
        ?Order $order = null,
        array $metadata = [],
    ): WalletTransaction {
        return DB::transaction(function () use ($user, $amount, $description, $order, $metadata): WalletTransaction {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->id);
            $currentBalance = (float) $lockedUser->wallet_balance;

            if ($currentBalance < $amount) {
                throw new InsufficientWalletBalanceException($currentBalance, $amount);
            }

            $newBalance = round($currentBalance - $amount, 2);
            $lockedUser->update(['wallet_balance' => $newBalance]);

            return WalletTransaction::query()->create([
                'user_id' => $lockedUser->id,
                'order_id' => $order?->id,
                'type' => WalletTransactionType::Debit,
                'amount' => round($amount, 2),
                'balance_after' => $newBalance,
                'reference' => 'WLT-'.strtoupper(Str::random(10)),
                'description' => $description,
                'metadata' => $metadata,
            ]);
        });
    }
}
