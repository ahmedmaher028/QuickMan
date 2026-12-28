@extends('layouts.rider')
@section('title', 'My Deliveries')
@section('section', 'Deliveries')
@section('heading', 'My deliveries')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Delivery workload</h2>
            <p>Claim available orders in your zones, then update each step as you ride.</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('rider.dashboard') }}" class="adm-btn adm-btn-light">
                <x-icon name="grid" :size="15" /> Dashboard
            </a>
        </div>
    </div>

    <div class="adm-grid-3">
        <div class="stat-card stat-card-dark">
            <div class="stat-label">Assigned to me</div>
            <div class="stat-value">{{ $assigned->count() }}</div>
            <div class="stat-sub">Active deliveries</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Available</div>
            <div class="stat-value">{{ $available->count() }}</div>
            <div class="stat-sub">In {{ $zones->pluck('name')->implode(', ') ?: 'no zones' }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Completed</div>
            <div class="stat-value">{{ $completed->count() }}</div>
            <div class="stat-sub">Latest deliveries shown below</div>
        </div>
    </div>

    <div class="adm-stack">
        <section class="adm-card adm-card-flush">
            <div class="adm-card-head">
                <div>
                    <h3>Assigned deliveries</h3>
                    <p>Orders you have claimed or been assigned.</p>
                </div>
                <span class="badge badge-{{ $assigned->isNotEmpty() ? 'orange' : 'slate' }}">{{ $assigned->count() }} active</span>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Zone</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assigned as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('rider.deliveries.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a>
                                    <div class="adm-row-sub">{{ $order->created_at?->format('M j, g:i A') }}</div>
                                </td>
                                <td>
                                    <div>{{ $order->user?->name ?? 'Customer' }}</div>
                                    <div class="adm-row-sub">{{ $order->user?->phone }}</div>
                                </td>
                                <td>{{ $order->deliveryZone?->name ?? '—' }}</td>
                                <td>{{ $order->items->sum('quantity') }}</td>
                                <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                                <td><a href="{{ route('rider.deliveries.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">Update</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="adm-empty">No assigned deliveries right now.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card adm-card-flush">
            <div class="adm-card-head">
                <div>
                    <h3>Available deliveries</h3>
                    <p>Packed orders in your assigned zones waiting to be picked up.</p>
                </div>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Zone</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th>Total</th>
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
                                <td>{{ $order->deliveryZone?->name ?? '—' }}</td>
                                <td>{{ $order->items->sum('quantity') }}</td>
                                <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                                <td>
                                    <div class="adm-table-actions">
                                        <a href="{{ route('rider.deliveries.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">Details</a>
                                        <form method="POST" action="{{ route('rider.deliveries.claim', $order) }}">
                                            @csrf
                                            <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">Claim</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="adm-empty">No unassigned deliveries in your zones. Check back after the next packing wave.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card adm-card-flush">
            <div class="adm-card-head">
                <div>
                    <h3>Completed deliveries</h3>
                    <p>Your last 12 delivered orders.</p>
                </div>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Zone</th>
                            <th>Delivered</th>
                            <th>Tip</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($completed as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('rider.deliveries.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a>
                                </td>
                                <td>{{ $order->user?->name ?? 'Customer' }}</td>
                                <td>{{ $order->deliveryZone?->name ?? '—' }}</td>
                                <td>{{ $order->delivered_at?->format('M j, g:i A') ?? '—' }}</td>
                                <td>{{ format_egp($order->tip_amount, false) }}</td>
                                <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="adm-empty">No completed deliveries yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
