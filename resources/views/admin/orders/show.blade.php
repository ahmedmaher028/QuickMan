@extends('layouts.admin')
@section('title', 'Order '.$order->order_number)
@section('heading', 'Order '.$order->order_number)

@section('content')
    <div class="adm-grid-main">
        <div class="adm-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <h3>Line Items</h3>
                <span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span>
            </div>
            <table class="adm-table">
                <thead><tr><th>Product</th><th>Qty</th><th>Unit</th><th>Total</th></tr></thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td><strong>{{ $item->product_name }}</strong><div style="font-size:11.5px;color:#64748B;">{{ $item->product_sku }}</div></td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ format_egp($item->unit_price) }}</td>
                            <td><strong>{{ format_egp($item->line_total) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="text-align:right;margin-top:14px;font-size:18px;"><strong>Grand Total: {{ format_egp($order->total) }}</strong></div>

            <h4 style="margin:22px 0 10px;">Audit Timeline</h4>
            @foreach($order->statusHistories as $h)
                <div style="padding:8px 0;border-bottom:1px solid #F1F5F9;font-size:13px;">
                    <span class="badge badge-{{ $h->to_status->color() }}">{{ $h->to_status->label() }}</span>
                    <span style="margin-left:8px;">{{ $h->note }}</span>
                    <span style="float:right;color:#64748B;font-size:11.5px;">{{ $h->created_at?->format('M j, g:i A') }}</span>
                </div>
            @endforeach
        </div>

        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="adm-card">
                <h3 style="margin-bottom:12px;">Transition Status</h3>
                @php $allowed = $order->status->allowedTransitions(); @endphp
                @if(empty($allowed))
                    <p style="color:#64748B;">Order is in a terminal state ({{ $order->status->label() }}).</p>
                @else
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf
                        <div class="adm-field">
                            <label class="adm-label">Next Valid State</label>
                            <select name="status" class="adm-select">
                                @foreach($allowed as $next)
                                    <option value="{{ $next->value }}">{{ $next->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="adm-field"><input type="text" name="note" placeholder="Optional note..." class="adm-input"></div>
                        <button type="submit" class="adm-btn adm-btn-primary">Update Status</button>
                    </form>
                @endif
            </div>

            <div class="adm-card">
                <h3 style="margin-bottom:12px;">Assign QuickMan Rider</h3>
                <form method="POST" action="{{ route('admin.orders.rider', $order) }}">
                    @csrf
                    <div class="adm-field">
                        <select name="rider_id" class="adm-select">
                            @foreach($riders as $rider)
                                <option value="{{ $rider->id }}" @selected($order->rider_id === $rider->id)>{{ $rider->name }} ({{ $rider->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="adm-btn adm-btn-teal">Assign Rider</button>
                </form>
            </div>

            <div class="adm-card">
                <h3 style="margin-bottom:8px;">Customer &amp; Delivery</h3>
                <p style="margin:0;font-size:13.5px;color:#334155;">
                    <strong>{{ $order->user?->name }}</strong><br>
                    {{ $order->user?->email }}<br>
                    {{ $order->shipping_snapshot['formatted'] ?? 'N/A' }}
                </p>
            </div>
        </div>
    </div>
@endsection
