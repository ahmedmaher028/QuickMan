@extends('layouts.admin')
@section('title', __('admin/dashboard.title'))
@section('section', __('admin/dashboard.section'))
@section('heading', __('admin/dashboard.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/dashboard.page_heading') }}</h2>
            <p>{{ __('admin/dashboard.page_subtitle') }}</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('admin.orders.export') }}" class="adm-btn adm-btn-light">
                <x-icon name="clipboard" :size="15" /> {{ __('admin/dashboard.export_orders') }}
            </a>
            <a href="{{ route('admin.products.create') }}" class="adm-btn adm-btn-primary">
                <x-icon name="plus" :size="15" /> {{ __('admin/dashboard.new_product') }}
            </a>
        </div>
    </div>

    <div class="adm-grid-4">
        <div class="stat-card stat-card-dark">
            <div class="stat-label">{{ __('admin/dashboard.total_revenue') }}</div>
            <div class="stat-value">{{ format_egp($stats['total_revenue'], false) }}</div>
            <div class="stat-sub">{{ __('admin/dashboard.today_revenue', ['amount' => format_egp($stats['today_revenue'], false)]) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('admin/dashboard.orders') }}</div>
            <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
            <div class="stat-sub">{{ __('admin/dashboard.orders_sub', ['active' => $stats['active_pipeline'], 'aov' => format_egp($stats['avg_order_value'], false)]) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('admin/dashboard.customers') }}</div>
            <div class="stat-value">{{ number_format($stats['customers_count']) }}</div>
            <div class="stat-sub">{{ __('admin/dashboard.customers_sub', ['count' => $stats['quickpass_members']]) }}</div>
        </div>
        <div class="stat-card stat-danger">
            <div class="stat-label">{{ __('admin/dashboard.needs_attention') }}</div>
            <div class="stat-value">{{ number_format($stats['low_stock_count'] + $stats['open_tickets_count']) }}</div>
            <div class="stat-sub">{{ __('admin/dashboard.needs_attention_sub', ['low' => $stats['low_stock_count'], 'tickets' => $stats['open_tickets_count'], 'reviews' => $stats['pending_reviews_count']]) }}</div>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/dashboard.revenue_14') }}</h3>
                    <p>{{ __('admin/dashboard.revenue_14_sub') }}</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/dashboard.view_orders') }}</a>
            </div>

            @php $maxRevenue = max(1, collect($revenueSeries)->max('revenue')); @endphp
            <div class="adm-chart">
                <div class="adm-chart-bars">
                    @foreach($revenueSeries as $point)
                        @php $height = max(4, (int) round(($point['revenue'] / $maxRevenue) * 100)); @endphp
                        <div class="adm-chart-bar-wrap" title="{{ __('admin/dashboard.chart_tooltip', ['label' => $point['label'], 'amount' => format_egp($point['revenue']), 'orders' => $point['orders']]) }}">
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
                    <h3>{{ __('admin/dashboard.pipeline_title') }}</h3>
                    <p>{{ __('admin/dashboard.pipeline_sub') }}</p>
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
                    <h3>{{ __('admin/dashboard.recent_orders') }}</h3>
                    <p>{{ __('admin/dashboard.recent_orders_sub') }}</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/dashboard.all_orders') }}</a>
            </div>

            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr><th>{{ __('admin/dashboard.order') }}</th><th>{{ __('admin/dashboard.customer') }}</th><th>{{ __('admin/dashboard.hub') }}</th><th>{{ __('admin/dashboard.status') }}</th><th>{{ __('admin/dashboard.total') }}</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a></td>
                                <td>{{ $order->user?->name }}</td>
                                <td>{{ $order->deliveryZone?->displayName() }}</td>
                                <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="adm-empty">{{ __('admin/dashboard.no_orders') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/dashboard.low_stock_title') }}</h3>
                    <p>{{ __('admin/dashboard.low_stock_sub') }}</p>
                </div>
            </div>

            @forelse($lowStockProducts as $product)
                <div class="adm-list-row">
                    <div class="adm-list-row-main">
                        <div class="adm-row-title">{{ $product->displayName() }}</div>
                        <div class="adm-list-row-sub">{{ $product->sku }} · {{ $product->category?->displayName() }}</div>
                    </div>
                    <span class="badge badge-rose">{{ __('admin/dashboard.left', ['count' => $product->stock_quantity]) }}</span>
                </div>
            @empty
                <p class="adm-empty" style="padding: 16px 0;">{{ __('admin/dashboard.healthy_inventory') }}</p>
            @endforelse

            <a href="{{ route('admin.products.index', ['stock_state' => 'low']) }}" class="adm-btn adm-btn-light adm-btn-sm adm-btn-block" style="margin-top: 12px;">{{ __('admin/dashboard.review_low_stock') }}</a>
        </section>
    </div>

    <div class="adm-grid-2">
        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/dashboard.top_products') }}</h3>
                    <p>{{ __('admin/dashboard.top_products_sub') }}</p>
                </div>
            </div>

            @forelse($topProducts as $product)
                <div class="adm-list-row">
                    <span class="adm-row-title">{{ \App\Models\Product::translateName($product->product_name) ?? $product->product_name }}</span>
                    <span class="adm-nowrap">{{ __('admin/dashboard.units_sold', ['count' => $product->units_sold]) }} · {{ format_egp($product->revenue, false) }}</span>
                </div>
            @empty
                <p class="adm-empty" style="padding: 16px 0;">{{ __('admin/dashboard.no_sales') }}</p>
            @endforelse
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/dashboard.recent_activity') }}</h3>
                    <p>{{ __('admin/dashboard.recent_activity_sub') }}</p>
                </div>
                <a href="{{ route('admin.audit-logs.index') }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/dashboard.audit_log') }}</a>
            </div>

            @forelse($recentActivity as $log)
                <div class="adm-list-row">
                    <div class="adm-list-row-main">
                        <div class="adm-row-title" style="font-weight: 600;">{{ $log->displayDescription() }}</div>
                        <div class="adm-list-row-sub">{{ $log->user?->name ?? __('admin/dashboard.system') }} · {{ $log->created_at?->diffForHumans() }}</div>
                    </div>
                </div>
            @empty
                <p class="adm-empty" style="padding: 16px 0;">{{ __('admin/dashboard.no_activity') }}</p>
            @endforelse
        </section>
    </div>
@endsection
