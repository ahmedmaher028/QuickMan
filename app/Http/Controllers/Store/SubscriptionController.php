<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Services\StoreContext;
use App\Services\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $storeId = app(StoreContext::class)->id();
        $plans = SubscriptionPlan::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('price')
            ->get()
            ->groupBy('billing_cycle');

        $user = $request->user();
        $current = $user?->activeSubscription($storeId);
        $history = $user
            ? $user->subscriptions()->where('store_id', $storeId)->with('plan')->limit(6)->get()
            : collect();

        return view('store.subscriptions', compact('plans', 'current', 'history'));
    }

    public function subscribe(Request $request, SubscriptionPlan $plan, SubscriptionService $subscriptions): RedirectResponse
    {
        abort_unless($plan->is_active, 404);

        $validated = $request->validate([
            'auto_renew' => ['nullable', 'boolean'],
        ]);

        $subscription = $subscriptions->activate(
            user: $request->user(),
            plan: $plan,
            storeId: app(StoreContext::class)->id(),
            paymentMethod: 'card',
            autoRenew: $request->boolean('auto_renew', true),
        );

        return redirect()->to(route('account.index').'#subscription')
            ->with('success', __('flash.subscription.activated', [
                'plan' => $plan->displayName(),
                'date' => $subscription->ends_at->translatedFormat('M j, Y'),
            ]));
    }

    public function cancel(Request $request, Subscription $subscription, SubscriptionService $subscriptions): RedirectResponse
    {
        abort_unless($subscription->user_id === $request->user()->id, 403);

        if (! in_array($subscription->status, ['active', 'cancelled'], true)) {
            return back()->with('error', __('flash.subscription.inactive'));
        }

        $subscriptions->cancel($subscription);

        $until = $subscription->ends_at?->translatedFormat('M j, Y');

        return redirect()->to(route('account.index').'#subscription')
            ->with('success', __('flash.subscription.cancelled', ['date' => $until]));
    }
}
