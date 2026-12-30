@extends('layouts.store')
@section('title', __('account/order-show.title', ['order' => $order->order_number]))

@section('content')
    <nav class="breadcrumbs" aria-label="{{ __('account/order-show.breadcrumb_aria') }}">
        <a href="{{ route('account.index') }}">{{ __('account/order-show.account') }}</a>
        <span class="sep">/</span>
        <a href="{{ route('orders.index') }}">{{ __('account/order-show.orders') }}</a>
        <span class="sep">/</span>
        <strong>{{ $order->order_number }}</strong>
    </nav>

    <div class="page-head">
        <div>
            <h1>{{ __('account/order-show.heading', ['order' => $order->order_number]) }}</h1>
            <p>{{ __('account/order-show.placed', ['date' => format_local_datetime($order->created_at, true)]) }}</p>
        </div>
        <div class="account-actions">
            <span class="badge badge-{{ $order->status->color() }}" style="padding: 7px 12px; font-size: 12.5px;">{{ $order->status->label() }}</span>
            <form method="POST" action="{{ route('orders.reorder', $order) }}">
                @csrf
                <button type="submit" class="btn btn-dark btn-sm">{{ __('account/order-show.reorder_items') }}</button>
            </form>
            @if($order->canBeCancelledByCustomer())
                <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('{{ __('account/order-show.cancel_confirm', ['order' => $order->order_number]) }}');">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">{{ __('account/order-show.cancel_order') }}</button>
                </form>
            @endif
        </div>
    </div>

    @if($order->status->isTerminal())
        <div class="alert alert-info" style="margin-bottom: 18px;">
            <span>
                @if($order->status->value === 'delivered')
                    {{ __('account/order-show.delivered_notice', ['time' => $order->delivered_at?->diffForHumans() ?? __('account/order-show.recently')]) }}
                @elseif($order->status->value === 'cancelled')
                    {{ __('account/order-show.cancelled_notice', ['time' => $order->cancelled_at?->diffForHumans() ?? __('account/order-show.recently')]) }}@if($order->cancellation_reason) — {{ $order->displayCancellationReason() }}@endif.
                @else
                    {{ __('account/order-show.refunded_notice') }}
                @endif
            </span>
        </div>
    @endif

    @php
        $pipelineSteps = \App\Enums\OrderStatus::pipelineSteps();
        $timestamps = $order->statusTimestamps();
        $currentStep = $order->status->step();
        $isExceptionStatus = in_array($order->status, [\App\Enums\OrderStatus::Cancelled, \App\Enums\OrderStatus::Refunded], true);
    @endphp

    <section class="panel order-stepper-panel" aria-label="{{ __('account/order-show.order_progress') }}">
        <div class="order-stepper-head">
            <div>
                <h2 class="card-title" style="margin-bottom: 2px;">{{ __('account/order-show.order_progress') }}</h2>
                <p style="color: var(--qm-muted); font-size: 13px; margin: 0;">
                    @if($isExceptionStatus)
                        {{ __('account/order-show.exception_status', ['status' => $order->status === \App\Enums\OrderStatus::Refunded ? __('account/order-show.status_refunded') : __('account/order-show.status_cancelled')]) }}
                    @else
                        {{ __('account/order-show.step_of', ['step' => $currentStep, 'total' => count($pipelineSteps), 'status' => $order->status->label()]) }}
                    @endif
                </p>
            </div>
            <span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span>
        </div>

        <ol class="order-stepper {{ $isExceptionStatus ? 'is-stopped' : '' }}">
            @foreach($pipelineSteps as $step)
                @php
                    $stepNumber = $step->step();
                    $isDone = ! $isExceptionStatus && $currentStep > $stepNumber;
                    $isCurrent = ! $isExceptionStatus && $currentStep === $stepNumber;
                    $stepTime = $timestamps[$step->value] ?? null;
                @endphp
                <li class="order-step {{ $isDone ? 'is-done' : '' }} {{ $isCurrent ? 'is-current' : '' }}">
                    <span class="order-step-dot">
                        @if($isDone)
                            <x-icon name="check" :size="13" />
                        @else
                            {{ $stepNumber }}
                        @endif
                    </span>
                    <div class="order-step-body">
                        <strong>{{ $step->label() }}</strong>
                        @if($stepTime)
                            <span>{{ $stepTime->translatedFormat('M j, g:i A') }}</span>
                        @elseif($isCurrent)
                            <span>{{ __('account/order-show.in_progress') }}</span>
                        @else
                            <span>{{ __('account/order-show.pending') }}</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <div class="two-col">
        <div style="display: flex; flex-direction: column; gap: 18px;">
            <section class="panel order-items-card table-wrap">
                <h2 class="card-title">{{ __('account/order-show.items') }}</h2>
                <table class="data-table">
                    <thead>
                        <tr><th>{{ __('account/order-show.product') }}</th><th>{{ __('account/order-show.qty') }}</th><th>{{ __('account/order-show.unit_price') }}</th><th>{{ __('account/order-show.total') }}</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->displayProductName() }}</strong>
                                    @if($item->unit_label)
                                        <div class="list-row-sub">{{ $item->displayUnitLabel() }}</div>
                                    @endif
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ format_egp($item->unit_price) }}</td>
                                <td><strong>{{ format_egp($item->line_total) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>

            <section class="panel card timeline">
                <h2 class="timeline-title">{{ __('account/order-show.timeline_title') }}</h2>
                @if($order->statusHistories->isEmpty())
                    <p style="color: var(--qm-muted); font-size: 13px;">{{ __('account/order-show.no_timeline') }}</p>
                @else
                    <div class="timeline-list">
                        @foreach($order->statusHistories as $entry)
                            <div class="timeline-item">
                                <span class="badge badge-{{ $entry->to_status->color() }}">{{ $entry->to_status->label() }}</span>
                                @if($entry->note)
                                    <p>{{ $entry->displayNote() }}</p>
                                @endif
                                <span class="timeline-time">
                                    {{ $entry->created_at?->translatedFormat('M j, g:i A') }}
                                    @if($entry->changedBy)
                                        · {{ $entry->changedBy->name }}
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <aside style="display: flex; flex-direction: column; gap: 18px;">
            <section class="panel card">
                <h2 class="card-title">{{ __('account/order-show.delivery_details') }}</h2>
                <div class="order-info-list">
                    <div>
                        <span style="color: var(--qm-muted); display: block; font-size: 12px;">{{ __('account/order-show.address') }}</span>
                        <strong>{{ $order->displayShippingAddress() ?? __('account/order-show.not_available') }}</strong>
                    </div>
                    <div>
                        <span style="color: var(--qm-muted); display: block; font-size: 12px;">{{ __('account/order-show.hub') }}</span>
                        <strong>{{ $order->deliveryZone?->displayHubName() }} · {{ $order->deliveryZone?->displayName() }}</strong>
                    </div>
                    <div>
                        <span style="color: var(--qm-muted); display: block; font-size: 12px;">{{ __('account/order-show.delivery_mode') }}</span>
                        <strong>{{ $order->delivery_type->label() }}</strong>
                    </div>
                    @if($order->deliverySlot)
                        <div>
                            <span style="color: var(--qm-muted); display: block; font-size: 12px;">{{ __('account/order-show.scheduled_window') }}</span>
                            <strong>{{ $order->deliverySlot->slot_date->translatedFormat('D, M j') }} · {{ $order->deliverySlot->time_window }}</strong>
                        </div>
                    @endif
                    @if($order->rider)
                        <div>
                            <span style="color: var(--qm-muted); display: block; font-size: 12px;">{{ __('account/order-show.rider') }}</span>
                            <strong>{{ $order->rider->name }}@if($order->rider->phone) · {{ $order->rider->phone }}@endif</strong>
                        </div>
                    @endif
                    @if($order->notes)
                        <div>
                            <span style="color: var(--qm-muted); display: block; font-size: 12px;">{{ __('account/order-show.instructions') }}</span>
                            <span>{{ $order->notes }}</span>
                        </div>
                    @endif
                    @if($order->leave_at_door)
                        <span class="badge badge-teal" style="width: fit-content;">{{ __('account/order-show.leave_at_door') }}</span>
                    @endif
                </div>
            </section>

            <section class="panel summary-card" style="position: static;">
                <h2 class="summary-title">{{ __('account/order-show.payment_summary') }}</h2>
                <div class="order-info-list">
                    <div style="display: flex; justify-content: space-between;">
                        <span>{{ __('account/order-show.payment_method') }}</span>
                        <strong>{{ $order->payment_method->label() }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>{{ __('account/order-show.payment_status') }}</span>
                        <span class="badge badge-{{ $order->payment_status->color() }}">{{ $order->payment_status->label() }}</span>
                    </div>
                </div>

                <div class="summary-rows">
                    <div class="summary-row">
                        <span>{{ __('account/order-show.subtotal') }}</span>
                        <span>{{ format_egp($order->subtotal) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="summary-row discount">
                            <span>{{ __('account/order-show.discount') }} @if($order->coupon_code) ({{ $order->coupon_code }}) @endif</span>
                            <span>-{{ format_egp($order->discount_amount) }}</span>
                        </div>
                    @endif
                    @if($order->subscription_discount_amount > 0)
                        <div class="summary-row discount">
                            <span>{{ __('account/order-show.membership_discount') }} @if($order->subscription?->plan) ({{ $order->subscription->plan->displayName() }}) @endif</span>
                            <span>-{{ format_egp($order->subscription_discount_amount) }}</span>
                        </div>
                    @endif
                    <div class="summary-row">
                        <span>{{ __('account/order-show.delivery_fee') }}</span>
                        <span>{{ $order->delivery_fee > 0 ? format_egp($order->delivery_fee) : __('account/order-show.free') }}</span>
                    </div>
                    @if($order->tax_amount > 0)
                        <div class="summary-row">
                            <span>{{ __('account/order-show.vat') }}</span>
                            <span>{{ format_egp($order->tax_amount) }}</span>
                        </div>
                    @endif
                    @if($order->tip_amount > 0)
                        <div class="summary-row">
                            <span>{{ __('account/order-show.rider_tip') }}</span>
                            <span>{{ format_egp($order->tip_amount) }}</span>
                        </div>
                    @endif
                    <div class="summary-total">
                        <span>{{ __('account/order-show.total') }}</span>
                        <strong>{{ format_egp($order->total) }}</strong>
                    </div>
                </div>

                @if($order->cashback_earned > 0)
                    <div class="cashback-note">
                        <x-icon name="sparkles" :size="15" />
                        {{ __('account/order-show.cashback_note', ['amount' => format_egp($order->cashback_earned)]) }}
                    </div>
                @endif
            </section>
        </aside>
    </div>
@endsection
