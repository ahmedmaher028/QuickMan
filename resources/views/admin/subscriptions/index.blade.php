@extends('layouts.admin')
@section('title', __('admin/subscriptions/index.title'))
@section('section', __('admin/subscriptions/index.section'))
@section('heading', __('admin/subscriptions/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/subscriptions/index.page_heading') }}</h2>
            <p>{{ __('admin/subscriptions/index.subtitle') }}</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('subscriptions.index') }}" class="adm-btn adm-btn-light" target="_blank" rel="noopener">
                <x-icon name="crown" :size="15" /> {{ __('admin/subscriptions/index.view_plans') }}
            </a>
        </div>
    </div>

    <div class="adm-grid-4">
        <div class="stat-card stat-card-dark">
            <div class="stat-label">{{ __('admin/subscriptions/index.active_members') }}</div>
            <div class="stat-value">{{ number_format($stats['active']) }}</div>
            <div class="stat-sub">{{ __('admin/subscriptions/index.active_members_sub') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('admin/subscriptions/index.cancelled') }}</div>
            <div class="stat-value">{{ number_format($stats['cancelled']) }}</div>
            <div class="stat-sub">{{ __('admin/subscriptions/index.cancelled_sub') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('admin/subscriptions/index.revenue') }}</div>
            <div class="stat-value">{{ format_egp($stats['revenue'], false) }}</div>
            <div class="stat-sub">{{ __('admin/subscriptions/index.revenue_sub') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('admin/subscriptions/index.members') }}</div>
            <div class="stat-value">{{ number_format($stats['members']) }}</div>
            <div class="stat-sub">{{ __('admin/subscriptions/index.members_sub') }}</div>
        </div>
    </div>

    <div class="adm-stack">
        <section class="adm-card adm-card-flush">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/subscriptions/index.plans_title') }}</h3>
                    <p>{{ __('admin/subscriptions/index.plans_sub') }}</p>
                </div>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>{{ __('admin/subscriptions/index.plan') }}</th>
                            <th>{{ __('admin/subscriptions/index.cycle') }}</th>
                            <th>{{ __('admin/subscriptions/index.price') }}</th>
                            <th>{{ __('admin/subscriptions/index.discount') }}</th>
                            <th>{{ __('admin/subscriptions/index.free_delivery') }}</th>
                            <th>{{ __('admin/subscriptions/index.duration') }}</th>
                            <th>{{ __('admin/subscriptions/index.status') }}</th>
                            <th>{{ __('admin/subscriptions/index.subscribers') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plans as $plan)
                            <tr>
                                <td>
                                    <div class="adm-row-title">{{ $plan->displayName() }}</div>
                                    <div class="adm-row-sub">{{ $plan->slug }}</div>
                                </td>
                                <td>{{ $plan->cycleLabel() }}</td>
                                <td><strong>{{ format_egp($plan->price, false) }}</strong></td>
                                <td>{{ rtrim(rtrim(number_format((float) $plan->discount_percent, 2), '0'), '.') }}%</td>
                                <td>
                                    <span class="badge badge-{{ $plan->free_delivery ? 'teal' : 'slate' }}">{{ $plan->free_delivery ? __('admin/subscriptions/index.included') : __('admin/subscriptions/index.not_included') }}</span>
                                </td>
                                <td>{{ __('admin/subscriptions/index.days', ['count' => $plan->duration_days]) }}</td>
                                <td>
                                    <span class="badge badge-{{ $plan->is_active ? 'teal' : 'slate' }}">{{ $plan->is_active ? __('admin/subscriptions/index.active') : __('admin/subscriptions/index.inactive') }}</span>
                                    @if($plan->is_popular)
                                        <span class="badge badge-amber">{{ __('admin/subscriptions/index.popular') }}</span>
                                    @endif
                                </td>
                                <td>{{ number_format($plan->subscriptions_count) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="adm-empty">{{ __('admin/subscriptions/index.no_plans') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card adm-card-flush">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/subscriptions/index.subscriptions_title') }}</h3>
                    <p>{{ __('admin/subscriptions/index.subscriptions_sub') }}</p>
                </div>
                <form method="GET" class="adm-toolbar">
                    <select name="status" class="adm-select" aria-label="{{ __('admin/subscriptions/index.filter_status_aria') }}">
                        <option value="">{{ __('admin/subscriptions/index.all_statuses') }}</option>
                        @foreach(['active', 'cancelled', 'expired', 'refunded'] as $value)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ __('admin/subscriptions/index.status_'.$value) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/subscriptions/index.filter') }}</button>
                </form>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>{{ __('admin/subscriptions/index.member') }}</th>
                            <th>{{ __('admin/subscriptions/index.plan') }}</th>
                            <th>{{ __('admin/subscriptions/index.status') }}</th>
                            <th>{{ __('admin/subscriptions/index.starts') }}</th>
                            <th>{{ __('admin/subscriptions/index.ends') }}</th>
                            <th>{{ __('admin/subscriptions/index.paid') }}</th>
                            <th>{{ __('admin/subscriptions/index.auto_renew') }}</th>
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
                                    <div class="adm-row-title">{{ $subscription->user?->name ?? __('admin/subscriptions/index.deleted_customer') }}</div>
                                    <div class="adm-row-sub">{{ $subscription->user?->email }}</div>
                                </td>
                                <td>{{ $subscription->plan?->displayName() ?? __('admin/subscriptions/index.plan_removed') }}</td>
                                <td>
                                    <span class="badge badge-{{ $subBadge }}">{{ __('admin/subscriptions/index.status_'.$subStatus) }}</span>
                                    @if($subscription->ends_at && $subscription->ends_at->isPast() && $subStatus === 'active')
                                        <div class="adm-row-sub">{{ __('admin/subscriptions/index.ended', ['time' => $subscription->ends_at->diffForHumans()]) }}</div>
                                    @endif
                                </td>
                                <td>{{ $subscription->starts_at?->translatedFormat('M j, Y') ?? '—' }}</td>
                                <td>{{ $subscription->ends_at?->translatedFormat('M j, Y') ?? '—' }}</td>
                                <td><strong>{{ format_egp($subscription->price_paid, false) }}</strong></td>
                                <td>{{ $subscription->auto_renew ? __('admin/subscriptions/index.yes') : __('admin/subscriptions/index.no') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="adm-empty">{{ __('admin/subscriptions/index.no_subscriptions') }}</td></tr>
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
