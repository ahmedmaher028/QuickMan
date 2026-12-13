@extends('layouts.admin')
@section('title', 'Orders & Dispatch')
@section('heading', 'Orders & Dispatch Console')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Order # or customer..." class="adm-input" style="width:200px;">
            <select name="status" class="adm-select" style="width:165px;">
                <option value="">All Statuses</option>
                @foreach($statuses as $st)
                    <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
                @endforeach
            </select>
            <select name="zone" class="adm-select" style="width:165px;">
                <option value="">All QuickHubs</option>
                @foreach($zones as $z)
                    <option value="{{ $z->id }}" @selected(request('zone') == $z->id)>{{ $z->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="adm-btn">Filter</button>
        </form>
        <a href="{{ route('admin.orders.export') }}" class="adm-btn adm-btn-light">Export CSV</a>
    </div>

    <div class="adm-card adm-table-wrap">
        <table class="adm-table">
            <thead><tr><th>Order #</th><th>Customer</th><th>Hub</th><th>Mode</th><th>Rider</th><th>Status</th><th>Total</th><th></th></tr></thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong><div style="font-size:11.5px;color:#64748B;">{{ $order->created_at?->format('M j, g:i A') }}</div></td>
                        <td>{{ $order->user?->name }}</td>
                        <td>{{ $order->deliveryZone?->name }}</td>
                        <td><span class="badge badge-slate">{{ $order->delivery_type->value === 'quick_now' ? 'QuickNow' : 'QuickDawn' }}</span></td>
                        <td>{{ $order->rider?->name ?? 'Unassigned' }}</td>
                        <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                        <td><strong>{{ format_egp($order->total) }}</strong></td>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">Manage</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
@endsection
