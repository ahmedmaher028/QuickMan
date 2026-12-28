@extends('layouts.admin')
@section('title', 'Order '.$order->order_number)
@section('section', 'Operations')
@section('heading', 'Order '.$order->order_number)

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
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
                                <tr>
                                    <td colspan="4" class="adm-empty">No line items recorded.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="adm-section-label" style="margin-top: 18px;">Payment breakdown</div>
                <div style="display: flex; flex-direction: column; gap: 6px; font-size: 13px; max-width: 340px; margin-left: auto;">
                    <div style="display: flex; justify-content: space-between;">
                        <span class="adm-muted">Subtotal</span>
                        <span>{{ format_egp($order->subtotal) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div style="display: flex; justify-content: space-between;">
                            <span class="adm-muted">Discount @if($order->coupon_code) ({{ $order->coupon_code }}) @endif</span>
                            <span class="adm-text-success">−{{ format_egp($order->discount_amount) }}</span>
                        </div>
                    @endif
                    @if($order->subscription_discount_amount > 0)
                        <div style="display: flex; justify-content: space-between;">
                            <span class="adm-muted">Membership discount @if($order->subscription?->plan) ({{ $order->subscription->plan->name }}) @endif</span>
                            <span class="adm-text-success">−{{ format_egp($order->subscription_discount_amount) }}</span>
                        </div>
                    @endif
                    <div style="display: flex; justify-content: space-between;">
                        <span class="adm-muted">Delivery fee</span>
                        <span>{{ $order->delivery_fee > 0 ? format_egp($order->delivery_fee) : 'Free' }}</span>
                    </div>
                    @if($order->tax_amount > 0)
                        <div style="display: flex; justify-content: space-between;">
                            <span class="adm-muted">VAT</span>
                            <span>{{ format_egp($order->tax_amount) }}</span>
                        </div>
                    @endif
                    @if($order->tip_amount > 0)
                        <div style="display: flex; justify-content: space-between;">
                            <span class="adm-muted">Rider tip</span>
                            <span>{{ format_egp($order->tip_amount) }}</span>
                        </div>
                    @endif
                    <div style="display: flex; justify-content: space-between; border-top: 1px solid var(--adm-border); padding-top: 8px; margin-top: 4px;">
                        <strong>Total</strong>
                        <strong style="font-size: 16px;">{{ format_egp($order->total) }}</strong>
                    </div>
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
                        <p>Only valid next states are listed.</p>
                    </div>
                </div>

                @php $allowedTransitions = $order->status->allowedTransitions(); @endphp
                @if(empty($allowedTransitions))
                    <p class="adm-muted" style="font-size: 13px;">
                        This order is in a terminal state ({{ $order->status->label() }}) and cannot move further.
                    </p>
                @else
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf
                        <div class="adm-field">
                            <label class="adm-label" for="order-status">Next status</label>
                            <select id="order-status" name="status" class="adm-select">
                                @foreach($allowedTransitions as $nextStatus)
                                    <option value="{{ $nextStatus->value }}" @selected(old('status') === $nextStatus->value)>{{ $nextStatus->label() }}</option>
                                @endforeach
                            </select>
                            @error('status')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="order-note">Internal note <span class="adm-muted">(optional)</span></label>
                            <input id="order-note" type="text" name="note" value="{{ old('note') }}" maxlength="255" placeholder="e.g. Rider picked up from hub" class="adm-input">
                            @error('note')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="adm-btn adm-btn-primary">Save status</button>
                    </form>
                @endif
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Rider assignment</h3>
                        <p>
                            @if($order->rider)
                                Currently assigned to <strong>{{ $order->rider->name }}</strong>.
                            @else
                                No rider assigned yet.
                            @endif
                        </p>
                    </div>
                </div>

                @if($riders->isEmpty())
                    <p class="adm-muted" style="font-size: 13px;">No active riders are available. Add a rider from Staff &amp; riders first.</p>
                @else
                    <form method="POST" action="{{ route('admin.orders.rider', $order) }}">
                        @csrf
                        <div class="adm-field">
                            <label class="adm-label" for="rider_id">QuickMan rider</label>
                            <select id="rider_id" name="rider_id" class="adm-select">
                                @foreach($riders as $rider)
                                    <option value="{{ $rider->id }}" @selected((int) old('rider_id', $order->rider_id) === $rider->id)>
                                        {{ $rider->name }}@if($rider->phone) · {{ $rider->phone }}@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('rider_id')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="adm-btn adm-btn-primary">Assign rider</button>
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
                    @if($order->deliverySlot)
                        <div>
                            <span>Scheduled window</span>
                            <strong>{{ $order->deliverySlot->slot_date->format('D, M j') }} · {{ $order->deliverySlot->time_window }}</strong>
                        </div>
                    @endif
                    <div>
                        <span>Payment method</span>
                        <strong>{{ $order->payment_method->label() }}</strong>
                    </div>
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
