@extends('layouts.admin')
@section('title', 'Customers')
@section('section', 'Customers')
@section('heading', 'Customers')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Customers &amp; wallets</h2>
            <p>{{ $customers->total() }} registered customers. QuickPass memberships and wallet balances are managed from each profile.</p>
        </div>
    </div>

    <form method="GET" class="adm-toolbar" style="margin-bottom: 16px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email or phone..." class="adm-input" aria-label="Search customers">
        <select name="status" class="adm-select" aria-label="Filter by status">
            <option value="">All customers</option>
            <option value="quickpass" @selected(request('status') === 'quickpass')>QuickPass members</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
        </select>
        <button type="submit" class="adm-btn">Filter</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.customers.index') }}" class="adm-btn adm-btn-ghost">Clear</a>
        @endif
    </form>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Orders</th>
                        <th>Lifetime spend</th>
                        <th>QuickWallet</th>
                        <th>QuickPass</th>
                        <th>Account</th>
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
                                    {{ $customer->is_quickpass_member ? 'Member' : 'Standard' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $customer->is_active ? 'teal' : 'rose' }}">
                                    {{ $customer->is_active ? 'Active' : 'Suspended' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.customers.show', $customer) }}" class="adm-btn adm-btn-light adm-btn-sm">Profile</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="adm-empty">No customers match these filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $customers->links() }}
@endsection
