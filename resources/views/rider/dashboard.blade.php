@extends('layouts.rider')
@section('title', 'Rider Dashboard')
@section('section', 'Overview')
@section('heading', 'Dashboard')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Hey {{ $rider->name }}, ready to ride?</h2>
            <p>Your assigned zones and today's delivery workload at a glance.</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('rider.deliveries.index') }}" class="adm-btn adm-btn-primary">
                <x-icon name="truck" :size="15" /> All deliveries
            </a>
        </div>
    </div>

    @if($zones->isEmpty())
        <div class="adm-alert adm-alert-warning" role="status">
            <span>
                <strong>No delivery zones assigned yet.</strong>
                QuickMan operations needs to assign your coverage areas before you can see available deliveries. Contact the dispatch team to get set up.
            </span>
        </div>
    @endif

    <div class="adm-grid-4">
        <div class="stat-card stat-card-dark">
            <div class="stat-label">Active deliveries</div>
            <div class="stat-value">{{ $activeDeliveries->count() }}</div>
            <div class="stat-sub">Assigned to you right now</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Available nearby</div>
            <div class="stat-value">{{ $availableDeliveries->count() }}</div>
            <div class="stat-sub">Waiting in your zones</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Delivered today</div>
            <div class="stat-value">{{ $completedToday }}</div>
            <div class="stat-sub">{{ number_format($completedTotal) }} completed all-time</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Tips earned</div>
            <div class="stat-value">{{ format_egp($tipsEarned, false) }}</div>
            <div class="stat-sub">Across completed deliveries</div>
        </div>
    </div>

    <div class="adm-grid-main">
        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Active deliveries</h3>
                        <p>Orders currently under your care.</p>
                    </div>
                    <a href="{{ route('rider.deliveries.index') }}" class="adm-btn adm-btn-light adm-btn-sm">Manage all</a>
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
                                    {{ $order->user?->name ?? 'Customer' }}
                                    @if($order->user?->phone)
                                        · {{ $order->user->phone }}
                                    @endif
                                </div>
                                <div class="adm-row-sub" style="margin-top: 3px;">
                                    <x-icon name="map-pin" :size="12" />
                                    {{ $order->deliveryZone?->name ?? 'Zone' }} · {{ $order->items->sum('quantity') }} {{ Str::plural('item', $order->items->sum('quantity')) }}
                                    · {{ format_egp($order->total, false) }}
                                    @if($order->tip_amount > 0)
                                        · tip {{ format_egp($order->tip_amount, false) }}
                                    @endif
                                </div>
                            </div>
                            <span class="adm-btn adm-btn-light adm-btn-sm">Open</span>
                        </a>
                    @empty
                        <p class="adm-empty" style="padding: 20px 0;">No active deliveries assigned. Claim one from the available list below.</p>
                    @endforelse
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Available in your zones</h3>
                        <p>Packed and ready for a rider to claim.</p>
                    </div>
                    <span class="badge badge-{{ $availableDeliveries->isNotEmpty() ? 'orange' : 'slate' }}">{{ $availableDeliveries->count() }} open</span>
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
                                    {{ $order->deliveryZone?->name ?? 'Zone' }}
                                    @if($order->deliveryZone?->hub_name)
                                        · {{ $order->deliveryZone->hub_name }}
                                    @endif
                                    · {{ $order->items->sum('quantity') }} {{ Str::plural('item', $order->items->sum('quantity')) }}
                                    · {{ format_egp($order->total, false) }}
                                </div>
                            </div>
                            <div class="adm-table-actions">
                                <a href="{{ route('rider.deliveries.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">Details</a>
                                <form method="POST" action="{{ route('rider.deliveries.claim', $order) }}">
                                    @csrf
                                    <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">Claim</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="adm-empty" style="padding: 20px 0;">Nothing waiting in your zones right now.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>My delivery zones</h3>
                        <p>Orders in these zones are routed to you.</p>
                    </div>
                </div>
                @forelse($zones as $zone)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <div class="adm-row-title">{{ $zone->name }}</div>
                            <div class="adm-row-sub">{{ $zone->city }} · {{ $zone->hub_name }} · {{ $zone->eta_label }}</div>
                        </div>
                        <div class="adm-list-row-end">
                            <span class="badge badge-teal">{{ format_egp($zone->delivery_fee, false) }}</span>
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 12px 0;">Ask dispatch to assign your zones.</p>
                @endforelse
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Recently delivered</h3>
                        <p>Your latest completed orders.</p>
                    </div>
                </div>
                @forelse($recentCompleted as $order)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <div class="adm-row-title">{{ $order->order_number }}</div>
                            <div class="adm-row-sub">{{ $order->user?->name ?? 'Customer' }} · {{ $order->deliveryZone?->name ?? 'Zone' }}</div>
                        </div>
                        <div class="adm-list-row-end">
                            <div class="adm-row-title">{{ format_egp($order->total, false) }}</div>
                            <div class="adm-row-sub">{{ $order->delivered_at?->diffForHumans() }}</div>
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 12px 0;">Completed deliveries will show up here.</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
