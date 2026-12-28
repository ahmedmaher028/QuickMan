@extends('layouts.partner')
@section('title', 'Order '.$order->order_number)
@section('section', 'Orders')
@section('heading', 'Order '.$order->order_number)

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('partner.orders.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
            <x-icon name="arrow-right" :size="14" style="transform: rotate(180deg);" /> All orders
        </a>
    </div>

    <div class="adm-detail-head">
        <div>
            <h2>Order {{ $order->order_number }}</h2>
            <p>
                Placed {{ $order->created_at?->format('F j, Y \a\t g:i A') }}
                · {{ $order->user?->name }}
                @if($order->deliveryZone)
                    · {{ $order->deliveryZone->name }}
                @endif
            </p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $order->payment_status->color() }}">Payment: {{ $order->payment_status->label() }}</span>
            <span class="badge badge-{{ $order->status->color() }}" style="padding: 6px 10px; font-size: 12px;">{{ $order->status->label() }}</span>
        </div>
    </div>

    <div class="adm-grid-main">
        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Line items</h3>
                        <p>{{ $order->items->sum('quantity') }} {{ Str::plural('unit', $order->items->sum('quantity')) }} in this order.</p>
                    </div>
                </div>

                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr><th>Product</th><th>Qty</th><th>Unit price</th><th>Line total</th></tr>
                        </thead>
                        <tbody>
                            @forelse($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="adm-row-title">{{ $item->product_name }}</div>
                                        <div class="adm-row-sub">{{ $item->product_sku }}@if($item->unit_label) · {{ $item->unit_label }}@endif</div>
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ format_egp($item->unit_price) }}</td>
                                    <td><strong>{{ format_egp($item->line_total) }}</strong></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="adm-empty">No line items recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="adm-section-label" style="margin-top: 18px;">Payment breakdown</div>
                <div class="adm-payment-rows">
                    <div><span class="adm-muted">Subtotal</span><span>{{ format_egp($order->subtotal) }}</span></div>
                    @if($order->discount_amount > 0)
                        <div><span class="adm-muted">Discount @if($order->coupon_code) ({{ $order->coupon_code }}) @endif</span><span class="adm-text-success">−{{ format_egp($order->discount_amount) }}</span></div>
                    @endif
                    @if($order->subscription_discount_amount > 0)
                        <div><span class="adm-muted">Subscription discount @if($order->subscription?->plan) ({{ $order->subscription->plan->name }}) @endif</span><span class="adm-text-success">−{{ format_egp($order->subscription_discount_amount) }}</span></div>
                    @endif
                    <div><span class="adm-muted">Delivery fee</span><span>{{ $order->delivery_fee > 0 ? format_egp($order->delivery_fee) : 'Free' }}</span></div>
                    @if($order->tax_amount > 0)
                        <div><span class="adm-muted">VAT</span><span>{{ format_egp($order->tax_amount) }}</span></div>
                    @endif
                    @if($order->tip_amount > 0)
                        <div><span class="adm-muted">Rider tip</span><span>{{ format_egp($order->tip_amount) }}</span></div>
                    @endif
                    <div class="adm-payment-total"><strong>Total</strong><strong>{{ format_egp($order->total) }}</strong></div>
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Status timeline</h3>
                        <p>Every transition recorded for this order.</p>
                    </div>
                </div>

                @forelse($order->statusHistories as $history)
                    <div class="adm-list-row">
                        <div class="adm-list-row-main">
                            <span class="badge badge-{{ $history->to_status->color() }}">{{ $history->to_status->label() }}</span>
                            @if($history->note)
                                <div class="adm-list-row-sub" style="margin-top: 4px;">{{ $history->note }}</div>
                            @endif
                        </div>
                        <div class="adm-list-row-end adm-muted adm-small">
                            <div>{{ $history->created_at?->format('M j, Y · g:i A') }}</div>
                            @if($history->changedBy)
                                <div>{{ $history->changedBy->name }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 16px 0;">No status updates recorded yet.</p>
                @endforelse
            </section>
        </div>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Update status</h3>
                        <p>Partner statuses you can set for this order.</p>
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
                    <p class="adm-muted" style="font-size: 13px;">Order updates unlock once your store is approved.</p>
                @elseif(empty($availableStatuses))
                    <p class="adm-muted" style="font-size: 13px;">
                        This order is in a terminal state ({{ $order->status->label() }}) and cannot be updated further here.
                    </p>
                @else
                    <form method="POST" action="{{ route('partner.orders.status', $order) }}">
                        @csrf
                        <div class="adm-field">
                            <label class="adm-label" for="partner-order-status">Next status</label>
                            <select id="partner-order-status" name="status" class="adm-select">
                                @foreach($availableStatuses as $nextStatus)
                                    <option value="{{ $nextStatus->value }}" @selected(old('status') === $nextStatus->value)>{{ $nextStatus->label() }}</option>
                                @endforeach
                            </select>
                            @error('status')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="partner-order-note">Note <span class="adm-muted">(optional)</span></label>
                            <input id="partner-order-note" type="text" name="note" value="{{ old('note') }}" maxlength="255" placeholder="e.g. Packed and ready for rider pickup" class="adm-input">
                            @error('note')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="adm-btn adm-btn-primary">Update order</button>
                    </form>
                @endif
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Customer &amp; delivery</h3>
                    </div>
                </div>

                <div class="adm-dl">
                    <div>
                        <span>Customer</span>
                        <strong>{{ $order->user?->name ?? 'Guest' }}</strong>
                    </div>
                    <div>
                        <span>Contact</span>
                        <strong>{{ $order->user?->phone ?: $order->user?->email }}</strong>
                    </div>
                    <div>
                        <span>Delivery mode</span>
                        <strong>{{ $order->delivery_type->label() }}</strong>
                    </div>
                    <div>
                        <span>Hub</span>
                        <strong>{{ $order->deliveryZone?->hub_name }} · {{ $order->deliveryZone?->name }}</strong>
                    </div>
                    <div>
                        <span>Payment method</span>
                        <strong>{{ $order->payment_method->label() }}</strong>
                    </div>
                    <div>
                        <span>Rider</span>
                        <strong>{{ $order->rider?->name ?? 'Not assigned' }}</strong>
                    </div>
                    @if($order->deliverySlot)
                        <div>
                            <span>Scheduled window</span>
                            <strong>{{ $order->deliverySlot->slot_date->format('D, M j') }} · {{ $order->deliverySlot->time_window }}</strong>
                        </div>
                    @endif
                    @if($order->subscription)
                        <div>
                            <span>Subscription</span>
                            <strong>{{ $order->subscription->plan?->name ?? 'QuickPass' }}</strong>
                        </div>
                    @endif
                </div>

                <div class="adm-section-label">Delivery address</div>
                <p style="font-size: 13px; color: var(--adm-ink-soft);">
                    {{ $order->shipping_snapshot['formatted'] ?? 'Address snapshot unavailable' }}
                </p>

                @if($order->leave_at_door)
                    <div style="margin-top: 10px;">
                        <span class="badge badge-teal">Leave at door</span>
                    </div>
                @endif

                @if($order->notes)
                    <div class="adm-section-label">Customer instructions</div>
                    <p style="font-size: 13px; color: var(--adm-ink-soft);">{{ $order->notes }}</p>
                @endif

                @if($order->cancellation_reason)
                    <div class="adm-section-label">Cancellation reason</div>
                    <p style="font-size: 13px; color: var(--adm-text-danger);">{{ $order->cancellation_reason }}</p>
                @endif
            </section>
        </div>
    </div>
@endsection
