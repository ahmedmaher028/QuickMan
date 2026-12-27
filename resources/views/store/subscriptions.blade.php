@extends('layouts.store')
@section('title', 'Subscriptions — QuickMan')

@section('content')
    <section class="subscriptions-hero">
        <div>
            <span class="eyebrow" style="color: #f5c577;">QuickMan Subscriptions</span>
            <h1>Free delivery and member pricing every month.</h1>
            <p>Unlock free delivery and a discount on every order in this store. Cancel anytime — your benefits stay active until the end of your paid period.</p>
        </div>
        <div class="subscriptions-hero-badge">
            <x-icon name="crown" :size="26" />
            <div>
                <strong>Monthly &amp; yearly plans</strong>
                <span>Yearly plans save more</span>
            </div>
        </div>
    </section>

    @if($current)
        <section class="panel subscription-active-panel">
            <div>
                <span class="eyebrow">Your active membership</span>
                <h2>{{ $current->plan?->name ?? 'QuickMan Subscription' }}</h2>
                <p>
                    <span class="badge badge-{{ $current->isCancelled() ? 'amber' : 'teal' }}">{{ $current->isCancelled() ? 'Cancelled — active until period end' : 'Active' }}</span>
                    <span style="margin-left: 8px;">{{ $current->starts_at?->format('M j, Y') }} → {{ $current->ends_at?->format('M j, Y') }}</span>
                </p>
                @if($current->plan)
                    <div class="subscription-active-perks">
                        @if((float) $current->plan->discount_percent > 0)
                            <span><x-icon name="tag" :size="14" /> {{ rtrim(rtrim(number_format((float) $current->plan->discount_percent, 2), '0'), '.') }}% off every order</span>
                        @endif
                        @if($current->plan->free_delivery)
                            <span><x-icon name="truck" :size="14" /> Free delivery</span>
                        @endif
                    </div>
                @endif
            </div>
            <div class="subscription-active-actions">
                @if($current->status === 'active')
                    <form method="POST" action="{{ route('subscriptions.cancel', $current) }}" data-confirm="Cancel this subscription? Benefits remain active until {{ $current->ends_at?->format('M j, Y') }}.">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Cancel subscription</button>
                    </form>
                @endif
            </div>
        </section>
    @endif

    @foreach(['monthly' => 'Monthly plans', 'yearly' => 'Yearly plans'] as $cycle => $cycleLabel)
        @if(isset($plans[$cycle]) && $plans[$cycle]->isNotEmpty())
            <section class="section">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">{{ $cycle === 'yearly' ? 'Best value' : 'Flexible' }}</span>
                        <h2>{{ $cycleLabel }}</h2>
                        <p>{{ $cycle === 'yearly' ? 'Pay once a year for the biggest savings on delivery and discounts.' : 'Try membership month by month and cancel whenever you like.' }}</p>
                    </div>
                </div>

                <div class="subscription-grid">
                    @foreach($plans[$cycle] as $plan)
                        <article class="subscription-plan {{ $plan->is_popular ? 'is-popular' : '' }}">
                            @if($plan->is_popular)
                                <span class="subscription-popular-badge">Most popular</span>
                            @endif
                            <h3>{{ $plan->name }}</h3>
                            <div class="subscription-price">
                                <strong>{{ format_egp($plan->price, false) }}</strong>
                                <span>/ {{ $cycle === 'yearly' ? 'year' : 'month' }}</span>
                            </div>
                            @if($cycle === 'yearly')
                                <p class="subscription-equivalent">Equivalent to {{ format_egp($plan->monthlyEquivalent(), false) }} / month</p>
                            @endif
                            <ul class="subscription-perks">
                                @if($plan->free_delivery)
                                    <li><x-icon name="check" :size="15" /> Free delivery on every order</li>
                                @endif
                                @if((float) $plan->discount_percent > 0)
                                    <li><x-icon name="check" :size="15" /> {{ rtrim(rtrim(number_format((float) $plan->discount_percent, 2), '0'), '.') }}% off your order subtotal</li>
                                @endif
                                @foreach(($plan->perks ?? []) as $perk)
                                    <li><x-icon name="check" :size="15" /> {{ $perk }}</li>
                                @endforeach
                                <li><x-icon name="check" :size="15" /> Active for {{ $plan->duration_days }} days</li>
                            </ul>

                            @auth
                                @if(auth()->user()->hasVerifiedEmail())
                                    <form method="POST" action="{{ route('subscriptions.subscribe', $plan) }}">
                                        @csrf
                                        <label class="checkbox-row" style="font-size: 12px;">
                                            <input type="checkbox" name="auto_renew" value="1" checked> Auto-renew at period end
                                        </label>
                                        <button type="submit" class="btn {{ $plan->is_popular ? 'btn-primary' : 'btn-outline' }} btn-block">
                                            {{ $current && (int) $current->subscription_plan_id === $plan->id && $current->isActive() ? 'Renew this plan' : 'Choose ' . $plan->name }}
                                        </button>
                                    </form>
                                    <p class="secure-note"><x-icon name="credit-card" :size="14" /> Simulated card payment — instant activation.</p>
                                @else
                                    <a href="{{ route('verification.notice') }}" class="btn btn-outline btn-block">Verify email to subscribe</a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn {{ $plan->is_popular ? 'btn-primary' : 'btn-outline' }} btn-block">Sign in to subscribe</a>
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
            <h2>Plans are coming soon</h2>
            <p>Subscription plans are being configured for this store. Check back shortly.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Browse groceries</a>
        </div>
    @endif

    @auth
        @if($history->isNotEmpty())
            <section class="panel card" id="subscription-history">
                <h2 class="card-title">Subscription history</h2>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr><th>Plan</th><th>Status</th><th>Started</th><th>Ends</th><th>Paid</th></tr>
                        </thead>
                        <tbody>
                            @foreach($history as $subscription)
                                <tr>
                                    <td><strong>{{ $subscription->plan?->name ?? 'Plan' }}</strong></td>
                                    <td><span class="badge badge-{{ $subscription->status === 'active' ? 'teal' : ($subscription->status === 'cancelled' ? 'amber' : 'slate') }}">{{ ucfirst($subscription->status) }}</span></td>
                                    <td>{{ $subscription->starts_at?->format('M j, Y') }}</td>
                                    <td>{{ $subscription->ends_at?->format('M j, Y') }}</td>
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
