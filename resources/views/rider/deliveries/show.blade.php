@extends('layouts.rider')
@section('title', 'Delivery '.$order->order_number)
@section('section', 'Deliveries')
@section('heading', 'Delivery '.$order->order_number)

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('rider.deliveries.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
            <x-icon name="arrow-right" :size="14" style="transform: rotate(180deg);" /> All deliveries
        </a>
    </div>

    <div class="adm-detail-head">
        <div>
            <h2>Order {{ $order->order_number }}</h2>
            <p>
                {{ $order->user?->name ?? 'Customer' }}
                @if($order->deliveryZone)
                    · {{ $order->deliveryZone->name }} ({{ $order->deliveryZone->hub_name }})
                @endif
                · {{ format_egp($order->total, false) }}
            </p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $order->payment_status->color() }}">Payment: {{ $order->payment_status->label() }}</span>
            <span class="badge badge-{{ $order->status->color() }}" style="padding: 6px 10px; font-size: 12px;">{{ $order->status->label() }}</span>
        </div>
    </div>

    @if($isAvailable && ! $isAssigned)
        <section class="adm-card" style="margin-bottom: 16px;">
            <div class="adm-card-head" style="margin-bottom: 8px;">
                <div>
                    <h3>This delivery is available to claim</h3>
                    <p>Claim it to add the order to your active workload.</p>
                </div>
            </div>
            <form method="POST" action="{{ route('rider.deliveries.claim', $order) }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-primary">
                    <x-icon name="bike" :size="15" /> Claim delivery
                </button>
            </form>
        </section>
    @endif

    <div class="adm-grid-main">
        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Pickup &amp; drop-off</h3>
                        <p>Store hub and customer delivery details.</p>
                    </div>
                </div>

                <div class="adm-dl">
                    <div>
                        <span>Pickup hub</span>
                        <strong>{{ $order->deliveryZone?->hub_name ?? 'QuickHub' }}</strong>
                    </div>
                    <div>
                        <span>Delivery zone</span>
                        <strong>{{ $order->deliveryZone?->name ?? '—' }}</strong>
                    </div>
                    <div>
                        <span>Customer</span>
                        <strong>{{ $order->user?->name ?? 'Guest' }}</strong>
                    </div>
                    <div>
                        <span>Contact</span>
                        <strong>{{ $order->user?->phone ?: ($order->user?->email ?? '—') }}</strong>
                    </div>
                    <div>
                        <span>Delivery mode</span>
                        <strong>{{ $order->delivery_type->label() }}</strong>
                    </div>
                    <div>
                        <span>Payment</span>
                        <strong>{{ $order->payment_method->label() }}</strong>
                    </div>
                    @if($order->deliverySlot)
                        <div>
                            <span>Scheduled window</span>
                            <strong>{{ $order->deliverySlot->slot_date->format('D, M j') }} · {{ $order->deliverySlot->time_window }}</strong>
                        </div>
                    @endif
                    @if($order->rider)
                        <div>
                            <span>Assigned rider</span>
                            <strong>{{ $order->rider->name }}</strong>
                        </div>
                    @endif
                </div>

                <div class="adm-section-label">Drop-off address</div>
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
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Order items</h3>
                        <p>{{ $order->items->sum('quantity') }} {{ Str::plural('unit', $order->items->sum('quantity')) }} to hand over.</p>
                    </div>
                </div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr><th>Product</th><th>Qty</th><th>Line total</th></tr>
                        </thead>
                        <tbody>
                            @forelse($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="adm-row-title">{{ $item->product_name }}</div>
                                        <div class="adm-row-sub">{{ $item->product_sku }}@if($item->unit_label) · {{ $item->unit_label }}@endif</div>
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td><strong>{{ format_egp($item->line_total) }}</strong></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="adm-empty">No line items recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Status timeline</h3>
                        <p>Latest updates on this delivery.</p>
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
                            <div>{{ $history->created_at?->format('M j, g:i A') }}</div>
                            @if($history->changedBy)
                                <div>{{ $history->changedBy->name }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 14px 0;">No status updates recorded yet.</p>
                @endforelse
            </section>
        </div>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Delivery progress</h3>
                        <p>Update the order as you ride.</p>
                    </div>
                </div>

                @if($isAssigned)
                    @php
                        $riderStatuses = [
                            \App\Enums\OrderStatus::OutForDelivery,
                            \App\Enums\OrderStatus::NearYou,
                            \App\Enums\OrderStatus::Delivered,
                        ];
                        $availableStatuses = array_values(array_filter(
                            $riderStatuses,
                            fn (\App\Enums\OrderStatus $status) => $order->status->canTransitionTo($status),
                        ));
                    @endphp

                    @if(empty($availableStatuses))
                        <p class="adm-muted" style="font-size: 13px;">
                            This delivery is {{ strtolower($order->status->label()) }} and needs no further rider updates.
                        </p>
                    @else
                        <form method="POST" action="{{ route('rider.deliveries.status', $order) }}">
                            @csrf
                            <div class="adm-field">
                                <label class="adm-label" for="rider-order-status">Next status</label>
                                <select id="rider-order-status" name="status" class="adm-select">
                                    @foreach($availableStatuses as $nextStatus)
                                        <option value="{{ $nextStatus->value }}" @selected(old('status') === $nextStatus->value)>{{ $nextStatus->label() }}</option>
                                    @endforeach
                                </select>
                                @error('status')<span class="adm-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="rider-order-note">Note <span class="adm-muted">(optional)</span></label>
                                <input id="rider-order-note" type="text" name="note" value="{{ old('note') }}" maxlength="255" placeholder="e.g. Arrived at building entrance" class="adm-input">
                                @error('note')<span class="adm-error">{{ $message }}</span>@enderror
                            </div>
                            <button type="submit" class="adm-btn adm-btn-primary">Update delivery</button>
                        </form>
                    @endif
                @else
                    <p class="adm-muted" style="font-size: 13px;">
                        Claim this delivery to update its progress. Only the rider assigned to an order can change its status.
                    </p>
                @endif
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>Payment &amp; tip</h3>
                    </div>
                </div>
                <div class="adm-payment-rows">
                    <div><span class="adm-muted">Order total</span><span>{{ format_egp($order->total) }}</span></div>
                    <div><span class="adm-muted">Delivery fee</span><span>{{ $order->delivery_fee > 0 ? format_egp($order->delivery_fee) : 'Free' }}</span></div>
                    <div><span class="adm-muted">Rider tip</span><span>{{ $order->tip_amount > 0 ? format_egp($order->tip_amount) : '—' }}</span></div>
                    <div class="adm-payment-total"><strong>Collect / prepaid</strong><strong>{{ $order->payment_method->label() }}</strong></div>
                </div>
            </section>
        </div>
    </div>
@endsection
