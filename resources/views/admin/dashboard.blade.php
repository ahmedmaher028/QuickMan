@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Operations Overview')

@section('content')
    <div class="adm-grid-4">
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value">{{ format_egp($stats['total_revenue'], false) }}</div>
            <div class="stat-sub">Today: {{ format_egp($stats['today_revenue'], false) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Orders Pipeline</div>
            <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
            <div class="stat-sub">{{ $stats['active_pipeline'] }} active · AOV {{ format_egp($stats['avg_order_value'], false) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Customers &amp; QuickPass</div>
            <div class="stat-value">{{ number_format($stats['customers_count']) }}</div>
            <div class="stat-sub">{{ $stats['quickpass_members'] }} QuickPass members</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Attention Needed</div>
            <div class="stat-value" style="color:#E11D48;">{{ $stats['low_stock_count'] + $stats['open_tickets_count'] }}</div>
            <div class="stat-sub" style="color:#64748B;">{{ $stats['low_stock_count'] }} low stock · {{ $stats['open_tickets_count'] }} open tickets</div>
        </div>
    </div>

    <div class="adm-grid-main">
        <div class="adm-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
                <h3>14-Day Revenue Pulse</h3>
                <a href="{{ route('admin.orders.export') }}" class="adm-btn adm-btn-light adm-btn-sm">Export Orders CSV</a>
            </div>
            @php
                $maxRev = max(1, collect($revenueSeries)->max('revenue'));
            @endphp
            <div style="display:grid;grid-template-columns:repeat(14,1fr);gap:8px;align-items:end;height:180px;padding-top:14px;">
                @foreach($revenueSeries as $point)
                    @php
                        $pct = max(6, (int) round(($point['revenue'] / $maxRev) * 100));
                    @endphp
                    <div style="display:flex;flex-direction:column;align-items:center;gap:6px;height:100%;justify-content:flex-end;" title="{{ $point['label'] }}: {{ format_egp($point['revenue']) }} ({{ $point['orders'] }} orders)">
                        <div style="width:100%;height:{{ $pct }}%;background:{{ $loop->last ? '#FF6B2B' : '#0F172A' }};border-radius:6px 6px 2px 2px;opacity:{{ $point['revenue'] > 0 ? '1' : '0.18' }};"></div>
                        <span style="font-size:10px;color:#64748B;white-space:nowrap;">{{ substr($point['label'], -2) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="adm-card">
            <h3 style="margin-bottom:14px;">Order Pipeline Breakdown</h3>
            @foreach($statusBreakdown as $row)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #F1F5F9;">
                    <span class="badge badge-{{ $row['status']->color() }}">{{ $row['status']->label() }}</span>
                    <strong>{{ $row['count'] }}</strong>
                </div>
            @endforeach
        </div>
    </div>

    <div class="adm-grid-main">
        <div class="adm-card adm-table-wrap">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <h3>Recent Orders</h3>
                <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-light adm-btn-sm">Manage All →</a>
            </div>
            <table class="adm-table">
                <thead><tr><th>Order</th><th>Customer</th><th>Hub</th><th>Status</th><th>Total</th></tr></thead>
                <tbody>
                    @foreach($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" style="font-weight:700;color:#FF6B2B;">{{ $order->order_number }}</a></td>
                            <td>{{ $order->user?->name }}</td>
                            <td>{{ $order->deliveryZone?->name }}</td>
                            <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                            <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="adm-card">
            <h3 style="margin-bottom:12px;">Low Stock Alerts</h3>
            @forelse($lowStockProducts as $p)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid #F1F5F9;">
                    <div>
                        <strong style="font-size:13px;">{{ $p->name }}</strong>
                        <div style="font-size:11.5px;color:#64748B;">{{ $p->sku }} · {{ $p->category?->name }}</div>
                    </div>
                    <span class="badge badge-rose">{{ $p->stock_quantity }} left</span>
                </div>
            @empty
                <p style="color:#64748B;">All SKUs are healthy.</p>
            @endforelse
            <a href="{{ route('admin.products.index', ['stock_state' => 'low']) }}" class="adm-btn adm-btn-light adm-btn-sm" style="margin-top:12px;width:100%;justify-content:center;">Inspect Low Stock</a>
        </div>
    </div>

    <div class="adm-grid-2">
        <div class="adm-card">
            <h3 style="margin-bottom:12px;">Top Moving Products</h3>
            @foreach($topProducts as $tp)
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #F1F5F9;">
                    <span>{{ $tp->product_name }}</span>
                    <strong>{{ $tp->units_sold }} units · {{ format_egp($tp->revenue, false) }}</strong>
                </div>
            @endforeach
        </div>
        <div class="adm-card">
            <h3 style="margin-bottom:12px;">Recent Audit Activity</h3>
            @foreach($recentActivity as $log)
                <div style="padding:8px 0;border-bottom:1px solid #F1F5F9;font-size:13px;">
                    <strong>{{ $log->description }}</strong>
                    <div style="font-size:11.5px;color:#64748B;">{{ $log->user?->name ?? 'System' }} · {{ $log->created_at?->diffForHumans() }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
