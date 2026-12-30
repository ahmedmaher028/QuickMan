@extends('layouts.rider')
@section('title', __('rider/deliveries/index.title'))
@section('section', __('rider/deliveries/index.section'))
@section('heading', __('rider/deliveries/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('rider/deliveries/index.page_heading') }}</h2>
            <p>{{ __('rider/deliveries/index.intro') }}</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('rider.dashboard') }}" class="adm-btn adm-btn-light">
                <x-icon name="grid" :size="15" /> {{ __('rider/deliveries/index.dashboard') }}
            </a>
        </div>
    </div>

    <div class="adm-grid-3">
        <div class="stat-card stat-card-dark">
            <div class="stat-label">{{ __('rider/deliveries/index.assigned_to_me') }}</div>
            <div class="stat-value">{{ $assigned->count() }}</div>
            <div class="stat-sub">{{ __('rider/deliveries/index.active_deliveries') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('rider/deliveries/index.available') }}</div>
            <div class="stat-value">{{ $available->count() }}</div>
            <div class="stat-sub">{{ __('rider/deliveries/index.in_zones', ['zones' => $zones->map->displayName()->implode(', ') ?: __('rider/deliveries/index.no_zones')]) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('rider/deliveries/index.completed') }}</div>
            <div class="stat-value">{{ $completed->count() }}</div>
            <div class="stat-sub">{{ __('rider/deliveries/index.latest_deliveries') }}</div>
        </div>
    </div>

    <div class="adm-stack">
        <section class="adm-card adm-card-flush">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('rider/deliveries/index.assigned_deliveries') }}</h3>
                    <p>{{ __('rider/deliveries/index.assigned_deliveries_note') }}</p>
                </div>
                <span class="badge badge-{{ $assigned->isNotEmpty() ? 'orange' : 'slate' }}">{{ __('rider/deliveries/index.active_count', ['count' => $assigned->count()]) }}</span>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>{{ __('rider/deliveries/index.order') }}</th>
                            <th>{{ __('rider/deliveries/index.customer') }}</th>
                            <th>{{ __('rider/deliveries/index.zone') }}</th>
                            <th>{{ __('rider/deliveries/index.items') }}</th>
                            <th>{{ __('rider/deliveries/index.status') }}</th>
                            <th>{{ __('rider/deliveries/index.total') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assigned as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('rider.deliveries.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a>
                                    <div class="adm-row-sub">{{ $order->created_at?->translatedFormat('M j, g:i A') }}</div>
                                </td>
                                <td>
                                    <div>{{ $order->user?->name ?? __('rider/deliveries/index.customer') }}</div>
                                    <div class="adm-row-sub">{{ $order->user?->phone }}</div>
                                </td>
                                <td>{{ $order->deliveryZone?->displayName() ?? '—' }}</td>
                                <td>{{ $order->items->sum('quantity') }}</td>
                                <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                                <td><a href="{{ route('rider.deliveries.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('rider/deliveries/index.update') }}</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="adm-empty">{{ __('rider/deliveries/index.no_assigned') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card adm-card-flush">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('rider/deliveries/index.available_deliveries') }}</h3>
                    <p>{{ __('rider/deliveries/index.available_deliveries_note') }}</p>
                </div>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>{{ __('rider/deliveries/index.order') }}</th>
                            <th>{{ __('rider/deliveries/index.zone') }}</th>
                            <th>{{ __('rider/deliveries/index.items') }}</th>
                            <th>{{ __('rider/deliveries/index.status') }}</th>
                            <th>{{ __('rider/deliveries/index.total') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($available as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('rider.deliveries.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a>
                                    <div class="adm-row-sub">{{ $order->created_at?->diffForHumans() }}</div>
                                </td>
                                <td>{{ $order->deliveryZone?->displayName() ?? '—' }}</td>
                                <td>{{ $order->items->sum('quantity') }}</td>
                                <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                                <td>
                                    <div class="adm-table-actions">
                                        <a href="{{ route('rider.deliveries.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('rider/deliveries/index.details') }}</a>
                                        <form method="POST" action="{{ route('rider.deliveries.claim', $order) }}">
                                            @csrf
                                            <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">{{ __('rider/deliveries/index.claim') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="adm-empty">{{ __('rider/deliveries/index.no_available') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card adm-card-flush">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('rider/deliveries/index.completed_deliveries') }}</h3>
                    <p>{{ __('rider/deliveries/index.completed_deliveries_note') }}</p>
                </div>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>{{ __('rider/deliveries/index.order') }}</th>
                            <th>{{ __('rider/deliveries/index.customer') }}</th>
                            <th>{{ __('rider/deliveries/index.zone') }}</th>
                            <th>{{ __('rider/deliveries/index.delivered') }}</th>
                            <th>{{ __('rider/deliveries/index.tip') }}</th>
                            <th>{{ __('rider/deliveries/index.total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($completed as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('rider.deliveries.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a>
                                </td>
                                <td>{{ $order->user?->name ?? __('rider/deliveries/index.customer') }}</td>
                                <td>{{ $order->deliveryZone?->displayName() ?? '—' }}</td>
                                <td>{{ $order->delivered_at?->translatedFormat('M j, g:i A') ?? '—' }}</td>
                                <td>{{ format_egp($order->tip_amount, false) }}</td>
                                <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="adm-empty">{{ __('rider/deliveries/index.no_completed') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
