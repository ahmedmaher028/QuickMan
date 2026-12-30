@extends('layouts.admin')
@section('title', __('admin/customers/index.title'))
@section('section', __('admin/customers/index.section'))
@section('heading', __('admin/customers/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/customers/index.page_heading') }}</h2>
            <p>{{ __('admin/customers/index.subtitle', ['count' => $customers->total()]) }}</p>
        </div>
    </div>

    <form method="GET" class="adm-toolbar" style="margin-bottom: 16px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('admin/customers/index.search_placeholder') }}" class="adm-input" aria-label="{{ __('admin/customers/index.search_aria') }}">
        <select name="status" class="adm-select" aria-label="{{ __('admin/customers/index.filter_status_aria') }}">
            <option value="">{{ __('admin/customers/index.all_customers') }}</option>
            <option value="quickpass" @selected(request('status') === 'quickpass')>{{ __('admin/customers/index.quickpass_members') }}</option>
            <option value="active" @selected(request('status') === 'active')>{{ __('admin/customers/index.active') }}</option>
            <option value="suspended" @selected(request('status') === 'suspended')>{{ __('admin/customers/index.suspended') }}</option>
        </select>
        <button type="submit" class="adm-btn">{{ __('admin/customers/index.filter') }}</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.customers.index') }}" class="adm-btn adm-btn-ghost">{{ __('admin/customers/index.clear') }}</a>
        @endif
    </form>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>{{ __('admin/customers/index.customer') }}</th>
                        <th>{{ __('admin/customers/index.phone') }}</th>
                        <th>{{ __('admin/customers/index.orders') }}</th>
                        <th>{{ __('admin/customers/index.lifetime_spend') }}</th>
                        <th>{{ __('admin/customers/index.quickwallet') }}</th>
                        <th>{{ __('admin/customers/index.quickpass') }}</th>
                        <th>{{ __('admin/customers/index.account') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>
                                <div class="adm-row-title">{{ $customer->name }}</div>
                                <div class="adm-row-sub">{{ $customer->email }}</div>
                            </td>
                            <td>{{ $customer->phone ?: '—' }}</td>
                            <td>{{ $customer->orders_count }}</td>
                            <td>{{ format_egp($customer->lifetime_spend ?? 0, false) }}</td>
                            <td><strong>{{ format_egp($customer->wallet_balance, false) }}</strong></td>
                            <td>
                                <span class="badge badge-{{ $customer->is_quickpass_member ? 'teal' : 'slate' }}">
                                    {{ $customer->is_quickpass_member ? __('admin/customers/index.member') : __('admin/customers/index.standard') }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $customer->is_active ? 'teal' : 'rose' }}">
                                    {{ $customer->is_active ? __('admin/customers/index.active') : __('admin/customers/index.suspended') }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.customers.show', $customer) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/customers/index.profile') }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="adm-empty">{{ __('admin/customers/index.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $customers->links() }}
@endsection
