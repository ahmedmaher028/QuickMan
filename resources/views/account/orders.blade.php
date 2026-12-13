@extends('layouts.store')
@section('title', 'My Orders — QuickMan')

@section('content')
    <div style="padding-top:26px;">
        <h1 style="font-size:30px;margin-bottom:18px;">My Orders</h1>

        <div class="qm-card table-wrap">
            <table class="qm-table">
                <thead>
                    <tr><th>Order #</th><th>Placed</th><th>Hub</th><th>Status</th><th>Total</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><a href="{{ route('orders.show', $order) }}" style="font-weight:800;color:var(--qm-accent);">{{ $order->order_number }}</a></td>
                            <td>{{ $order->created_at?->format('M j, Y · g:i A') }}</td>
                            <td>{{ $order->deliveryZone?->name }}</td>
                            <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                            <td><strong>{{ format_egp($order->total) }}</strong></td>
                            <td style="display:flex;gap:6px;">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline btn-sm">Track</a>
                                <form method="POST" action="{{ route('orders.reorder', $order) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-dark btn-sm">Reorder</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:var(--qm-muted);padding:32px;">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </div>
@endsection
