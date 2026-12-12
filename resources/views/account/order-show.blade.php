@extends('layouts.store')
@section('title', 'Order '.$order->order_number.' — QuickMan')

@section('content')
    <div style="padding-top:26px;">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
            <div>
                <a href="{{ route('orders.index') }}" style="font-size:13px;color:var(--qm-muted);">← Back to orders</a>
                <h1 style="font-size:30px;margin-top:4px;">Order {{ $order->order_number }}</h1>
            </div>
            <div style="display:flex;gap:8px;align-items:center;">
                <span class="badge badge-{{ $order->status->color() }}" style="font-size:14px;padding:7px 14px;">{{ $order->status->label() }}</span>
                <form method="POST" action="{{ route('orders.reorder', $order) }}">
                    @csrf
                    <button type="submit" class="btn btn-dark btn-sm">Reorder</button>
                </form>
                @if($order->canBeCancelledByCustomer())
                    <form method="POST" action="{{ route('orders.cancel', $order) }}">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Cancel Order</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="grid-2" style="grid-template-columns:1.35fr 0.75fr;align-items:start;">
            <div class="qm-card">
                <h3 style="margin-bottom:14px;">Items in Basket</h3>
                <table class="qm-table">
                    <thead><tr><th>Item</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td><strong>{{ $item->product_name }}</strong><div style="font-size:12px;color:var(--qm-muted);">{{ $item->unit_label }}</div></td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ format_egp($item->unit_price) }}</td>
                                <td><strong>{{ format_egp($item->line_total) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div style="margin-top:20px;">
                    <h4 style="margin-bottom:10px;">Live Fulfillment Timeline</h4>
                    @foreach($order->statusHistories as $entry)
                        <div style="padding:9px 0;border-bottom:1px solid var(--qm-border);font-size:13.5px;display:flex;justify-content:space-between;">
                            <div>
                                <span class="badge badge-{{ $entry->to_status->color() }}">{{ $entry->to_status->label() }}</span>
                                <span style="margin-left:8px;color:var(--qm-ink-soft);">{{ $entry->note }}</span>
                            </div>
                            <span style="color:var(--qm-muted);font-size:12px;">{{ $entry->created_at?->format('M j, g:i A') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <aside class="qm-card">
                <h3 style="margin-bottom:12px;">Delivery &amp; Payment</h3>
                <p style="font-size:13.5px;margin:0 0 12px;">
                    <strong>Address:</strong> {{ $order->shipping_snapshot['formatted'] ?? 'N/A' }}<br>
                    <strong>Hub:</strong> {{ $order->deliveryZone?->hub_name }}<br>
                    <strong>Mode:</strong> {{ $order->delivery_type->label() }}<br>
                    <strong>Payment:</strong> {{ $order->payment_method->label() }} ({{ $order->payment_status->label() }})<br>
                    @if($order->rider)
                        <strong>Rider:</strong> {{ $order->rider->name }}
                    @endif
                </p>

                <div style="border-top:1px solid var(--qm-border);padding-top:12px;display:flex;flex-direction:column;gap:7px;font-size:14px;">
                    <div style="display:flex;justify-content:space-between;"><span>Subtotal</span><span>{{ format_egp($order->subtotal) }}</span></div>
                    @if($order->discount_amount > 0)
                        <div style="display:flex;justify-content:space-between;color:var(--qm-teal);"><span>Discount</span><span>-{{ format_egp($order->discount_amount) }}</span></div>
                    @endif
                    <div style="display:flex;justify-content:space-between;"><span>Delivery Fee</span><span>{{ format_egp($order->delivery_fee) }}</span></div>
                    @if($order->tip_amount > 0)
                        <div style="display:flex;justify-content:space-between;"><span>Rider Tip</span><span>{{ format_egp($order->tip_amount) }}</span></div>
                    @endif
                    <div style="display:flex;justify-content:space-between;font-size:19px;border-top:1px solid var(--qm-border);padding-top:8px;">
                        <strong>Total</strong><strong>{{ format_egp($order->total) }}</strong>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
