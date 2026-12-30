<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    /**
     * Resolve the best active subscription benefit for a customer at a store.
     */
    public function benefitFor(?User $user, ?int $storeId = null): ?Subscription
    {
        if (! $user) {
            return null;
        }

        return $user->activeSubscription($storeId);
    }

    /**
     * Activate a new subscription, expiring any prior active plans for the same
     * customer and store. Mirrors the plan onto legacy QuickPass flags.
     */
    public function activate(
        User $user,
        SubscriptionPlan $plan,
        ?int $storeId = null,
        string $paymentMethod = 'card',
        bool $autoRenew = true,
    ): Subscription {
        $storeId ??= app(StoreContext::class)->id();

        return DB::transaction(function () use ($user, $plan, $storeId, $paymentMethod, $autoRenew): Subscription {
            $now = now();

            Subscription::withoutGlobalScope('store')
                ->where('user_id', $user->id)
                ->where('store_id', $storeId)
                ->whereIn('status', ['active', 'cancelled'])
                ->update([
                    'status' => 'expired',
                    'ends_at' => $now,
                    'updated_at' => $now,
                ]);

            $endsAt = $now->copy()->addDays(max(1, (int) $plan->duration_days));

            $subscription = Subscription::query()->create([
                'store_id' => $storeId,
                'user_id' => $user->id,
                'subscription_plan_id' => $plan->id,
                'status' => 'active',
                'starts_at' => $now,
                'ends_at' => $endsAt,
                'price_paid' => $plan->price,
                'payment_method' => $paymentMethod,
                'auto_renew' => $autoRenew,
            ]);

            $user->update([
                'is_quickpass_member' => true,
                'quickpass_expires_at' => $endsAt,
            ]);

            return $subscription->load('plan');
        });
    }

    public function cancel(Subscription $subscription): Subscription
    {
        if ($subscription->status === 'active') {
            $subscription->update([
                'status' => 'cancelled',
                'auto_renew' => false,
                'cancelled_at' => now(),
            ]);
        }

        return $subscription->refresh();
    }

    public function expireStaleSubscriptions(?User $user = null): void
    {
        $query = Subscription::withoutGlobalScope('store')
            ->where('status', 'active')
            ->whereNotNull('ends_at')
            ->where('ends_at', '<=', now());

        if ($user) {
            $query->where('user_id', $user->id);
        }

        $query->update(['status' => 'expired', 'updated_at' => now()]);
    }
}
