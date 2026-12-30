@extends('layouts.store')
@section('title', __('store/subscriptions.title'))

@section('content')
    <section class="subscriptions-hero">
        <div>
            <span class="eyebrow" style="color: #f5c577;">{{ __('store/subscriptions.eyebrow') }}</span>
            <h1>{{ __('store/subscriptions.hero_title') }}</h1>
            <p>{{ __('store/subscriptions.hero_body') }}</p>
        </div>
        <div class="subscriptions-hero-badge">
            <x-icon name="crown" :size="26" />
            <div>
                <strong>{{ __('store/subscriptions.plans_badge_title') }}</strong>
                <span>{{ __('store/subscriptions.plans_badge_subtitle') }}</span>
            </div>
        </div>
    </section>

    @if($current)
        <section class="panel subscription-active-panel">
            <div>
                <span class="eyebrow">{{ __('store/subscriptions.active_eyebrow') }}</span>
                <h2>{{ $current->plan?->displayName() ?? __('store/subscriptions.default_plan_name') }}</h2>
                <p>
                    <span class="badge badge-{{ $current->isCancelled() ? 'amber' : 'teal' }}">{{ $current->isCancelled() ? __('store/subscriptions.status_cancelled_active') : __('store/subscriptions.status_active') }}</span>
                    <span style="margin-inline-start: 8px;">{{ $current->starts_at?->translatedFormat('M j, Y') }} → {{ $current->ends_at?->translatedFormat('M j, Y') }}</span>
                </p>
                @if($current->plan)
                    <div class="subscription-active-perks">
                        @if((float) $current->plan->discount_percent > 0)
                            <span><x-icon name="tag" :size="14" /> {{ __('store/subscriptions.percent_off_every_order', ['percent' => rtrim(rtrim(number_format((float) $current->plan->discount_percent, 2), '0'), '.')]) }}</span>
                        @endif
                        @if($current->plan->free_delivery)
                            <span><x-icon name="truck" :size="14" /> {{ __('store/subscriptions.free_delivery') }}</span>
                        @endif
                    </div>
                @endif
            </div>
            <div class="subscription-active-actions">
                @if($current->status === 'active')
                    <form method="POST" action="{{ route('subscriptions.cancel', $current) }}" data-confirm="{{ __('store/subscriptions.cancel_confirm', ['date' => $current->ends_at?->translatedFormat('M j, Y')]) }}">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">{{ __('store/subscriptions.cancel_subscription') }}</button>
                    </form>
                @endif
            </div>
        </section>
    @endif

    @foreach(['monthly' => __('store/subscriptions.monthly_plans'), 'yearly' => __('store/subscriptions.yearly_plans')] as $cycle => $cycleLabel)
        @if(isset($plans[$cycle]) && $plans[$cycle]->isNotEmpty())
            <section class="section">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">{{ $cycle === 'yearly' ? __('store/subscriptions.eyebrow_best_value') : __('store/subscriptions.eyebrow_flexible') }}</span>
                        <h2>{{ $cycleLabel }}</h2>
                        <p>{{ $cycle === 'yearly' ? __('store/subscriptions.yearly_plans_description') : __('store/subscriptions.monthly_plans_description') }}</p>
                    </div>
                </div>

                <div class="subscription-grid">
                    @foreach($plans[$cycle] as $plan)
                        <article class="subscription-plan {{ $plan->is_popular ? 'is-popular' : '' }}">
                            @if($plan->is_popular)
                                <span class="subscription-popular-badge">{{ __('store/subscriptions.most_popular') }}</span>
                            @endif
                            <h3>{{ $plan->displayName() }}</h3>
                            <div class="subscription-price">
                                <strong>{{ format_egp($plan->price, false) }}</strong>
                                <span>/ {{ $cycle === 'yearly' ? __('store/subscriptions.per_year') : __('store/subscriptions.per_month') }}</span>
                            </div>
                            @if($cycle === 'yearly')
                                <p class="subscription-equivalent">{{ __('store/subscriptions.equivalent_to', ['price' => format_egp($plan->monthlyEquivalent(), false)]) }}</p>
                            @endif
                            <ul class="subscription-perks">
                                @if($plan->free_delivery)
                                    <li><x-icon name="check" :size="15" /> {{ __('store/subscriptions.free_delivery_every_order') }}</li>
                                @endif
                                @if((float) $plan->discount_percent > 0)
                                    <li><x-icon name="check" :size="15" /> {{ __('store/subscriptions.percent_off_subtotal', ['percent' => rtrim(rtrim(number_format((float) $plan->discount_percent, 2), '0'), '.')]) }}</li>
                                @endif
                                @foreach($plan->displayPerks() as $perk)
                                    <li><x-icon name="check" :size="15" /> {{ $perk }}</li>
                                @endforeach
                                <li><x-icon name="check" :size="15" /> {{ __('store/subscriptions.active_for_days', ['days' => $plan->duration_days]) }}</li>
                            </ul>

                            @auth
                                @if(auth()->user()->hasVerifiedEmail())
                                    <form method="POST" action="{{ route('subscriptions.subscribe', $plan) }}">
                                        @csrf
                                        <label class="checkbox-row" style="font-size: 12px;">
                                            <input type="checkbox" name="auto_renew" value="1" checked> {{ __('store/subscriptions.auto_renew') }}
                                        </label>
                                        <button type="submit" class="btn {{ $plan->is_popular ? 'btn-primary' : 'btn-outline' }} btn-block">
                                            {{ $current && (int) $current->subscription_plan_id === $plan->id && $current->isActive() ? __('store/subscriptions.renew_plan') : __('store/subscriptions.choose_plan', ['plan' => $plan->displayName()]) }}
                                        </button>
                                    </form>
                                    <p class="secure-note"><x-icon name="credit-card" :size="14" /> {{ __('store/subscriptions.simulated_payment_note') }}</p>
                                @else
                                    <a href="{{ route('verification.notice') }}" class="btn btn-outline btn-block">{{ __('store/subscriptions.verify_email') }}</a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn {{ $plan->is_popular ? 'btn-primary' : 'btn-outline' }} btn-block">{{ __('store/subscriptions.sign_in_to_subscribe') }}</a>
                            @endauth
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach

    @if($plans->isEmpty())
        <div class="panel empty-state">
            <div class="empty-icon"><x-icon name="crown" :size="28" /></div>
            <h2>{{ __('store/subscriptions.empty_title') }}</h2>
            <p>{{ __('store/subscriptions.empty_body') }}</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">{{ __('store/subscriptions.browse_groceries') }}</a>
        </div>
    @endif

    @auth
        @if($history->isNotEmpty())
            @php
                $subscriptionStatusLabels = [
                    'active' => __('store/subscriptions.status_active'),
                    'cancelled' => __('store/subscriptions.status_cancelled'),
                    'expired' => __('store/subscriptions.status_expired'),
                    'refunded' => __('store/subscriptions.status_refunded'),
                ];
            @endphp
            <section class="panel card" id="subscription-history">
                <h2 class="card-title">{{ __('store/subscriptions.history_title') }}</h2>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr><th>{{ __('store/subscriptions.th_plan') }}</th><th>{{ __('store/subscriptions.th_status') }}</th><th>{{ __('store/subscriptions.th_started') }}</th><th>{{ __('store/subscriptions.th_ends') }}</th><th>{{ __('store/subscriptions.th_paid') }}</th></tr>
                        </thead>
                        <tbody>
                            @foreach($history as $subscription)
                                <tr>
                                    <td><strong>{{ $subscription->plan?->displayName() ?? __('store/subscriptions.plan_fallback') }}</strong></td>
                                    <td><span class="badge badge-{{ $subscription->status === 'active' ? 'teal' : ($subscription->status === 'cancelled' ? 'amber' : 'slate') }}">{{ $subscriptionStatusLabels[$subscription->status] ?? __('store/subscriptions.status_'.$subscription->status) }}</span></td>
                                    <td>{{ $subscription->starts_at?->translatedFormat('M j, Y') }}</td>
                                    <td>{{ $subscription->ends_at?->translatedFormat('M j, Y') }}</td>
                                    <td>{{ format_egp($subscription->price_paid, false) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    @endauth
@endsection
