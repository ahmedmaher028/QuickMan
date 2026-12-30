@extends('layouts.rider')
@section('title', __('rider/deliveries/show.title', ['order' => $order->order_number]))
@section('section', __('rider/deliveries/show.section'))
@section('heading', __('rider/deliveries/show.heading', ['order' => $order->order_number]))

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('rider.deliveries.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
            <x-icon name="arrow-right" :size="14" class="icon-back" /> {{ __('rider/deliveries/show.back_to_deliveries') }}
        </a>
    </div>

    <div class="adm-detail-head">
        <div>
            <h2>{{ __('rider/deliveries/show.order_heading', ['order' => $order->order_number]) }}</h2>
            <p>
                {{ $order->user?->name ?? __('rider/deliveries/show.customer') }}
                @if($order->deliveryZone)
                    · {{ $order->deliveryZone->displayName() }} ({{ $order->deliveryZone->displayHubName() }})
                @endif
                · {{ format_egp($order->total, false) }}
            </p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $order->payment_status->color() }}">{{ __('rider/deliveries/show.payment_badge', ['status' => $order->payment_status->label()]) }}</span>
            <span class="badge badge-{{ $order->status->color() }}" style="padding: 6px 10px; font-size: 12px;">{{ $order->status->label() }}</span>
        </div>
    </div>

    @if($isAvailable && ! $isAssigned)
        <section class="adm-card" style="margin-bottom: 16px;">
            <div class="adm-card-head" style="margin-bottom: 8px;">
                <div>
                    <h3>{{ __('rider/deliveries/show.available_claim_heading') }}</h3>
                    <p>{{ __('rider/deliveries/show.available_claim_note') }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('rider.deliveries.claim', $order) }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-primary">
                    <x-icon name="bike" :size="15" /> {{ __('rider/deliveries/show.claim_delivery') }}
                </button>
            </form>
        </section>
    @endif

    <div class="adm-grid-main">
        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('rider/deliveries/show.pickup_dropoff') }}</h3>
                        <p>{{ __('rider/deliveries/show.pickup_dropoff_note') }}</p>
                    </div>
                </div>

                <div class="adm-dl">
                    <div>
                        <span>{{ __('rider/deliveries/show.pickup_hub') }}</span>
                        <strong>{{ $order->deliveryZone?->displayHubName() ?? __('rider/deliveries/show.quickhub') }}</strong>
                    </div>
                    <div>
                        <span>{{ __('rider/deliveries/show.delivery_zone') }}</span>
                        <strong>{{ $order->deliveryZone?->displayName() ?? '—' }}</strong>
                    </div>
                    <div>
                        <span>{{ __('rider/deliveries/show.customer') }}</span>
                        <strong>{{ $order->user?->name ?? __('rider/deliveries/show.guest') }}</strong>
                    </div>
                    <div>
                        <span>{{ __('rider/deliveries/show.contact') }}</span>
                        <strong>{{ $order->user?->phone ?: ($order->user?->email ?? '—') }}</strong>
                    </div>
                    <div>
                        <span>{{ __('rider/deliveries/show.delivery_mode') }}</span>
                        <strong>{{ $order->delivery_type->label() }}</strong>
                    </div>
                    <div>
                        <span>{{ __('rider/deliveries/show.payment') }}</span>
                        <strong>{{ $order->payment_method->label() }}</strong>
                    </div>
                    @if($order->deliverySlot)
                        <div>
                            <span>{{ __('rider/deliveries/show.scheduled_window') }}</span>
                            <strong>{{ $order->deliverySlot->slot_date->translatedFormat('D, M j') }} · {{ $order->deliverySlot->time_window }}</strong>
                        </div>
                    @endif
                    @if($order->rider)
                        <div>
                            <span>{{ __('rider/deliveries/show.assigned_rider') }}</span>
                            <strong>{{ $order->rider->name }}</strong>
                        </div>
                    @endif
                </div>

                <div class="adm-section-label">{{ __('rider/deliveries/show.dropoff_address') }}</div>
                <p style="font-size: 13px; color: var(--adm-ink-soft);">
                    {{ $order->displayShippingAddress() ?? __('rider/deliveries/show.address_unavailable') }}
                </p>

                @if($order->leave_at_door)
                    <div style="margin-top: 10px;">
                        <span class="badge badge-teal">{{ __('rider/deliveries/show.leave_at_door') }}</span>
                    </div>
                @endif

                @if($order->notes)
                    <div class="adm-section-label">{{ __('rider/deliveries/show.customer_instructions') }}</div>
                    <p style="font-size: 13px; color: var(--adm-ink-soft);">{{ $order->notes }}</p>
                @endif
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('rider/deliveries/show.order_items') }}</h3>
                        <p>{{ $order->items->sum('quantity') === 1 ? __('rider/deliveries/show.unit_count_one', ['count' => $order->items->sum('quantity')]) : __('rider/deliveries/show.unit_count_many', ['count' => $order->items->sum('quantity')]) }}</p>
                    </div>
                </div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr><th>{{ __('rider/deliveries/show.product') }}</th><th>{{ __('rider/deliveries/show.qty') }}</th><th>{{ __('rider/deliveries/show.line_total') }}</th></tr>
                        </thead>
                        <tbody>
                            @forelse($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="adm-row-title">{{ $item->displayProductName() }}</div>
                                        <div class="adm-row-sub">{{ $item->product_sku }}@if($item->unit_label) · {{ $item->displayUnitLabel() }}@endif</div>
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td><strong>{{ format_egp($item->line_total) }}</strong></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="adm-empty">{{ __('rider/deliveries/show.no_line_items') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('rider/deliveries/show.status_timeline') }}</h3>
                        <p>{{ __('rider/deliveries/show.status_timeline_note') }}</p>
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
                            <div>{{ $history->created_at?->translatedFormat('M j, g:i A') }}</div>
                            @if($history->changedBy)
                                <div>{{ $history->changedBy->name }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="adm-empty" style="padding: 14px 0;">{{ __('rider/deliveries/show.no_status_updates') }}</p>
                @endforelse
            </section>
        </div>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('rider/deliveries/show.delivery_progress') }}</h3>
                        <p>{{ __('rider/deliveries/show.delivery_progress_note') }}</p>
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
                            {{ __('rider/deliveries/show.no_further_updates', ['status' => $order->status->label()]) }}
                        </p>
                    @else
                        <form method="POST" action="{{ route('rider.deliveries.status', $order) }}">
                            @csrf
                            <div class="adm-field">
                                <label class="adm-label" for="rider-order-status">{{ __('rider/deliveries/show.next_status') }}</label>
                                <select id="rider-order-status" name="status" class="adm-select">
                                    @foreach($availableStatuses as $nextStatus)
                                        <option value="{{ $nextStatus->value }}" @selected(old('status') === $nextStatus->value)>{{ $nextStatus->label() }}</option>
                                    @endforeach
                                </select>
                                @error('status')<span class="adm-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="rider-order-note">{{ __('rider/deliveries/show.note_label') }} <span class="adm-muted">{{ __('rider/deliveries/show.optional') }}</span></label>
                                <input id="rider-order-note" type="text" name="note" value="{{ old('note') }}" maxlength="255" placeholder="{{ __('rider/deliveries/show.note_placeholder') }}" class="adm-input">
                                @error('note')<span class="adm-error">{{ $message }}</span>@enderror
                            </div>
                            <button type="submit" class="adm-btn adm-btn-primary">{{ __('rider/deliveries/show.update_delivery') }}</button>
                        </form>
                    @endif
                @else
                    <p class="adm-muted" style="font-size: 13px;">
                        {{ __('rider/deliveries/show.claim_to_update') }}
                    </p>
                @endif
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('rider/deliveries/show.payment_tip') }}</h3>
                    </div>
                </div>
                <div class="adm-payment-rows">
                    <div><span class="adm-muted">{{ __('rider/deliveries/show.order_total') }}</span><span>{{ format_egp($order->total) }}</span></div>
                    <div><span class="adm-muted">{{ __('rider/deliveries/show.delivery_fee') }}</span><span>{{ $order->delivery_fee > 0 ? format_egp($order->delivery_fee) : __('common.free') }}</span></div>
                    <div><span class="adm-muted">{{ __('rider/deliveries/show.rider_tip') }}</span><span>{{ $order->tip_amount > 0 ? format_egp($order->tip_amount) : '—' }}</span></div>
                    <div class="adm-payment-total"><strong>{{ __('rider/deliveries/show.collect_prepaid') }}</strong><strong>{{ $order->payment_method->label() }}</strong></div>
                </div>
            </section>
        </div>
    </div>
@endsection
