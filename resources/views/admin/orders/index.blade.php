@extends('layouts.admin')
@section('title', __('admin/orders/index.title'))
@section('section', __('admin/orders/index.section'))
@section('heading', __('admin/orders/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/orders/index.page_heading') }}</h2>
            <p>{{ __('admin/orders/index.subtitle', ['count' => $orders->total()]) }}</p>
        </div>
        <div class="adm-toolbar">
            <a href="{{ route('admin.orders.export') }}" class="adm-btn adm-btn-light">
                <x-icon name="clipboard" :size="15" /> {{ __('admin/orders/index.export') }}
            </a>
        </div>
    </div>

    <form method="GET" class="adm-toolbar" style="margin-bottom: 16px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('admin/orders/index.search_placeholder') }}" class="adm-input" aria-label="{{ __('admin/orders/index.search_aria') }}">
        <select name="status" class="adm-select" aria-label="{{ __('admin/orders/index.filter_status_aria') }}">
            <option value="">{{ __('admin/orders/index.all_statuses') }}</option>
            @foreach($statuses as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <select name="zone" class="adm-select" aria-label="{{ __('admin/orders/index.filter_hub_aria') }}">
            <option value="">{{ __('admin/orders/index.all_hubs') }}</option>
            @foreach($zones as $zone)
                <option value="{{ $zone->id }}" @selected((string) request('zone') === (string) $zone->id)>{{ $zone->displayName() }}</option>
            @endforeach
        </select>
        <select name="delivery_type" class="adm-select" aria-label="{{ __('admin/orders/index.filter_delivery_aria') }}">
            <option value="">{{ __('admin/orders/index.all_delivery_modes') }}</option>
            @foreach(\App\Enums\DeliveryType::cases() as $type)
                <option value="{{ $type->value }}" @selected(request('delivery_type') === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </select>
        <select name="payment_status" class="adm-select" aria-label="{{ __('admin/orders/index.filter_payment_aria') }}">
            <option value="">{{ __('admin/orders/index.any_payment') }}</option>
            @foreach(\App\Enums\PaymentStatus::cases() as $paymentStatus)
                <option value="{{ $paymentStatus->value }}" @selected(request('payment_status') === $paymentStatus->value)>{{ $paymentStatus->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="adm-btn">{{ __('admin/orders/index.filter') }}</button>
        @if(request()->hasAny(['search', 'status', 'zone', 'delivery_type', 'payment_status']))
            <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-ghost">{{ __('admin/orders/index.clear') }}</a>
        @endif
    </form>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>{{ __('admin/orders/index.order') }}</th>
                        <th>{{ __('admin/orders/index.customer') }}</th>
                        <th>{{ __('admin/orders/index.hub') }}</th>
                        <th>{{ __('admin/orders/index.mode') }}</th>
                        <th>{{ __('admin/orders/index.payment') }}</th>
                        <th>{{ __('admin/orders/index.rider') }}</th>
                        <th>{{ __('admin/orders/index.status') }}</th>
                        <th>{{ __('admin/orders/index.total') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">{{ $order->order_number }}</a>
                                <div class="adm-row-sub">{{ $order->created_at?->translatedFormat('M j, g:i A') }}</div>
                            </td>
                            <td>
                                <div>{{ $order->user?->name ?? __('admin/orders/index.guest') }}</div>
                                <div class="adm-row-sub">{{ $order->user?->phone }}</div>
                            </td>
                            <td>{{ $order->deliveryZone?->displayName() ?? '—' }}</td>
                            <td>
                                <span class="badge badge-{{ $order->delivery_type->value === 'quick_now' ? 'orange' : 'sky' }}">
                                    {{ $order->delivery_type->value === 'quick_now' ? __('admin/orders/index.quick_now') : __('admin/orders/index.quick_dawn') }}
                                </span>
                            </td>
                            <td>
                                <div>{{ $order->payment_method->label() }}</div>
                                <div class="adm-row-sub">
                                    <span class="badge badge-{{ $order->payment_status->color() }}">{{ $order->payment_status->label() }}</span>
                                </div>
                            </td>
                            <td>{{ $order->rider?->name ?? __('admin/orders/index.unassigned') }}</td>
                            <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                            <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/orders/index.manage') }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="adm-empty">{{ __('admin/orders/index.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $orders->links() }}
@endsection
