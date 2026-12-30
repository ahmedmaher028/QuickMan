<?php

namespace App\Services;

use App\Enums\WalletTransactionType;
use App\Exceptions\InsufficientWalletBalanceException;
use App\Models\Order;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletService
{
    public function credit(
        User $user,
        float $amount,
        WalletTransactionType $type,
        string $description,
        ?Order $order = null,
        array $metadata = [],
    ): WalletTransaction {
        return DB::transaction(function () use ($user, $amount, $type, $description, $order, $metadata): WalletTransaction {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->id);
            $newBalance = round((float) $lockedUser->wallet_balance + $amount, 2);

            $lockedUser->update(['wallet_balance' => $newBalance]);

            return WalletTransaction::query()->create([
                'user_id' => $lockedUser->id,
                'order_id' => $order?->id,
                'type' => $type,
                'amount' => round($amount, 2),
                'balance_after' => $newBalance,
                'reference' => 'WLT-'.strtoupper(Str::random(10)),
                'description' => $description,
                'metadata' => $metadata,
            ]);
        });
    }

    public function debit(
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
