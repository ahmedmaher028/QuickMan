@extends('layouts.store')
@section('title', 'My Account — QuickMan')

@section('content')
    <div style="padding-top:26px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;margin-bottom:22px;">
        <div>
            <h1 style="font-size:30px;">Hello, {{ $user->name }} 👋</h1>
            <p style="margin:4px 0 0;color:var(--qm-muted);">{{ $user->email }} · {{ $user->phone }}</p>
        </div>
        <div style="display:flex;gap:10px;">
            <a href="{{ route('orders.index') }}" class="btn btn-outline btn-sm">All Orders</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Sign Out</button>
            </form>
        </div>
    </div>

    <div class="grid-3" style="margin-bottom:22px;">
        <div class="qm-card" style="background:var(--qm-ink);color:#fff;">
            <div style="font-size:12px;opacity:0.75;text-transform:uppercase;">QuickWallet Balance</div>
            <div style="font-size:32px;font-weight:800;color:var(--qm-gold);margin-top:6px;">{{ format_egp($user->wallet_balance) }}</div>
        </div>
        <div class="qm-card">
            <div style="font-size:12px;color:var(--qm-muted);text-transform:uppercase;">Loyalty Points</div>
            <div style="font-size:32px;font-weight:800;margin-top:6px;">{{ number_format($user->loyalty_points) }}</div>
        </div>
        <div class="qm-card">
            <div style="font-size:12px;color:var(--qm-muted);text-transform:uppercase;">QuickPass Status</div>
            <div style="margin-top:10px;">
                @if($user->isActiveQuickPass())
                    <span class="badge badge-teal" style="font-size:14px;padding:6px 14px;">⚡ Active · 4% Cashback</span>
                @else
                    <span class="badge badge-slate" style="font-size:14px;padding:6px 14px;">Standard · 1.5% Cashback</span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid-2" style="align-items:start;">
        <div class="qm-card">
            <h3 style="margin-bottom:12px;">Recent Orders</h3>
            @forelse($recentOrders as $order)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid var(--qm-border);">
                    <div>
                        <a href="{{ route('orders.show', $order) }}" style="font-weight:700;">{{ $order->order_number }}</a>
                        <div style="font-size:12px;color:var(--qm-muted);">{{ $order->created_at?->format('M j, g:i A') }} · {{ $order->deliveryZone?->name }}</div>
                    </div>
                    <div style="text-align:right;">
                        <strong>{{ format_egp($order->total) }}</strong>
                        <div><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></div>
                    </div>
                </div>
            @empty
                <p style="color:var(--qm-muted);">No orders placed yet.</p>
            @endforelse
        </div>

        <div class="qm-card">
            <h3 style="margin-bottom:12px;">Saved Delivery Addresses</h3>
            @foreach($addresses as $address)
                <div style="display:flex;justify-content:space-between;align-items:flex-start;padding:10px 0;border-bottom:1px solid var(--qm-border);">
                    <div>
                        <strong>{{ $address->label }}</strong>
                        @if($address->is_default)<span class="badge badge-teal">Default</span>@endif
                        <div style="font-size:13px;color:var(--qm-muted);">{{ $address->formatted_address }}</div>
                    </div>
                    <form method="POST" action="{{ route('account.addresses.destroy', $address) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">×</button>
                    </form>
                </div>
            @endforeach

            <form method="POST" action="{{ route('account.addresses.store') }}" style="margin-top:14px;">
                @csrf
                <div class="grid-2" style="gap:8px;">
                    <input type="text" name="label" placeholder="Label (Home, Work)" required class="form-control">
                    <select name="delivery_zone_id" required class="form-control">
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}">{{ $zone->name }} ({{ $zone->city }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid-2" style="gap:8px;margin-top:8px;">
                    <input type="text" name="street" placeholder="Street name" required class="form-control">
                    <input type="text" name="building" placeholder="Building #" required class="form-control">
                </div>
                <button type="submit" class="btn btn-dark btn-sm" style="margin-top:10px;">Save Address</button>
            </form>
        </div>
    </div>

    <div class="grid-2" style="margin-top:20px;align-items:start;">
        <div class="qm-card">
            <h3 style="margin-bottom:12px;">QuickWallet Ledger</h3>
            @forelse($walletTransactions as $tx)
                <div style="display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--qm-border);font-size:13.5px;">
                    <div>
                        <strong>{{ $tx->description }}</strong>
                        <div style="font-size:12px;color:var(--qm-muted);">{{ $tx->type->label() }} · {{ $tx->created_at?->format('M j, Y') }}</div>
                    </div>
                    <strong style="color:{{ $tx->type->isAddition() ? 'var(--qm-teal)' : 'var(--qm-rose)' }};">
                        {{ $tx->type->isAddition() ? '+' : '-' }}{{ format_egp($tx->amount) }}
                    </strong>
                </div>
            @empty
                <p style="color:var(--qm-muted);">No wallet transactions yet.</p>
            @endforelse
        </div>

        <div class="qm-card">
            <h3 style="margin-bottom:12px;">Contact QuickMan Support</h3>
            <form method="POST" action="{{ route('account.tickets.store') }}">
                @csrf
                <div class="form-group">
                    <input type="text" name="subject" placeholder="How can we help?" required class="form-control">
                </div>
                <div class="grid-2" style="gap:8px;margin-bottom:10px;">
                    <select name="category" class="form-control">
                        <option value="order">Order Issue</option>
                        <option value="wallet">QuickWallet</option>
                        <option value="quickpass">QuickPass</option>
                        <option value="coverage">Coverage Request</option>
                        <option value="other">Other</option>
                    </select>
                    <select name="priority" class="form-control">
                        <option value="normal">Normal Priority</option>
                        <option value="high">High Priority</option>
                        <option value="low">Low Priority</option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea name="body" rows="2" placeholder="Describe your issue..." required class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Open Support Ticket</button>
            </form>
        </div>
    </div>
@endsection
