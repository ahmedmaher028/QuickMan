@extends('layouts.store')
@section('title', 'My Orders — QuickMan')

@section('content')
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('account.index') }}">Account</a>
        <span class="sep">/</span>
        <strong>Orders</strong>
    </nav>

    <div class="page-head">
        <div>
            <h1>My orders</h1>
            <p>Track current deliveries and reorder past baskets.</p>
        </div>
        <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">Continue shopping</a>
    </div>

    @if($orders->isEmpty())
        <div class="panel empty-state">
            <div class="empty-icon"><x-icon name="package" :size="28" /></div>
            <h2>No orders yet</h2>
            <p>When you place an order it will show up here with live status updates.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Start shopping</a>
        </div>
    @else
        <div class="panel table-card table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Placed</th>
                        <th>Delivery area</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><a href="{{ route('orders.show', $order) }}" style="font-weight: 750; color: var(--qm-green-dark);">{{ $order->order_number }}</a></td>
                            <td>{{ $order->created_at?->format('M j, Y · g:i A') }}</td>
                            <td>{{ $order->deliveryZone?->name }}</td>
                            <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                            <td><strong>{{ format_egp($order->total) }}</strong></td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline btn-sm">Details</a>
                                    <form method="POST" action="{{ route('orders.reorder', $order) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-dark btn-sm">Reorder</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    @endif
@endsection
