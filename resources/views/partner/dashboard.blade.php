@extends('layouts.partner')
@section('title', 'Partner Dashboard')
@section('section', 'Overview')
@section('heading', $store->name)

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Welcome back, {{ auth()->user()->name }}</h2>
            <p>Track orders, revenue and catalog health for {{ $store->name }}.</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('partner.products.index') }}" class="adm-btn adm-btn-light">
                <x-icon name="bag" :size="15" /> Manage catalog
            </a>
            <a href="{{ route('partner.orders.index') }}" class="adm-btn adm-btn-primary">
                <x-icon name="clipboard" :size="15" /> View orders
            </a>
        </div>
    </div>

    @if($store->isPending())
        <div class="adm-alert adm-alert-warning" role="status">
            <span>
                <strong>Application under review.</strong>
                Our marketplace team is reviewing {{ $store->name }}. You can explore your dashboard now, and catalog editing unlocks as soon as your store is approved.
            </span>
        </div>
    @elseif($store->isRejected())
        <div class="adm-alert adm-alert-error" role="alert">
            <span>
                <strong>Application not approved.</strong>
                @if($store->rejection_reason)
                    {{ $store->rejection_reason }}
                @else
                    Please contact QuickMan marketplace support for details.
                @endif
            </span>
        </div>
    @elseif($store->isSuspended())
        <div class="adm-alert adm-alert-error" role="alert">
            <span>
                <strong>Storefront suspended.</strong>
                Your store is currently hidden from shoppers. Contact marketplace support to reactivate it.
            </span>
        </div>
    @endif

    <div class="adm-grid-4">
        <div class="stat-card stat-card-dark">
            <div class="stat-label">Total revenue</div>
            <div class="stat-value">{{ format_egp($stats['total_revenue'], false) }}</div>
            <div class="stat-sub">{{ format_egp($stats['today_revenue'], false) }} today</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Orders</div>
            <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
            <div class="stat-sub">{{ number_format($stats['active_pipeline']) }} in progress · AOV {{ format_egp($stats['avg_order_value'], false) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Products</div>
            <div class="stat-value">{{ number_format($stats['products_count']) }}</div>
            <div class="stat-sub">{{ number_format($stats['low_stock_count']) }} low stock · {{ number_format($stats['out_of_stock_count']) }} out</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Subscribers</div>
            <div class="stat-value">{{ number_format($activeSubscriptions) }}</div>
            <div class="stat-sub">Active QuickPass members</div>
        </div>
    </div>

    <div class="adm-grid-main">
        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Revenue · last 10 days</h3>
                        <p>Daily totals excluding cancelled and refunded orders.</p>
                    </div>
                    <span class="badge badge-teal">{{ format_egp(array_sum(array_column($revenueSeries, 'revenue')), false) }}</span>
                </div>

                @php $maxRevenue = max(1, (float) collect($revenueSeries)->max('revenue')); @endphp
                <div class="adm-chart">
                    <div class="adm-chart-bars" style="grid-template-columns: repeat({{ max(1, count($revenueSeries)) }}, minmax(0, 1fr));">
                        @foreach($revenueSeries as $day)
                            <div class="adm-chart-bar-wrap" title="{{ $day['label'] }} · {{ format_egp($day['revenue'], false) }} · {{ $day['orders'] }} orders">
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
                        <h3>Recent orders</h3>
                        <p>Latest orders placed at your store.</p>
                    </div>
                    <a href="{{ route('partner.orders.index') }}" class="adm-btn adm-btn-light adm-btn-sm">All orders</a>
                </div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Zone</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('partner.orders.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a>
                                        <div class="adm-row-sub">{{ $order->created_at?->format('M j, g:i A') }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $order->user?->name ?? 'Guest' }}</div>
                                        <div class="adm-row-sub">{{ $order->user?->phone }}</div>
                                    </td>
                                    <td>{{ $order->deliveryZone?->name ?? '—' }}</td>
                                    <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                    <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                                    <td>
                                        <a href="{{ route('partner.orders.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">Open</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="adm-empty">No orders yet. Your first order will appear here.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="adm-card adm-card-flush">
                <div class="adm-card-head">
                    <div>
                        <h3>Top products</h3>
                        <p>Best sellers by units sold.</p>
                    </div>
                    <a href="{{ route('partner.products.index') }}" class="adm-btn adm-btn-light adm-btn-sm">Catalog</a>
                </div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr><th>Product</th><th>Units sold</th><th>Revenue</th></tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $item)
                                <tr>
                                    <td class="adm-row-title">{{ $item->product_name }}</td>
                                    <td>{{ number_format((int) $item->units_sold) }}</td>
                                    <td><strong>{{ format_egp($item->revenue, false) }}</strong></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="adm-empty">Product sales will show up here.</td></tr>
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
                        <h3>Order pipeline</h3>
                        <p>Orders by current status.</p>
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
                        <h3>Low stock alerts</h3>
                        <p>Restock before customers miss out.</p>
                    </div>
                </div>
                @forelse($lowStockProducts as $product)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <div class="adm-row-title">{{ $product->name }}</div>
                            <div class="adm-row-sub">{{ $product->category?->name ?? 'Uncategorized' }} · {{ $product->sku }}</div>
                        </div>
                        <div class="adm-list-row-end">
                            <span class="badge badge-{{ $product->stock_quantity > 0 ? 'amber' : 'rose' }}">
                                {{ $product->stock_quantity > 0 ? $product->stock_quantity.' left' : 'Out of stock' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 12px 0;">Inventory levels look healthy.</p>
                @endforelse
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Store profile</h3>
                        <p>{{ $store->typeLabel() }} · {{ $store->statusLabel() }}</p>
                    </div>
                    <span class="badge badge-{{ $store->isApproved() ? 'teal' : ($store->isPending() ? 'amber' : 'rose') }}">{{ $store->statusLabel() }}</span>
                </div>
                <div class="adm-dl">
                    <div>
                        <span>Store slug</span>
                        <strong class="adm-code">{{ $store->slug }}</strong>
                    </div>
                    <div>
                        <span>City</span>
                        <strong>{{ $store->city ?: '—' }}</strong>
                    </div>
                    <div>
                        <span>Phone</span>
                        <strong>{{ $store->phone ?: '—' }}</strong>
                    </div>
                    <div>
                        <span>Email</span>
                        <strong>{{ $store->email ?: '—' }}</strong>
                    </div>
                </div>
                @if($store->approved_at)
                    <p class="adm-muted adm-small" style="margin-top: 12px;">Approved {{ $store->approved_at->format('M j, Y') }}.</p>
                @endif
            </section>
        </div>
    </div>
@endsection
