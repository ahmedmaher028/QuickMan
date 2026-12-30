@extends('layouts.admin')
@section('title', __('admin/orders/show.title', ['order' => $order->order_number]))
@section('section', __('admin/orders/show.section'))
@section('heading', __('admin/orders/show.heading', ['order' => $order->order_number]))

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('admin.orders.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm">
            <x-icon name="arrow-right" :size="14" class="icon-back" /> {{ __('admin/orders/show.back') }}
        </a>
    </div>

    <div class="adm-detail-head">
        <div>
            <h2>{{ __('admin/orders/show.order_heading', ['order' => $order->order_number]) }}</h2>
            <p>
                {{ __('admin/orders/show.placed', ['date' => format_local_datetime($order->created_at, true)]) }}
                · {{ $order->user?->name }}
                @if($order->deliveryZone)
                    · {{ $order->deliveryZone->displayName() }}
                @endif
            </p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $order->payment_status->color() }}">{{ __('admin/orders/show.payment_badge', ['status' => $order->payment_status->label()]) }}</span>
            <span class="badge badge-{{ $order->status->color() }}" style="padding: 6px 10px; font-size: 12px;">{{ $order->status->label() }}</span>
        </div>
    </div>

    <div class="adm-grid-main">
        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('admin/orders/show.line_items') }}</h3>
                        <p>{{ $order->items->sum('quantity') === 1 ? __('admin/orders/show.unit_count_one', ['count' => $order->items->sum('quantity')]) : __('admin/orders/show.unit_count_many', ['count' => $order->items->sum('quantity')]) }}</p>
                    </div>
                </div>

                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr><th>{{ __('admin/orders/show.product') }}</th><th>{{ __('admin/orders/show.qty') }}</th><th>{{ __('admin/orders/show.unit_price') }}</th><th>{{ __('admin/orders/show.line_total') }}</th></tr>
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
                                <tr>
                                    <td colspan="4" class="adm-empty">{{ __('admin/orders/show.no_line_items') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="adm-section-label" style="margin-top: 18px;">{{ __('admin/orders/show.payment_breakdown') }}</div>
                <div style="display: flex; flex-direction: column; gap: 6px; font-size: 13px; max-width: 340px; margin-inline-start: auto;">
                    <div style="display: flex; justify-content: space-between;">
                        <span class="adm-muted">{{ __('admin/orders/show.subtotal') }}</span>
                        <span>{{ format_egp($order->subtotal) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div style="display: flex; justify-content: space-between;">
                            <span class="adm-muted">{{ __('admin/orders/show.discount') }} @if($order->coupon_code) ({{ $order->coupon_code }}) @endif</span>
                            <span class="adm-text-success">−{{ format_egp($order->discount_amount) }}</span>
                        </div>
                    @endif
                    @if($order->subscription_discount_amount > 0)
                        <div style="display: flex; justify-content: space-between;">
                            <span class="adm-muted">{{ __('admin/orders/show.membership_discount') }} @if($order->subscription?->plan) ({{ $order->subscription->plan->displayName() }}) @endif</span>
                            <span class="adm-text-success">−{{ format_egp($order->subscription_discount_amount) }}</span>
                        </div>
                    @endif
                    <div style="display: flex; justify-content: space-between;">
                        <span class="adm-muted">{{ __('admin/orders/show.delivery_fee') }}</span>
                        <span>{{ $order->delivery_fee > 0 ? format_egp($order->delivery_fee) : __('common.free') }}</span>
                    </div>
                    @if($order->tax_amount > 0)
                        <div style="display: flex; justify-content: space-between;">
                            <span class="adm-muted">{{ __('admin/orders/show.vat') }}</span>
                            <span>{{ format_egp($order->tax_amount) }}</span>
                        </div>
                    @endif
                    @if($order->tip_amount > 0)
                        <div style="display: flex; justify-content: space-between;">
                            <span class="adm-muted">{{ __('admin/orders/show.rider_tip') }}</span>
                            <span>{{ format_egp($order->tip_amount) }}</span>
                        </div>
                    @endif
                    <div style="display: flex; justify-content: space-between; border-top: 1px solid var(--adm-border); padding-top: 8px; margin-top: 4px;">
                        <strong>{{ __('admin/orders/show.total') }}</strong>
                        <strong style="font-size: 16px;">{{ format_egp($order->total) }}</strong>
                    </div>
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('admin/orders/show.status_timeline') }}</h3>
                        <p>{{ __('admin/orders/show.status_timeline_sub') }}</p>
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
                    <p class="adm-empty" style="padding: 16px 0;">{{ __('admin/orders/show.no_status_updates') }}</p>
                @endforelse
            </section>
        </div>

        <div class="adm-stack">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('admin/orders/show.update_status') }}</h3>
                        <p>{{ __('admin/orders/show.update_status_sub') }}</p>
                    </div>
                </div>

                @php $allowedTransitions = $order->status->allowedTransitions(); @endphp
                @if(empty($allowedTransitions))
                    <p class="adm-muted" style="font-size: 13px;">
                        {{ __('admin/orders/show.terminal_state', ['status' => $order->status->label()]) }}
                    </p>
                @else
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf
                        <div class="adm-field">
                            <label class="adm-label" for="order-status">{{ __('admin/orders/show.next_status') }}</label>
                            <select id="order-status" name="status" class="adm-select">
                                @foreach($allowedTransitions as $nextStatus)
                                    <option value="{{ $nextStatus->value }}" @selected(old('status') === $nextStatus->value)>{{ $nextStatus->label() }}</option>
                                @endforeach
                            </select>
                            @error('status')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="adm-field">
                            <label class="adm-label" for="order-note">{{ __('admin/orders/show.internal_note') }} <span class="adm-muted">{{ __('admin/orders/show.optional') }}</span></label>
                            <input id="order-note" type="text" name="note" value="{{ old('note') }}" maxlength="255" placeholder="{{ __('admin/orders/show.note_placeholder') }}" class="adm-input">
                            @error('note')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="adm-btn adm-btn-primary">{{ __('admin/orders/show.save_status') }}</button>
                    </form>
                @endif
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('admin/orders/show.rider_assignment') }}</h3>
                        <p>
                            @if($order->rider)
                                {!! __('admin/orders/show.assigned_to', ['name' => '<strong>'.e($order->rider->name).'</strong>']) !!}
                            @else
                                {{ __('admin/orders/show.no_rider') }}
                            @endif
                        </p>
                    </div>
                </div>

                @if($riders->isEmpty())
                    <p class="adm-muted" style="font-size: 13px;">{{ __('admin/orders/show.no_riders') }}</p>
                @else
                    <form method="POST" action="{{ route('admin.orders.rider', $order) }}">
                        @csrf
                        <div class="adm-field">
                            <label class="adm-label" for="rider_id">{{ __('admin/orders/show.rider_label') }}</label>
                            <select id="rider_id" name="rider_id" class="adm-select">
                                @foreach($riders as $rider)
                                    <option value="{{ $rider->id }}" @selected((int) old('rider_id', $order->rider_id) === $rider->id)>
                                        {{ $rider->name }}@if($rider->phone) · {{ $rider->phone }}@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('rider_id')<span class="adm-error">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="adm-btn adm-btn-primary">{{ __('admin/orders/show.assign_rider') }}</button>
                    </form>
                @endif
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3>{{ __('admin/orders/show.customer_delivery') }}</h3>
                    </div>
                </div>

                <div class="adm-dl">
                    <div>
                        <span>{{ __('admin/orders/show.customer') }}</span>
                        <strong>{{ $order->user?->name ?? __('admin/orders/show.guest') }}</strong>
                    </div>
                    <div>
                        <span>{{ __('admin/orders/show.contact') }}</span>
                        <strong>{{ $order->user?->phone ?: $order->user?->email }}</strong>
                    </div>
                    <div>
                        <span>{{ __('admin/orders/show.delivery_mode') }}</span>
                        <strong>{{ $order->delivery_type->label() }}</strong>
                    </div>
                    <div>
                        <span>{{ __('admin/orders/show.hub') }}</span>
                        <strong>{{ $order->deliveryZone?->displayHubName() }} · {{ $order->deliveryZone?->displayName() }}</strong>
                    </div>
                    @if($order->deliverySlot)
                        <div>
                            <span>{{ __('admin/orders/show.scheduled_window') }}</span>
                            <strong>{{ $order->deliverySlot->slot_date->translatedFormat('D, M j') }} · {{ $order->deliverySlot->time_window }}</strong>
                        </div>
                    @endif
                    <div>
                        <span>{{ __('admin/orders/show.payment_method') }}</span>
                        <strong>{{ $order->payment_method->label() }}</strong>
                    </div>
                </div>

                <div class="adm-section-label">{{ __('admin/orders/show.delivery_address') }}</div>
                <p style="font-size: 13px; color: var(--adm-ink-soft);">
                    {{ $order->displayShippingAddress() ?? __('admin/orders/show.address_unavailable') }}
                </p>

                @if($order->leave_at_door)
                    <div style="margin-top: 10px;">
                        <span class="badge badge-teal">{{ __('admin/orders/show.leave_at_door') }}</span>
                    </div>
                @endif

                @if($order->notes)
                    <div class="adm-section-label">{{ __('admin/orders/show.customer_instructions') }}</div>
                    <p style="font-size: 13px; color: var(--adm-ink-soft);">{{ $order->notes }}</p>
                @endif

                @if($order->cancellation_reason)
                    <div class="adm-section-label">{{ __('admin/orders/show.cancellation_reason') }}</div>
                    <p class="adm-text-danger" style="font-size: 13px;">{{ $order->displayCancellationReason() }}</p>
                @endif
            </section>
        </div>
    </div>
@endsection
