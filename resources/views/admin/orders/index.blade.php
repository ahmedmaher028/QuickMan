@extends('layouts.admin')
@section('title', 'Orders & Dispatch')
@section('section', 'Operations')
@section('heading', 'Orders &amp; dispatch')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Orders</h2>
            <p>{{ $orders->total() }} orders across all hubs. Filter by status, hub or delivery type.</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('admin.orders.export') }}" class="adm-btn adm-btn-light">
                <x-icon name="clipboard" :size="15" /> Export CSV
            </a>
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
        <select name="zone" class="adm-select" aria-label="Filter by hub">
            <option value="">All hubs</option>
            @foreach($zones as $zone)
                <option value="{{ $zone->id }}" @selected((string) request('zone') === (string) $zone->id)>{{ $zone->name }}</option>
            @endforeach
        </select>
        <select name="delivery_type" class="adm-select" aria-label="Filter by delivery type">
            <option value="">All delivery modes</option>
            @foreach(\App\Enums\DeliveryType::cases() as $type)
                <option value="{{ $type->value }}" @selected(request('delivery_type') === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </select>
        <select name="payment_status" class="adm-select" aria-label="Filter by payment status">
            <option value="">Any payment status</option>
            @foreach(\App\Enums\PaymentStatus::cases() as $paymentStatus)
                <option value="{{ $paymentStatus->value }}" @selected(request('payment_status') === $paymentStatus->value)>{{ $paymentStatus->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="adm-btn">Filter</button>
        @if(request()->hasAny(['search', 'status', 'zone', 'delivery_type', 'payment_status']))
            <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-ghost">Clear</a>
        @endif
    </form>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Hub</th>
                        <th>Mode</th>
                        <th>Payment</th>
                        <th>Rider</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a>
                                <div class="adm-row-sub">{{ $order->created_at?->format('M j, g:i A') }}</div>
                            </td>
                            <td>
                                <div>{{ $order->user?->name ?? 'Guest' }}</div>
                                <div class="adm-row-sub">{{ $order->user?->phone }}</div>
                            </td>
                            <td>{{ $order->deliveryZone?->name ?? '—' }}</td>
                            <td>
                                <span class="badge badge-{{ $order->delivery_type->value === 'quick_now' ? 'orange' : 'sky' }}">
                                    {{ $order->delivery_type->value === 'quick_now' ? 'QuickNow' : 'QuickDawn' }}
                                </span>
                            </td>
                            <td>
                                <div>{{ $order->payment_method->label() }}</div>
                                <div class="adm-row-sub">
                                    <span class="badge badge-{{ $order->payment_status->color() }}">{{ $order->payment_status->label() }}</span>
                                </div>
                            </td>
                            <td>{{ $order->rider?->name ?? 'Unassigned' }}</td>
                            <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                            <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">Manage</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="adm-empty">No orders match these filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $orders->links() }}
@endsection
