@extends('layouts.partner')
@section('title', __('partner/orders/index.title'))
@section('section', __('partner/orders/index.section'))
@section('heading', __('partner/orders/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('partner/orders/index.page_heading') }}</h2>
            <p>{{ __('partner/orders/index.subtitle', ['count' => $orders->total(), 'store' => $store->name]) }}</p>
        </div>
    </div>

    <form method="GET" class="adm-toolbar" style="margin-bottom: 16px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('partner/orders/index.search_placeholder') }}" class="adm-input" aria-label="{{ __('partner/orders/index.search_aria') }}">
        <select name="status" class="adm-select" aria-label="{{ __('partner/orders/index.filter_status_aria') }}">
            <option value="">{{ __('partner/orders/index.all_statuses') }}</option>
            @foreach($statuses as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="adm-btn">{{ __('partner/orders/index.filter') }}</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('partner.orders.index') }}" class="adm-btn adm-btn-ghost">{{ __('partner/orders/index.clear') }}</a>
        @endif
    </form>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>{{ __('partner/orders/index.order') }}</th>
                        <th>{{ __('partner/orders/index.customer') }}</th>
                        <th>{{ __('partner/orders/index.items') }}</th>
                        <th>{{ __('partner/orders/index.zone') }}</th>
                        <th>{{ __('partner/orders/index.status') }}</th>
                        <th>{{ __('partner/orders/index.total') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('partner.orders.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a>
                                <div class="adm-row-sub">{{ $order->created_at?->translatedFormat('M j, g:i A') }}</div>
                            </td>
                            <td>
                                <div>{{ $order->user?->name ?? __('partner/orders/index.guest') }}</div>
                                <div class="adm-row-sub">{{ $order->user?->phone }}</div>
                            </td>
                            <td>{{ $order->items_count }}</td>
                            <td>{{ $order->deliveryZone?->displayName() ?? '—' }}</td>
                            <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                            <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                            <td>
                                <a href="{{ route('partner.orders.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('partner/orders/index.manage') }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="adm-empty">{{ __('partner/orders/index.no_orders') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $orders->links() }}
@endsection
