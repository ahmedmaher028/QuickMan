@extends('layouts.store')
@section('title', __('account/orders.title'))

@section('content')
    <nav class="breadcrumbs" aria-label="{{ __('account/orders.breadcrumb_aria') }}">
        <a href="{{ route('account.index') }}">{{ __('account/orders.account') }}</a>
        <span class="sep">/</span>
        <strong>{{ __('account/orders.orders') }}</strong>
    </nav>

    <div class="page-head">
        <div>
            <h1>{{ __('account/orders.heading') }}</h1>
            <p>{{ __('account/orders.subtitle') }}</p>
        </div>
        <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">{{ __('account/orders.continue_shopping') }}</a>
    </div>

    @if($orders->isEmpty())
        <div class="panel empty-state">
            <div class="empty-icon"><x-icon name="package" :size="28" /></div>
            <h2>{{ __('account/orders.empty_title') }}</h2>
            <p>{{ __('account/orders.empty_text') }}</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">{{ __('account/orders.start_shopping') }}</a>
        </div>
    @else
        <div class="panel table-card table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('account/orders.order') }}</th>
                        <th>{{ __('account/orders.placed') }}</th>
                        <th>{{ __('account/orders.delivery_area') }}</th>
                        <th>{{ __('account/orders.status') }}</th>
                        <th>{{ __('account/orders.total') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><a href="{{ route('orders.show', $order) }}" style="font-weight: 750; color: var(--qm-green-dark);">{{ $order->order_number }}</a></td>
                            <td>{{ $order->created_at?->translatedFormat('M j, Y · g:i A') }}</td>
                            <td>{{ $order->deliveryZone?->displayName() }}</td>
                            <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                            <td><strong>{{ format_egp($order->total) }}</strong></td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline btn-sm">{{ __('account/orders.details') }}</a>
                                    <form method="POST" action="{{ route('orders.reorder', $order) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-dark btn-sm">{{ __('account/orders.reorder') }}</button>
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
