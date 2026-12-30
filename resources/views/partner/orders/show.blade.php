@extends('layouts.partner')
@section('title', __('partner/orders/show.title', ['order' => $order->order_number]))
@section('section', __('partner/orders/show.section'))
@section('heading', __('partner/orders/show.heading', ['order' => $order->order_number]))

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('partner.orders.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
            <x-icon name="arrow-right" :size="14" class="icon-back" /> {{ __('partner/orders/show.back_to_orders') }}
        </a>
    </div>

    <div class="adm-detail-head">
        <div>
            <h2>{{ __('partner/orders/show.heading', ['order' => $order->order_number]) }}</h2>
            <p>
                {{ __('partner/orders/show.placed', ['date' => format_local_datetime($order->created_at, true)]) }}
                · {{ $order->user?->name }}
                @if($order->deliveryZone)
                    · {{ $order->deliveryZone->displayName() }}
                @endif
            </p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $order->payment_status->color() }}">{{ __('partner/orders/show.payment_badge', ['status' => $order->payment_status->label()]) }}</span>
            <span class="badge badge-{{ $order->status->color() }}" style="padding: 6px 10px; font-size: 12px;">{{ $order->status->label() }}</span>
        </div>
    </div>

    <div class="adm-grid-main">
        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/orders/show.line_items') }}</h3>
                        <p>{{ $order->items->sum('quantity') === 1 ? __('partner/orders/show.unit_count_one', ['count' => $order->items->sum('quantity')]) : __('partner/orders/show.unit_count_many', ['count' => $order->items->sum('quantity')]) }}</p>
                    </div>
                </div>

                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr><th>{{ __('partner/orders/show.product') }}</th><th>{{ __('partner/orders/show.qty') }}</th><th>{{ __('partner/orders/show.unit_price') }}</th><th>{{ __('partner/orders/show.line_total') }}</th></tr>
                        </thead>
                        <tbody>
                            @forelse($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="adm-row-title">{{ $item->displayProductName() }}</div>
                                        <div class="adm-row-sub">{{ $item->product_sku }}@if($item->unit_label) · {{ $item->displayUnitLabel() }}@endif</div>
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ format_egp($item->unit_price) }}</td>
                                    <td><strong>{{ format_egp($item->line_total) }}</strong></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="adm-empty">{{ __('partner/orders/show.no_line_items') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="adm-section-label" style="margin-top: 18px;">{{ __('partner/orders/show.payment_breakdown') }}</div>
                <div class="adm-payment-rows">
                    <div><span class="adm-muted">{{ __('partner/orders/show.subtotal') }}</span><span>{{ format_egp($order->subtotal) }}</span></div>
                    @if($order->discount_amount > 0)
                        <div><span class="adm-muted">{{ __('partner/orders/show.discount') }} @if($order->coupon_code) ({{ $order->coupon_code }}) @endif</span><span class="adm-text-success">−{{ format_egp($order->discount_amount) }}</span></div>
                    @endif
                    @if($order->subscription_discount_amount > 0)
                        <div><span class="adm-muted">{{ __('partner/orders/show.subscription_discount') }} @if($order->subscription?->plan) ({{ $order->subscription->plan->displayName() }}) @endif</span><span class="adm-text-success">−{{ format_egp($order->subscription_discount_amount) }}</span></div>
                    @endif
                    <div><span class="adm-muted">{{ __('partner/orders/show.delivery_fee') }}</span><span>{{ $order->delivery_fee > 0 ? format_egp($order->delivery_fee) : __('common.free') }}</span></div>
                    @if($order->tax_amount > 0)
                        <div><span class="adm-muted">{{ __('partner/orders/show.vat') }}</span><span>{{ format_egp($order->tax_amount) }}</span></div>
                    @endif
                    @if($order->tip_amount > 0)
                        <div><span class="adm-muted">{{ __('partner/orders/show.rider_tip') }}</span><span>{{ format_egp($order->tip_amount) }}</span></div>
                    @endif
                    <div class="adm-payment-total"><strong>{{ __('partner/orders/show.total') }}</strong><strong>{{ format_egp($order->total) }}</strong></div>
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/orders/show.status_timeline') }}</h3>
                        <p>{{ __('partner/orders/show.status_timeline_note') }}</p>
                    </div>
                </div>

                @forelse($order->statusHistories as $history)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <span class="badge badge-{{ $history->to_status->color() }}">{{ $history->to_status->label() }}</span>
                            @if($history->note)
                                <div class="adm-list-row-sub" style="margin-top: 4px;">{{ $history->displayNote() }}</div>
                            @endif
                        </div>
                        <div class="adm-list-row-end adm-muted adm-small">
                            <div>{{ $history->created_at?->translatedFormat('M j, Y · g:i A') }}</div>
                            @if($history->changedBy)
                                <div>{{ $history->changedBy->name }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 16px 0;">{{ __('partner/orders/show.no_status_updates') }}</p>
                @endforelse
            </section>
        </div>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/orders/show.update_status') }}</h3>
                        <p>{{ __('partner/orders/show.update_status_note') }}</p>
                    </div>
                </div>

                @php
                    $partnerStatuses = [
                        \App\Enums\OrderStatus::Confirmed,
                        \App\Enums\OrderStatus::Preparing,
                        \App\Enums\OrderStatus::Packed,
                        \App\Enums\OrderStatus::ReadyForPickup,
                        \App\Enums\OrderStatus::OutForDelivery,
                        \App\Enums\OrderStatus::Cancelled,
                    ];
                    $availableStatuses = array_values(array_filter(
                        $partnerStatuses,
                        fn (\App\Enums\OrderStatus $status) => $order->status->canTransitionTo($status),
                    ));
                @endphp

                @if(! $store->isApproved())
                    <p class="adm-muted" style="font-size: 13px;">{{ __('partner/orders/show.updates_locked') }}</p>
                @elseif(empty($availableStatuses))
                    <p class="adm-muted" style="font-size: 13px;">
                        {{ __('partner/orders/show.terminal_state', ['status' => $order->status->label()]) }}
                    </p>
                @else
                    <form method="POST" action="{{ route('partner.orders.status', $order) }}">
                        @csrf
                        <div class="adm-field">
                            <label class="adm-label" for="partner-order-status">{{ __('partner/orders/show.next_status') }}</label>
                            <select id="partner-order-status" name="status" class="adm-select">
                                @foreach($availableStatuses as $nextStatus)
                                    <option value="{{ $nextStatus->value }}" @selected(old('status') === $nextStatus->value)>{{ $nextStatus->label() }}</option>
                                @endforeach
                            </select>
                            @error('status')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="partner-order-note">{{ __('partner/orders/show.note_label') }} <span class="adm-muted">{{ __('partner/orders/show.optional') }}</span></label>
                            <input id="partner-order-note" type="text" name="note" value="{{ old('note') }}" maxlength="255" placeholder="{{ __('partner/orders/show.note_placeholder') }}" class="adm-input">
                            @error('note')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="adm-btn adm-btn-primary">{{ __('partner/orders/show.update_order') }}</button>
                    </form>
                @endif
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('partner/orders/show.customer_delivery') }}</h3>
                    </div>
                </div>

                <div class="adm-dl">
                    <div>
                        <span>{{ __('partner/orders/show.customer') }}</span>
                        <strong>{{ $order->user?->name ?? __('partner/orders/show.guest') }}</strong>
                    </div>
                    <div>
                        <span>{{ __('partner/orders/show.contact') }}</span>
                        <strong>{{ $order->user?->phone ?: $order->user?->email }}</strong>
                    </div>
                    <div>
                        <span>{{ __('partner/orders/show.delivery_mode') }}</span>
                        <strong>{{ $order->delivery_type->label() }}</strong>
                    </div>
                    <div>
                        <span>{{ __('partner/orders/show.hub') }}</span>
                        <strong>{{ $order->deliveryZone?->displayHubName() }} · {{ $order->deliveryZone?->displayName() }}</strong>
                    </div>
                    <div>
                        <span>{{ __('partner/orders/show.payment_method') }}</span>
                        <strong>{{ $order->payment_method->label() }}</strong>
                    </div>
                    <div>
                        <span>{{ __('partner/orders/show.rider') }}</span>
                        <strong>{{ $order->rider?->name ?? __('partner/orders/show.not_assigned') }}</strong>
                    </div>
                    @if($order->deliverySlot)
                        <div>
                            <span>{{ __('partner/orders/show.scheduled_window') }}</span>
                            <strong>{{ $order->deliverySlot->slot_date->translatedFormat('D, M j') }} · {{ $order->deliverySlot->time_window }}</strong>
                        </div>
                    @endif
                    @if($order->subscription)
                        <div>
                            <span>{{ __('partner/orders/show.subscription') }}</span>
                            <strong>{{ $order->subscription->plan?->displayName() ?? __('partner/orders/show.quickpass') }}</strong>
                        </div>
                    @endif
                </div>

                <div class="adm-section-label">{{ __('partner/orders/show.delivery_address') }}</div>
                <p style="font-size: 13px; color: var(--adm-ink-soft);">
                    {{ $order->displayShippingAddress() ?? __('partner/orders/show.address_unavailable') }}
                </p>

                @if($order->leave_at_door)
                    <div style="margin-top: 10px;">
                        <span class="badge badge-teal">{{ __('partner/orders/show.leave_at_door') }}</span>
                    </div>
                @endif

                @if($order->notes)
                    <div class="adm-section-label">{{ __('partner/orders/show.customer_instructions') }}</div>
                    <p style="font-size: 13px; color: var(--adm-ink-soft);">{{ $order->notes }}</p>
                @endif

                @if($order->cancellation_reason)
                    <div class="adm-section-label">{{ __('partner/orders/show.cancellation_reason') }}</div>
                    <p class="adm-text-danger" style="font-size: 13px;">{{ $order->displayCancellationReason() }}</p>
                @endif
            </section>
        </div>
    </div>
@endsection
