@extends('layouts.admin')
@section('title', 'Dashboard')
@section('section', 'Overview')
@section('heading', 'Dashboard')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Store overview</h2>
            <p>Sales, fulfillment and catalog health at a glance.</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('admin.orders.export') }}" class="adm-btn adm-btn-light">
                <x-icon name="clipboard" :size="15" /> Export orders CSV
            </a>
            <a href="{{ route('admin.products.create') }}" class="adm-btn adm-btn-primary">
                <x-icon name="plus" :size="15" /> New product
            </a>
        </div>
    </div>

    <div class="adm-grid-4">
        <div class="stat-card stat-card-dark">
            <div class="stat-label">Total revenue</div>
            <div class="stat-value">{{ format_egp($stats['total_revenue'], false) }}</div>
            <div class="stat-sub">Today: {{ format_egp($stats['today_revenue'], false) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Orders</div>
            <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
            <div class="stat-sub">{{ $stats['active_pipeline'] }} active · AOV {{ format_egp($stats['avg_order_value'], false) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Customers</div>
            <div class="stat-value">{{ number_format($stats['customers_count']) }}</div>
            <div class="stat-sub">{{ $stats['quickpass_members'] }} QuickPass members</div>
        </div>
        <div class="stat-card stat-danger">
            <div class="stat-label">Needs attention</div>
            <div class="stat-value">{{ number_format($stats['low_stock_count'] + $stats['open_tickets_count']) }}</div>
            <div class="stat-sub">{{ $stats['low_stock_count'] }} low stock · {{ $stats['open_tickets_count'] }} open tickets · {{ $stats['pending_reviews_count'] }} reviews pending</div>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Revenue, last 14 days</h3>
                    <p>Confirmed, preparing, delivered and in-transit orders.</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-light adm-btn-sm">View orders</a>
            </div>

            @php $maxRevenue = max(1, collect($revenueSeries)->max('revenue')); @endphp
            <div class="adm-chart">
                <div class="adm-chart-bars">
                    @foreach($revenueSeries as $point)
                        @php $height = max(4, (int) round(($point['revenue'] / $maxRevenue) * 100)); @endphp
                        <div class="adm-chart-bar-wrap" title="{{ $point['label'] }}: {{ format_egp($point['revenue']) }} ({{ $point['orders'] }} orders)">
                            <div class="adm-chart-bar {{ $loop->last ? 'is-today' : '' }} {{ $point['revenue'] <= 0 ? 'is-empty' : '' }}" style="--bar-height: {{ $height }}%; height: {{ $height }}%;"></div>
                            <span class="adm-chart-label">{{ \Illuminate\Support\Str::afterLast($point['label'], ' ') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Order pipeline</h3>
                    <p>Current orders by status.</p>
                </div>
            </div>

            @php $pipelineTotal = max(1, collect($statusBreakdown)->sum('count')); @endphp
            @foreach($statusBreakdown as $row)
                @php $share = (int) round(($row['count'] / $pipelineTotal) * 100); @endphp
                <div style="padding: 8px 0;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                        <span class="badge badge-{{ $row['status']->color() }}">{{ $row['status']->label() }}</span>
                        <strong style="font-size: 13px;">{{ $row['count'] }}</strong>
                    </div>
                    <div class="adm-split-bar"><span style="width: {{ $share }}%;"></span></div>
                </div>
            @endforeach
        </section>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-card-head">
                <div>
                    <h3>Recent orders</h3>
                    <p>Latest activity across all hubs.</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-light adm-btn-sm">All orders</a>
            </div>

            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr><th>Order</th><th>Customer</th><th>Hub</th><th>Status</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a></td>
                                <td>{{ $order->user?->name }}</td>
                                <td>{{ $order->deliveryZone?->name }}</td>
                                <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="adm-empty">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Low stock alerts</h3>
                    <p>Items at or below their threshold.</p>
                </div>
            </div>

            @forelse($lowStockProducts as $product)
                <div class="adm-list-row">
                    <div class="adm-list-row-main">
                        <div class="adm-row-title">{{ $product->name }}</div>
                        <div class="adm-list-row-sub">{{ $product->sku }} · {{ $product->category?->name }}</div>
                    </div>
                    <span class="badge badge-rose">{{ $product->stock_quantity }} left</span>
                </div>
            @empty
                <p class="adm-empty" style="padding: 16px 0;">All products are above their stock threshold.</p>
            @endforelse

            <a href="{{ route('admin.products.index', ['stock_state' => 'low']) }}" class="adm-btn adm-btn-light adm-btn-sm adm-btn-block" style="margin-top: 12px;">Review low stock</a>
        </section>
    </div>

    <div class="adm-grid-2">
        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Top selling products</h3>
                    <p>By units sold across all orders.</p>
                </div>
            </div>

            @forelse($topProducts as $product)
                <div class="adm-list-row">
                    <span class="adm-row-title">{{ $product->product_name }}</span>
                    <span class="adm-nowrap"><strong>{{ $product->units_sold }}</strong> units · {{ format_egp($product->revenue, false) }}</span>
                </div>
            @empty
                <p class="adm-empty" style="padding: 16px 0;">No sales data yet.</p>
            @endforelse
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Recent activity</h3>
                    <p>Latest admin and system actions.</p>
                </div>
                <a href="{{ route('admin.audit-logs.index') }}" class="adm-btn adm-btn-light adm-btn-sm">Audit log</a>
            </div>

            @forelse($recentActivity as $log)
                <div class="adm-list-row">
                    <div class="adm-list-row-main">
                        <div class="adm-row-title" style="font-weight: 600;">{{ $log->description }}</div>
                        <div class="adm-list-row-sub">{{ $log->user?->name ?? 'System' }} · {{ $log->created_at?->diffForHumans() }}</div>
                    </div>
                </div>
            @empty
                <p class="adm-empty" style="padding: 16px 0;">No activity recorded yet.</p>
            @endforelse
        </section>
    </div>
@endsection
