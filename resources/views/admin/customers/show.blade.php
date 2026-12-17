@extends('layouts.admin')
@section('title', $customer->name)
@section('section', 'Customers')
@section('heading', $customer->name)

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('admin.customers.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
            <x-icon name="arrow-right" :size="14" style="transform: rotate(180deg);" /> All customers
        </a>
    </div>

    <div class="adm-detail-head">
        <div>
            <h2>{{ $customer->name }}</h2>
            <p>{{ $customer->email }} · {{ $customer->phone ?: 'No phone on file' }} · Joined {{ $customer->created_at?->format('M j, Y') }}</p>
        </div>
        <div class="adm-toolbar">
            <form method="POST" action="{{ route('admin.customers.toggle-quickpass', $customer) }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">
                    {{ $customer->is_quickpass_member ? 'Revoke QuickPass' : 'Grant QuickPass' }}
                </button>
            </form>
            <form method="POST" action="{{ route('admin.customers.toggle-active', $customer) }}" @if($customer->is_active) data-confirm="Suspend {{ $customer->name }}? They will not be able to sign in." @endif>
                @csrf
                <button type="submit" class="adm-btn adm-btn-sm {{ $customer->is_active ? 'adm-btn-danger' : 'adm-btn-primary' }}">
                    {{ $customer->is_active ? 'Suspend account' : 'Reactivate account' }}
                </button>
            </form>
        </div>
    </div>

    <div class="adm-grid-4">
        <div class="stat-card">
            <div class="stat-label">Orders placed</div>
            <div class="stat-value">{{ $customer->orders->count() }}</div>
            <div class="stat-sub">Total order value {{ format_egp($customer->orders->sum('total'), false) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">QuickWallet balance</div>
            <div class="stat-value">{{ format_egp($customer->wallet_balance, false) }}</div>
            <div class="stat-sub">{{ $customer->walletTransactions->count() }} ledger entries</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">QuickPass</div>
            <div class="stat-value" style="font-size: 20px; margin-top: 10px;">
                <span class="badge badge-{{ $customer->is_quickpass_member ? 'teal' : 'slate' }}">
                    {{ $customer->is_quickpass_member ? 'Active member' : 'Standard customer' }}
                </span>
            </div>
            <div class="stat-sub">{{ (int) round($customer->cashbackRate() * 100) }}% cashback</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Account status</div>
            <div class="stat-value" style="font-size: 20px; margin-top: 10px;">
                <span class="badge badge-{{ $customer->is_active ? 'teal' : 'rose' }}">
                    {{ $customer->is_active ? 'Active' : 'Suspended' }}
                </span>
            </div>
            <div class="stat-sub">{{ $customer->addresses->count() }} saved {{ Str::plural('address', $customer->addresses->count()) }}</div>
        </div>
    </div>

    <div class="adm-grid-main">
        <div class="adm-stack">
            <section class="adm-card adm-card-flush">
                <div class="adm-card-head">
                    <div>
                        <h3>Order history</h3>
                        <p>Most recent orders placed by this customer.</p>
                    </div>
                </div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr><th>Order</th><th>Placed</th><th>Hub</th><th>Status</th><th>Total</th></tr>
                        </thead>
                        <tbody>
                            @forelse($customer->orders->take(12) as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">
                                            {{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td class="adm-muted adm-small">{{ $order->created_at?->format('M j, Y · g:i A') }}</td>
                                    <td>{{ $order->deliveryZone?->name ?? '—' }}</td>
                                    <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                    <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="adm-empty">No orders placed yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Saved addresses</h3>
                        <p>Delivery addresses on file.</p>
                    </div>
                </div>

                @forelse($customer->addresses as $address)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <div class="adm-row-title">
                                {{ $address->label }}
                                @if($address->is_default)
                                    <span class="badge badge-teal">Default</span>
                                @endif
                            </div>
                            <div class="adm-list-row-sub">{{ $address->formatted_address }}</div>
                            @if($address->landmark)
                                <div class="adm-list-row-sub">Landmark: {{ $address->landmark }}</div>
                            @endif
                        </div>
                        <div class="adm-list-row-end adm-muted adm-small">{{ $address->phone }}</div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 16px 0;">No addresses saved.</p>
                @endforelse
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Support tickets</h3>
                        <p>Open and past support conversations.</p>
                    </div>
                </div>

                @forelse($customer->supportTickets as $ticket)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <a href="{{ route('admin.tickets.show', $ticket) }}" class="adm-row-title">{{ $ticket->subject }}</a>
                            <div class="adm-list-row-sub">{{ $ticket->ticket_number }} · {{ $ticket->created_at?->format('M j, Y') }}</div>
                        </div>
                        <div class="adm-list-row-end">
                            <span class="badge badge-{{ $ticket->status->color() }}">{{ $ticket->status->label() }}</span>
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 16px 0;">No support tickets submitted.</p>
                @endforelse
            </section>
        </div>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Adjust QuickWallet</h3>
                        <p>Balance: <strong>{{ format_egp($customer->wallet_balance) }}</strong></p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.customers.wallet', $customer) }}">
                    @csrf
                    <div class="adm-form-grid">
                        <div class="adm-field">
                            <label class="adm-label" for="wallet-direction">Direction</label>
                            <select id="wallet-direction" name="direction" class="adm-select">
                                <option value="credit" @selected(old('direction') === 'credit')>Credit (+)</option>
                                <option value="debit" @selected(old('direction') === 'debit')>Debit (−)</option>
                            </select>
                            @error('direction')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="wallet-amount">Amount (EGP)</label>
                            <input id="wallet-amount" type="number" step="0.01" min="1" max="10000" name="amount" value="{{ old('amount') }}" required class="adm-input">
                            @error('amount')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="wallet-description">Reason</label>
                        <input id="wallet-description" type="text" name="description" value="{{ old('description') }}" placeholder="e.g. Support goodwill credit" required class="adm-input">
                        @error('description')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="adm-btn adm-btn-primary">Update wallet</button>
                </form>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Recent ledger</h3>
                        <p>Last {{ min(10, $customer->walletTransactions->count()) }} wallet transactions.</p>
                    </div>
                </div>

                @forelse($customer->walletTransactions->take(10) as $transaction)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <div class="adm-row-title" style="font-weight: 600;">{{ $transaction->description }}</div>
                            <div class="adm-list-row-sub">{{ $transaction->type->label() }} · {{ $transaction->created_at?->format('M j, Y · g:i A') }}</div>
                        </div>
                        <div class="adm-list-row-end {{ $transaction->type->isAddition() ? 'adm-text-success' : 'adm-text-danger' }}">
                            <strong>{{ $transaction->type->isAddition() ? '+' : '−' }}{{ format_egp($transaction->amount, false) }}</strong>
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 16px 0;">No wallet activity yet.</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
