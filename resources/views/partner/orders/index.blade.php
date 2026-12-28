@extends('layouts.partner')
@section('title', 'Orders')
@section('section', 'Orders')
@section('heading', 'Orders')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Store orders</h2>
            <p>{{ $orders->total() }} orders for {{ $store->name }}. Update status as you prepare and hand off deliveries.</p>
        </div>
    </div>

    <form method="GET" class="adm-toolbar" style="margin-bottom: 16px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Order #, customer name or phone..." class="adm-input" aria-label="Search orders">
        <select name="status" class="adm-select" aria-label="Filter by status">
            <option value="">All statuses</option>
            @foreach($statuses as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="adm-btn">Filter</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('partner.orders.index') }}" class="adm-btn adm-btn-ghost">Clear</a>
        @endif
    </form>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Zone</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('partner.orders.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a>
                                <div class="adm-row-sub">{{ $order->created_at?->format('M j, g:i A') }}</div>
                            </td>
                            <td>
                                <div>{{ $order->user?->name ?? 'Guest' }}</div>
                                <div class="adm-row-sub">{{ $order->user?->phone }}</div>
                            </td>
                            <td>{{ $order->items_count }}</td>
                            <td>{{ $order->deliveryZone?->name ?? '—' }}</td>
                            <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                            <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                            <td>
                                <a href="{{ route('partner.orders.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">Manage</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="adm-empty">No orders match these filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $orders->links() }}
@endsection
