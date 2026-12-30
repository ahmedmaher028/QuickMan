@extends('layouts.rider')
@section('title', __('rider/dashboard.title'))
@section('section', __('rider/dashboard.section'))
@section('heading', __('rider/dashboard.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('rider/dashboard.greeting', ['name' => $rider->name]) }}</h2>
            <p>{{ __('rider/dashboard.intro') }}</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('rider.deliveries.index') }}" class="adm-btn adm-btn-primary">
                <x-icon name="truck" :size="15" /> {{ __('rider/dashboard.all_deliveries') }}
            </a>
        </div>
    </div>

    @if($zones->isEmpty())
        <div class="adm-alert adm-alert-warning" role="status">
            <span>
                <strong>{{ __('rider/dashboard.no_zones_title') }}</strong>
                {{ __('rider/dashboard.no_zones_body') }}
            </span>
        </div>
    @endif

    <div class="adm-grid-4">
        <div class="stat-card stat-card-dark">
            <div class="stat-label">{{ __('rider/dashboard.active_deliveries') }}</div>
            <div class="stat-value">{{ $activeDeliveries->count() }}</div>
            <div class="stat-sub">{{ __('rider/dashboard.active_deliveries_note') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('rider/dashboard.available_nearby') }}</div>
            <div class="stat-value">{{ $availableDeliveries->count() }}</div>
            <div class="stat-sub">{{ __('rider/dashboard.available_nearby_note') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('rider/dashboard.delivered_today') }}</div>
            <div class="stat-value">{{ $completedToday }}</div>
            <div class="stat-sub">{{ __('rider/dashboard.completed_all_time', ['count' => number_format($completedTotal)]) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('rider/dashboard.tips_earned') }}</div>
            <div class="stat-value">{{ format_egp($tipsEarned, false) }}</div>
            <div class="stat-sub">{{ __('rider/dashboard.tips_earned_note') }}</div>
        </div>
    </div>

    <div class="adm-grid-main">
        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('rider/dashboard.active_deliveries_heading') }}</h3>
                        <p>{{ __('rider/dashboard.active_deliveries_heading_note') }}</p>
                    </div>
                    <a href="{{ route('rider.deliveries.index') }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('rider/dashboard.manage_all') }}</a>
                </div>

                <div class="adm-delivery-list">
                    @forelse($activeDeliveries as $order)
                        <a href="{{ route('rider.deliveries.show', $order) }}" class="adm-delivery-card">
                            <div class="adm-delivery-card-main">
                                <div class="adm-delivery-card-head">
                                    <strong>{{ $order->order_number }}</strong>
                                    <span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span>
                                </div>
                                <div class="adm-row-sub">
                                    {{ $order->user?->name ?? __('rider/dashboard.customer') }}
                                    @if($order->user?->phone)
                                        · {{ $order->user->phone }}
                                    @endif
                                </div>
                                <div class="adm-row-sub" style="margin-top: 3px;">
                                    <x-icon name="map-pin" :size="12" />
                                    {{ $order->deliveryZone?->displayName() ?? __('rider/dashboard.zone') }} · {{ $order->items->sum('quantity') === 1 ? __('rider/dashboard.item_count_one', ['count' => $order->items->sum('quantity')]) : __('rider/dashboard.item_count_many', ['count' => $order->items->sum('quantity')]) }}
                                    · {{ format_egp($order->total, false) }}
                                    @if($order->tip_amount > 0)
                                        · {{ __('rider/dashboard.tip_inline', ['amount' => format_egp($order->tip_amount, false)]) }}
                                    @endif
                                </div>
                            </div>
                            <span class="adm-btn adm-btn-light adm-btn-sm">{{ __('rider/dashboard.open') }}</span>
                        </a>
                    @empty
                        <p class="adm-empty" style="padding: 20px 0;">{{ __('rider/dashboard.no_active_deliveries') }}</p>
                    @endforelse
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('rider/dashboard.available_zones_heading') }}</h3>
                        <p>{{ __('rider/dashboard.available_zones_note') }}</p>
                    </div>
                    <span class="badge badge-{{ $availableDeliveries->isNotEmpty() ? 'orange' : 'slate' }}">{{ __('rider/dashboard.open_count', ['count' => $availableDeliveries->count()]) }}</span>
                </div>

                <div class="adm-delivery-list">
                    @forelse($availableDeliveries as $order)
                        <div class="adm-delivery-card">
                            <div class="adm-delivery-card-main">
                                <div class="adm-delivery-card-head">
                                    <strong>{{ $order->order_number }}</strong>
                                    <span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span>
                                </div>
                                <div class="adm-row-sub">
                                    {{ $order->deliveryZone?->displayName() ?? __('rider/dashboard.zone') }}
                                    @if($order->deliveryZone?->hub_name)
                                        · {{ $order->deliveryZone->displayHubName() }}
                                    @endif
                                    · {{ $order->items->sum('quantity') === 1 ? __('rider/dashboard.item_count_one', ['count' => $order->items->sum('quantity')]) : __('rider/dashboard.item_count_many', ['count' => $order->items->sum('quantity')]) }}
                                    · {{ format_egp($order->total, false) }}
                                </div>
                            </div>
                            <div class="adm-table-actions">
                                <a href="{{ route('rider.deliveries.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('rider/dashboard.details') }}</a>
                                <form method="POST" action="{{ route('rider.deliveries.claim', $order) }}">
                                    @csrf
                                    <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">{{ __('rider/dashboard.claim') }}</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="adm-empty" style="padding: 20px 0;">{{ __('rider/dashboard.nothing_waiting') }}</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('rider/dashboard.my_zones_heading') }}</h3>
                        <p>{{ __('rider/dashboard.my_zones_note') }}</p>
                    </div>
                </div>
                @forelse($zones as $zone)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <div class="adm-row-title">{{ $zone->displayName() }}</div>
                            <div class="adm-row-sub">{{ $zone->displayCity() }} · {{ $zone->displayHubName() }} · {{ $zone->eta_label }}</div>
                        </div>
                        <div class="adm-list-row-end">
                            <span class="badge badge-teal">{{ format_egp($zone->delivery_fee, false) }}</span>
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 12px 0;">{{ __('rider/dashboard.ask_dispatch') }}</p>
                @endforelse
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('rider/dashboard.recently_delivered') }}</h3>
                        <p>{{ __('rider/dashboard.recently_delivered_note') }}</p>
                    </div>
                </div>
                @forelse($recentCompleted as $order)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <div class="adm-row-title">{{ $order->order_number }}</div>
                            <div class="adm-row-sub">{{ $order->user?->name ?? __('rider/dashboard.customer') }} · {{ $order->deliveryZone?->displayName() ?? __('rider/dashboard.zone') }}</div>
                        </div>
                        <div class="adm-list-row-end">
                            <div class="adm-row-title">{{ format_egp($order->total, false) }}</div>
                            <div class="adm-row-sub">{{ $order->delivered_at?->diffForHumans() }}</div>
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 12px 0;">{{ __('rider/dashboard.completed_empty') }}</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
