@extends('layouts.admin')
@section('title', $customer->name)
@section('section', __('admin/customers/show.section'))
@section('heading', $customer->name)

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('admin.customers.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
            <x-icon name="arrow-right" :size="14" class="icon-back" /> {{ __('admin/customers/show.back') }}
        </a>
    </div>

    <div class="adm-detail-head">
        <div>
            <h2>{{ $customer->name }}</h2>
            <p>{{ $customer->email }} · {{ $customer->phone ?: __('admin/customers/show.no_phone') }} · {{ __('admin/customers/show.joined', ['date' => $customer->created_at?->translatedFormat('M j, Y')]) }}</p>
        </div>
        <div class="adm-toolbar">
            <form method="POST" action="{{ route('admin.customers.toggle-quickpass', $customer) }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">
                    {{ $customer->is_quickpass_member ? __('admin/customers/show.revoke_quickpass') : __('admin/customers/show.grant_quickpass') }}
                </button>
            </form>
            <form method="POST" action="{{ route('admin.customers.toggle-active', $customer) }}" @if($customer->is_active) data-confirm="{{ __('admin/customers/show.suspend_confirm', ['name' => $customer->name]) }}" @endif>
                @csrf
                <button type="submit" class="adm-btn adm-btn-sm {{ $customer->is_active ? 'adm-btn-danger' : 'adm-btn-primary' }}">
                    {{ $customer->is_active ? __('admin/customers/show.suspend_account') : __('admin/customers/show.reactivate_account') }}
                </button>
            </form>
        </div>
    </div>

    <div class="adm-grid-4">
        <div class="stat-card">
            <div class="stat-label">{{ __('admin/customers/show.orders_placed') }}</div>
            <div class="stat-value">{{ $customer->orders->count() }}</div>
            <div class="stat-sub">{{ __('admin/customers/show.total_order_value', ['amount' => format_egp($customer->orders->sum('total'), false)]) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('admin/customers/show.wallet_balance') }}</div>
            <div class="stat-value">{{ format_egp($customer->wallet_balance, false) }}</div>
            <div class="stat-sub">{{ __('admin/customers/show.ledger_entries', ['count' => $customer->walletTransactions->count()]) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('admin/customers/show.quickpass') }}</div>
            <div class="stat-value" style="font-size: 20px; margin-top: 10px;">
                <span class="badge badge-{{ $customer->is_quickpass_member ? 'teal' : 'slate' }}">
                    {{ $customer->is_quickpass_member ? __('admin/customers/show.active_member') : __('admin/customers/show.standard_customer') }}
                </span>
            </div>
            <div class="stat-sub">{{ __('admin/customers/show.cashback', ['percent' => (int) round($customer->cashbackRate() * 100)]) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">{{ __('admin/customers/show.account_status') }}</div>
            <div class="stat-value" style="font-size: 20px; margin-top: 10px;">
                <span class="badge badge-{{ $customer->is_active ? 'teal' : 'rose' }}">
                    {{ $customer->is_active ? __('admin/customers/show.active') : __('admin/customers/show.suspended') }}
                </span>
            </div>
            <div class="stat-sub">{{ $customer->addresses->count() === 1 ? __('admin/customers/show.saved_addresses_count_one', ['count' => $customer->addresses->count()]) : __('admin/customers/show.saved_addresses_count_many', ['count' => $customer->addresses->count()]) }}</div>
        </div>
    </div>

    <div class="adm-grid-main">
        <div class="adm-stack">
            <section class="adm-card adm-card-flush">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('admin/customers/show.order_history') }}</h3>
                        <p>{{ __('admin/customers/show.order_history_sub') }}</p>
                    </div>
                </div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr><th>{{ __('admin/customers/show.order') }}</th><th>{{ __('admin/customers/show.placed') }}</th><th>{{ __('admin/customers/show.hub') }}</th><th>{{ __('admin/customers/show.status') }}</th><th>{{ __('admin/customers/show.total') }}</th></tr>
                        </thead>
                        <tbody>
                            @forelse($customer->orders->take(12) as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="adm-row-title" style="color: var(--adm-accent-dark);">
                                            {{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td class="adm-muted adm-small">{{ $order->created_at?->translatedFormat('M j, Y · g:i A') }}</td>
                                    <td>{{ $order->deliveryZone?->displayName() ?? '—' }}</td>
                                    <td><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                    <td><strong>{{ format_egp($order->total, false) }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="adm-empty">{{ __('admin/customers/show.no_orders') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('admin/customers/show.saved_addresses') }}</h3>
                        <p>{{ __('admin/customers/show.saved_addresses_sub') }}</p>
                    </div>
                </div>

                @forelse($customer->addresses as $address)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <div class="adm-row-title">
                                {{ $address->displayLabel() }}
                                @if($address->is_default)
                                    <span class="badge badge-teal">{{ __('admin/customers/show.default') }}</span>
                                @endif
                            </div>
                            <div class="adm-list-row-sub">{{ $address->formatted_address }}</div>
                            @if($address->landmark)
                                <div class="adm-list-row-sub">{{ __('admin/customers/show.landmark', ['value' => $address->displayLandmark()]) }}</div>
                            @endif
                        </div>
                        <div class="adm-list-row-end adm-muted adm-small">{{ $address->phone }}</div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 16px 0;">{{ __('admin/customers/show.no_addresses') }}</p>
                @endforelse
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('admin/customers/show.support_tickets') }}</h3>
                        <p>{{ __('admin/customers/show.support_tickets_sub') }}</p>
                    </div>
                </div>

                @forelse($customer->supportTickets as $ticket)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <a href="{{ route('admin.tickets.show', $ticket) }}" class="adm-row-title">{{ $ticket->subject }}</a>
                            <div class="adm-list-row-sub">{{ $ticket->ticket_number }} · {{ $ticket->created_at?->translatedFormat('M j, Y') }}</div>
                        </div>
                        <div class="adm-list-row-end">
                            <span class="badge badge-{{ $ticket->status->color() }}">{{ $ticket->status->label() }}</span>
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 16px 0;">{{ __('admin/customers/show.no_tickets') }}</p>
                @endforelse
            </section>
        </div>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('admin/customers/show.adjust_wallet') }}</h3>
                        <p>{!! __('admin/customers/show.balance', ['amount' => '<strong>'.e(format_egp($customer->wallet_balance)).'</strong>']) !!}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.customers.wallet', $customer) }}">
                    @csrf
                    <div class="adm-form-grid">
                        <div class="adm-field">
                            <label class="adm-label" for="wallet-direction">{{ __('admin/customers/show.direction') }}</label>
                            <select id="wallet-direction" name="direction" class="adm-select">
                                <option value="credit" @selected(old('direction') === 'credit')>{{ __('admin/customers/show.credit') }}</option>
                                <option value="debit" @selected(old('direction') === 'debit')>{{ __('admin/customers/show.debit') }}</option>
                            </select>
                            @error('direction')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="wallet-amount">{{ __('admin/customers/show.amount', ['currency' => __('common.currency_symbol')]) }}</label>
                            <input id="wallet-amount" type="number" step="0.01" min="1" max="10000" name="amount" value="{{ old('amount') }}" required class="adm-input">
                            @error('amount')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="wallet-description">{{ __('admin/customers/show.reason') }}</label>
                        <input id="wallet-description" type="text" name="description" value="{{ old('description') }}" placeholder="{{ __('admin/customers/show.reason_placeholder') }}" required class="adm-input">
                        @error('description')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="adm-btn adm-btn-primary">{{ __('admin/customers/show.update_wallet') }}</button>
                </form>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('admin/customers/show.recent_ledger') }}</h3>
                        <p>{{ __('admin/customers/show.recent_ledger_sub', ['count' => min(10, $customer->walletTransactions->count())]) }}</p>
                    </div>
                </div>

                @forelse($customer->walletTransactions->take(10) as $transaction)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <div class="adm-row-title" style="font-weight: 600;">{{ $transaction->displayDescription() }}</div>
                            <div class="adm-list-row-sub">{{ $transaction->type->label() }} · {{ $transaction->created_at?->translatedFormat('M j, Y · g:i A') }}</div>
                        </div>
                        <div class="adm-list-row-end {{ $transaction->type->isAddition() ? 'adm-text-success' : 'adm-text-danger' }}">
                            <strong>{{ $transaction->type->isAddition() ? '+' : '−' }}{{ format_egp($transaction->amount, false) }}</strong>
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 16px 0;">{{ __('admin/customers/show.no_wallet') }}</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
