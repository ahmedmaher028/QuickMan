@extends('layouts.admin')
@section('title', 'Customers & Wallets')
@section('heading', 'Customers & QuickPass')

@section('content')
    <div style="margin-bottom:16px;">
        <form method="GET" style="display:flex;gap:8px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, or phone..." class="adm-input" style="width:260px;">
            <select name="status" class="adm-select" style="width:160px;">
                <option value="">All Customers</option>
                <option value="quickpass" @selected(request('status') === 'quickpass')>QuickPass Members</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
            </select>
            <button type="submit" class="adm-btn">Filter</button>
        </form>
    </div>

    <div class="adm-card adm-table-wrap">
        <table class="adm-table">
            <thead><tr><th>Customer</th><th>Phone</th><th>Orders</th><th>Spend</th><th>QuickWallet</th><th>QuickPass</th><th></th></tr></thead>
            <tbody>
                @foreach($customers as $customer)
                    <tr>
                        <td><strong>{{ $customer->name }}</strong><div style="font-size:12px;color:#64748B;">{{ $customer->email }}</div></td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->orders_count }}</td>
                        <td>{{ format_egp($customer->lifetime_spend ?? 0, false) }}</td>
                        <td><strong>{{ format_egp($customer->wallet_balance) }}</strong></td>
                        <td><span class="badge badge-{{ $customer->is_quickpass_member ? 'teal' : 'slate' }}">{{ $customer->is_quickpass_member ? 'Member' : 'Standard' }}</span></td>
                        <td><a href="{{ route('admin.customers.show', $customer) }}" class="adm-btn adm-btn-light adm-btn-sm">Profile</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $customers->links() }}
@endsection
