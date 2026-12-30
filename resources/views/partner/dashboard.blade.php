@extends('layouts.partner')
@section('title', __('partner/dashboard.title'))
@section('section', __('partner/dashboard.section'))
@section('heading', $store->name)

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('partner/dashboard.welcome_back', ['name' => auth()->user()->name]) }}</h2>
            <p>{{ __('partner/dashboard.intro', ['store' => $store->name]) }}</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('partner.products.index') }}" class="adm-btn adm-btn-light">
                <x-icon name="bag" :size="15" /> {{ __('partner/dashboard.manage_catalog') }}
            </a>
            <a href="{{ route('partner.orders.index') }}" class="adm-btn adm-btn-primary">
                <x-icon name="clipboard" :size="15" /> {{ __('partner/dashboard.view_orders') }}
            </a>
        </div>
    </div>

    @if($store->isPending())
        <div class="adm-alert adm-alert-warning" role="status">
            <span>
                <strong>{{ __('partner/dashboard.pending_title') }}</strong>
                {{ __('partner/dashboard.pending_body', ['store' => $store->name]) }}
            </span>
        </div>
    @elseif($store->isRejected())
        <div class="adm-alert adm-alert-error" role="alert">
            <span>
                <strong>{{ __('partner/dashboard.rejected_title') }}</strong>
                @if($store->rejection_reason)
                    {{ $store->rejection_reason }}
                @else
                    {{ __('partner/dashboard.rejected_body') }}
                @endif
            </span>
        </div>
    @elseif($store->isSuspended())
        <div class="adm-alert adm-alert-error" role="alert">
            <span>
                <strong>{{ __('partner/dashboard.suspended_title') }}</strong>
                {{ __('partner/dashboard.suspended_body') }}
            </span>
        </div>
    @endif

    <div class="adm-grid-4">
        <div class="stat-card stat-card-dark">
            <div class="stat-label">{{ __('partner/dashboard.total_revenue') }}</div>
            <div class="stat-value">{{ format_egp($stats['total_revenue'], false) }}</div>
            <div class="stat-sub">{{ __('partner/dashboard.today_revenue', ['amount' => format_egp($stats['today_revenue'], false)]) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('partner/dashboard.orders') }}</div>
            <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
            <div class="stat-sub">{{ __('partner/dashboard.orders_sub', ['count' => number_format($stats['active_pipeline']), 'aov' => format_egp($stats['avg_order_value'], false)]) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('partner/dashboard.products') }}</div>
            <div class="stat-value">{{ number_format($stats['products_count']) }}</div>
            <div class="stat-sub">{{ __('partner/dashboard.products_sub', ['low' => number_format($stats['low_stock_count']), 'out' => number_format($stats['out_of_stock_count'])]) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('partner/dashboard.subscribers') }}</div>
            <div class="stat-value">{{ number_format($activeSubscriptions) }}</div>
            <div class="stat-sub">{{ __('partner/dashboard.subscribers_sub') }}</div>
        </div>
    </div>

    <div class="adm-grid-main">
        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/dashboard.revenue_last_10_days') }}</h3>
                        <p>{{ __('partner/dashboard.revenue_series_note') }}</p>
                    </div>
                    <span class="badge badge-teal">{{ format_egp(array_sum(array_column($revenueSeries, 'revenue')), false) }}</span>
                </div>

                @php $maxRevenue = max(1, (float) collect($revenueSeries)->max('revenue')); @endphp
                <div class="adm-chart">
                    <div class="adm-chart-bars" style="grid-template-columns: repeat({{ max(1, count($revenueSeries)) }}, minmax(0, 1fr));">
                        @foreach($revenueSeries as $day)
                            <div class="adm-chart-bar-wrap" title="{{ __('partner/dashboard.chart_bar_title', ['label' => $day['label'], 'amount' => format_egp($day['revenue'], false), 'orders' => $day['orders']]) }}">
                                <div class="adm-chart-bar {{ $day['orders'] === 0 ? 'is-empty' : '' }} {{ $loop->last ? 'is-today' : '' }}" style="--bar-height: {{ max(4, round(($day['revenue'] / $maxRevenue) * 100)) }}%;"></div>
                                <span class="adm-chart-label">{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="adm-card adm-card-flush">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/dashboard.recent_orders') }}</h3>
                        <p>{{ __('partner/dashboard.recent_orders_note') }}</p>
                    </div>
                    <a href="{{ route('partner.orders.index') }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('partner/dashboard.all_orders') }}</a>
                </div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>{{ __('partner/dashboard.order') }}</th>
                                <th>{{ __('partner/dashboard.customer') }}</th>
                                <th>{{ __('partner/dashboard.zone') }}</th>
                                <th>{{ __('partner/dashboard.status') }}</th>
                                <th>{{ __('partner/dashboard.total') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('partner.orders.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a>
                                        <div class="adm-row-sub">{{ $order->created_at?->translatedFormat('M j, g:i A') }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $order->user?->name ?? __('partner/dashboard.guest') }}</div>
                                        <div class="adm-row-sub">{{ $order->user?->phone }}</div>
                                    </td>
                                    <td>{{ $order->deliveryZone?->displayName() ?? '—' }}</td>
                                    <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                    <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                                    <td>
                                        <a href="{{ route('partner.orders.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('partner/dashboard.open') }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="adm-empty">{{ __('partner/dashboard.no_orders') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="adm-card adm-card-flush">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/dashboard.top_products') }}</h3>
                        <p>{{ __('partner/dashboard.top_products_note') }}</p>
                    </div>
                    <a href="{{ route('partner.products.index') }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('partner/dashboard.catalog') }}</a>
                </div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr><th>{{ __('partner/dashboard.product') }}</th><th>{{ __('partner/dashboard.units_sold') }}</th><th>{{ __('partner/dashboard.revenue') }}</th></tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $item)
                                <tr>
                                    <td class="adm-row-title">{{ \App\Models\Product::translateName($item->product_name) ?? $item->product_name }}</td>
                                    <td>{{ number_format((int) $item->units_sold) }}</td>
                                    <td><strong>{{ format_egp($item->revenue, false) }}</strong></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="adm-empty">{{ __('partner/dashboard.no_product_sales') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/dashboard.order_pipeline') }}</h3>
                        <p>{{ __('partner/dashboard.order_pipeline_note') }}</p>
                    </div>
                </div>
                @php $statusTotal = max(1, collect($statusBreakdown)->sum('count')); @endphp
                <div class="adm-status-list">
                    @foreach($statusBreakdown as $row)
                        <div class="adm-status-row">
                            <div class="adm-status-row-head">
                                <span class="badge badge-{{ $row['status']->color() }}">{{ $row['status']->label() }}</span>
                                <strong>{{ number_format($row['count']) }}</strong>
                            </div>
                            <div class="adm-split-bar">
                                <span style="width: {{ round(($row['count'] / $statusTotal) * 100) }}%;"></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/dashboard.low_stock_alerts') }}</h3>
                        <p>{{ __('partner/dashboard.low_stock_note') }}</p>
                    </div>
                </div>
                @forelse($lowStockProducts as $product)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <div class="adm-row-title">{{ $product->displayName() }}</div>
                            <div class="adm-row-sub">{{ $product->category?->displayName() ?? __('partner/dashboard.uncategorized') }} · {{ $product->sku }}</div>
                        </div>
                        <div class="adm-list-row-end">
                            <span class="badge badge-{{ $product->stock_quantity > 0 ? 'amber' : 'rose' }}">
                                {{ $product->stock_quantity > 0 ? __('partner/dashboard.stock_left', ['count' => $product->stock_quantity]) : __('partner/dashboard.out_of_stock') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 12px 0;">{{ __('partner/dashboard.healthy_inventory') }}</p>
                @endforelse
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/dashboard.store_profile') }}</h3>
                        <p>{{ $store->typeLabel() }} · {{ $store->statusLabel() }}</p>
                    </div>
                    <span class="badge badge-{{ $store->isApproved() ? 'teal' : ($store->isPending() ? 'amber' : 'rose') }}">{{ $store->statusLabel() }}</span>
                </div>
                <div class="adm-dl">
                    <div>
                        <span>{{ __('partner/dashboard.store_slug') }}</span>
                        <strong class="adm-code">{{ $store->slug }}</strong>
                    </div>
                    <div>
                        <span>{{ __('partner/dashboard.city') }}</span>
                        <strong>{{ $store->displayCity() ?: '—' }}</strong>
                    </div>
                    <div>
                        <span>{{ __('partner/dashboard.phone') }}</span>
                        <strong>{{ $store->phone ?: '—' }}</strong>
                    </div>
                    <div>
                        <span>{{ __('partner/dashboard.email') }}</span>
                        <strong>{{ $store->email ?: '—' }}</strong>
                    </div>
                </div>
                @if($store->approved_at)
                    <p class="adm-muted adm-small" style="margin-top: 12px;">{{ __('partner/dashboard.approved_on', ['date' => $store->approved_at->translatedFormat('M j, Y')]) }}</p>
                @endif
            </section>
        </div>
    </div>
@endsection
