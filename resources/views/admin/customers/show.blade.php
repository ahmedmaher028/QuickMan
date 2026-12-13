@extends('layouts.admin')
@section('title', $customer->name)
@section('heading', 'Customer: '.$customer->name)

@section('content')
    <div class="adm-grid-main">
        <div class="adm-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <div>
                    <h3>{{ $customer->name }}</h3>
                    <div style="color:#64748B;">{{ $customer->email }} · {{ $customer->phone }}</div>
                </div>
                <div style="display:flex;gap:8px;">
                    <form method="POST" action="{{ route('admin.customers.toggle-quickpass', $customer) }}">@csrf<button class="adm-btn adm-btn-teal adm-btn-sm">{{ $customer->is_quickpass_member ? 'Revoke' : 'Grant' }} QuickPass</button></form>
                    <form method="POST" action="{{ route('admin.customers.toggle-active', $customer) }}">@csrf<button class="adm-btn adm-btn-danger adm-btn-sm">{{ $customer->is_active ? 'Suspend' : 'Activate' }}</button></form>
                </div>
            </div>

            <h4 style="margin:18px 0 8px;">Orders History</h4>
            <table class="adm-table">
                <thead><tr><th>Order</th><th>Hub</th><th>Status</th><th>Total</th></tr></thead>
                <tbody>
                    @forelse($customer->orders as $o)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $o) }}" style="color:#FF6B2B;font-weight:700;">{{ $o->order_number }}</a></td>
                            <td>{{ $o->deliveryZone?->name }}</td>
                            <td><span class="badge badge-{{ $o->status->color() }}">{{ $o->status->label() }}</span></td>
                            <td>{{ format_egp($o->total) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="color:#64748B;">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="adm-card">
            <h3>QuickWallet Balance: {{ format_egp($customer->wallet_balance) }}</h3>
            <p style="color:#64748B;font-size:13px;">Manual credits/debits are recorded atomically in the ledger.</p>
            <form method="POST" action="{{ route('admin.customers.wallet', $customer) }}" style="margin-bottom:18px;">
                @csrf
                <div class="adm-grid-2">
                    <select name="direction" class="adm-select"><option value="credit">Credit (+)</option><option value="debit">Debit (-)</option></select>
                    <input type="number" step="0.01" name="amount" placeholder="Amount EGP" required class="adm-input">
                </div>
                <div class="adm-field"><input type="text" name="description" placeholder="Reason (e.g. Support goodwill)" required class="adm-input"></div>
                <button type="submit" class="adm-btn adm-btn-primary">Adjust Wallet</button>
            </form>

            <h4>Recent Ledger</h4>
            @foreach($customer->walletTransactions->take(6) as $tx)
                <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #F1F5F9;font-size:13px;">
                    <span>{{ $tx->description }}</span>
                    <strong>{{ $tx->type->isAddition() ? '+' : '-' }}{{ format_egp($tx->amount, false) }}</strong>
                </div>
            @endforeach
        </div>
    </div>
@endsection
