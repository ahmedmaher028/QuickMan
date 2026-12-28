@extends('layouts.admin')
@section('title', 'Subscriptions')
@section('section', 'Growth')
@section('heading', 'Subscriptions')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">QuickPass subscriptions</h2>
            <p>Membership plans and active subscribers for this store.</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('subscriptions.index') }}" class="adm-btn adm-btn-light" target="_blank" rel="noopener">
                <x-icon name="crown" :size="15" /> View storefront plans
            </a>
        </div>
    </div>

    <div class="adm-grid-4">
        <div class="stat-card stat-card-dark">
            <div class="stat-label">Active members</div>
            <div class="stat-value">{{ number_format($stats['active']) }}</div>
            <div class="stat-sub">Currently receiving benefits</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Cancelled</div>
            <div class="stat-value">{{ number_format($stats['cancelled']) }}</div>
            <div class="stat-sub">Cancelled subscriptions on record</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Subscription revenue</div>
            <div class="stat-value">{{ format_egp($stats['revenue'], false) }}</div>
            <div class="stat-sub">Total collected</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Members</div>
            <div class="stat-value">{{ number_format($stats['members']) }}</div>
            <div class="stat-sub">Unique subscribed customers</div>
        </div>
    </div>

    <div class="adm-stack">
        <section class="adm-card adm-card-flush">
            <div class="adm-card-head">
                <div>
                    <h3>Subscription plans</h3>
                    <p>Global plans available to shoppers on this store.</p>
                </div>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Plan</th>
                            <th>Cycle</th>
                            <th>Price</th>
                            <th>Discount</th>
                            <th>Free delivery</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Subscribers</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plans as $plan)
                            <tr>
                                <td>
                                    <div class="adm-row-title">{{ $plan->name }}</div>
                                    <div class="adm-row-sub">{{ $plan->slug }}</div>
                                </td>
                                <td>{{ $plan->cycleLabel() }}</td>
                                <td><strong>{{ format_egp($plan->price, false) }}</strong></td>
                                <td>{{ rtrim(rtrim(number_format((float) $plan->discount_percent, 2), '0'), '.') }}%</td>
                                <td>
                                    <span class="badge badge-{{ $plan->free_delivery ? 'teal' : 'slate' }}">{{ $plan->free_delivery ? 'Included' : 'Not included' }}</span>
                                </td>
                                <td>{{ $plan->duration_days }} days</td>
                                <td>
                                    <span class="badge badge-{{ $plan->is_active ? 'teal' : 'slate' }}">{{ $plan->is_active ? 'Active' : 'Inactive' }}</span>
                                    @if($plan->is_popular)
                                        <span class="badge badge-amber">Popular</span>
                                    @endif
                                </td>
                                <td>{{ number_format($plan->subscriptions_count) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="adm-empty">No subscription plans configured yet. Run the subscription plan seeder to add monthly and yearly plans.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card adm-card-flush">
            <div class="adm-card-head">
                <div>
                    <h3>Subscriptions</h3>
                    <p>Customer memberships purchased at this store.</p>
                </div>
                <form method="GET" class="adm-toolbar">
                    <select name="status" class="adm-select" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        @foreach(['active' => 'Active', 'cancelled' => 'Cancelled', 'expired' => 'Expired', 'refunded' => 'Refunded'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">Filter</button>
                </form>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Plan</th>
                            <th>Status</th>
                            <th>Starts</th>
                            <th>Ends</th>
                            <th>Paid</th>
                            <th>Auto-renew</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscriptions as $subscription)
                            @php
                                $subStatus = $subscription->status;
                                $subBadge = match ($subStatus) {
                                    'active' => 'teal',
                                    'cancelled' => 'amber',
                                    'refunded' => 'rose',
                                    default => 'slate',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <div class="adm-row-title">{{ $subscription->user?->name ?? 'Deleted customer' }}</div>
                                    <div class="adm-row-sub">{{ $subscription->user?->email }}</div>
                                </td>
                                <td>{{ $subscription->plan?->name ?? 'Plan removed' }}</td>
                                <td>
                                    <span class="badge badge-{{ $subBadge }}">{{ ucfirst($subStatus) }}</span>
                                    @if($subscription->ends_at && $subscription->ends_at->isPast() && $subStatus === 'active')
                                        <div class="adm-row-sub">Ended {{ $subscription->ends_at->diffForHumans() }}</div>
                                    @endif
                                </td>
                                <td>{{ $subscription->starts_at?->format('M j, Y') ?? '—' }}</td>
                                <td>{{ $subscription->ends_at?->format('M j, Y') ?? '—' }}</td>
                                <td><strong>{{ format_egp($subscription->price_paid, false) }}</strong></td>
                                <td>{{ $subscription->auto_renew ? 'Yes' : 'No' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="adm-empty">No subscriptions recorded for this store yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($subscriptions->hasPages())
                <div style="padding: 12px 18px;">{{ $subscriptions->links() }}</div>
            @endif
        </section>
    </div>
@endsection
