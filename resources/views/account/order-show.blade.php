@extends('layouts.store')
@section('title', 'Order '.$order->order_number.' — QuickMan')

@section('content')
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('account.index') }}">Account</a>
        <span class="sep">/</span>
        <a href="{{ route('orders.index') }}">Orders</a>
        <span class="sep">/</span>
        <strong>{{ $order->order_number }}</strong>
    </nav>

    <div class="page-head">
        <div>
            <h1>Order {{ $order->order_number }}</h1>
            <p>Placed {{ $order->created_at?->format('F j, Y \a\t g:i A') }}</p>
        </div>
        <div class="account-actions">
            <span class="badge badge-{{ $order->status->color() }}" style="padding: 7px 12px; font-size: 12.5px;">{{ $order->status->label() }}</span>
            <form method="POST" action="{{ route('orders.reorder', $order) }}">
                @csrf
                <button type="submit" class="btn btn-dark btn-sm">Reorder items</button>
            </form>
            @if($order->canBeCancelledByCustomer())
                <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Cancel order {{ $order->order_number }}?');">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Cancel order</button>
                </form>
            @endif
        </div>
    </div>

    @if($order->status->isTerminal())
        <div class="alert alert-info" style="margin-bottom: 18px;">
            <span>
                @if($order->status->value === 'delivered')
                    This order was delivered {{ $order->delivered_at?->diffForHumans() ?? 'recently' }}.
                @elseif($order->status->value === 'cancelled')
                    This order was cancelled {{ $order->cancelled_at?->diffForHumans() ?? 'recently' }}@if($order->cancellation_reason) — {{ $order->cancellation_reason }}@endif.
                @else
                    This order has been refunded.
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

    <section class="panel order-stepper-panel" aria-label="Order progress">
        <div class="order-stepper-head">
            <div>
                <h2 class="card-title" style="margin-bottom: 2px;">Order progress</h2>
                <p style="color: var(--qm-muted); font-size: 13px; margin: 0;">
                    @if($isExceptionStatus)
                        This order was {{ $order->status === \App\Enums\OrderStatus::Refunded ? 'refunded' : 'cancelled' }} and is no longer in the delivery pipeline.
                    @else
                        Step {{ $currentStep }} of {{ count($pipelineSteps) }} · {{ $order->status->label() }}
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
                            <span>{{ $stepTime->format('M j, g:i A') }}</span>
                        @elseif($isCurrent)
                            <span>In progress</span>
                        @else
                            <span>Pending</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <div class="two-col">
        <div style="display: flex; flex-direction: column; gap: 18px;">
            <section class="panel order-items-card table-wrap">
                <h2 class="card-title">Items</h2>
                <table class="data-table">
                    <thead>
                        <tr><th>Product</th><th>Qty</th><th>Unit price</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->product_name }}</strong>
                                    @if($item->unit_label)
                                        <div class="list-row-sub">{{ $item->unit_label }}</div>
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
                <h2 class="timeline-title">Order timeline</h2>
                @if($order->statusHistories->isEmpty())
                    <p style="color: var(--qm-muted); font-size: 13px;">No status updates recorded yet.</p>
                @else
                    <div class="timeline-list">
                        @foreach($order->statusHistories as $entry)
                            <div class="timeline-item">
                                <span class="badge badge-{{ $entry->to_status->color() }}">{{ $entry->to_status->label() }}</span>
                                @if($entry->note)
                                    <p>{{ $entry->note }}</p>
                                @endif
                                <span class="timeline-time">
                                    {{ $entry->created_at?->format('M j, g:i A') }}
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
                <h2 class="card-title">Delivery details</h2>
                <div class="order-info-list">
                    <div>
                        <span style="color: var(--qm-muted); display: block; font-size: 12px;">Address</span>
                        <strong>{{ $order->shipping_snapshot['formatted'] ?? $order->address?->formatted_address ?? 'Not available' }}</strong>
                    </div>
                    <div>
                        <span style="color: var(--qm-muted); display: block; font-size: 12px;">Hub</span>
                        <strong>{{ $order->deliveryZone?->hub_name }} · {{ $order->deliveryZone?->name }}</strong>
                    </div>
                    <div>
                        <span style="color: var(--qm-muted); display: block; font-size: 12px;">Delivery mode</span>
                        <strong>{{ $order->delivery_type->label() }}</strong>
                    </div>
                    @if($order->deliverySlot)
                        <div>
                            <span style="color: var(--qm-muted); display: block; font-size: 12px;">Scheduled window</span>
                            <strong>{{ $order->deliverySlot->slot_date->format('D, M j') }} · {{ $order->deliverySlot->time_window }}</strong>
                        </div>
                    @endif
                    @if($order->rider)
                        <div>
                            <span style="color: var(--qm-muted); display: block; font-size: 12px;">Rider</span>
                            <strong>{{ $order->rider->name }}@if($order->rider->phone) · {{ $order->rider->phone }}@endif</strong>
                        </div>
                    @endif
                    @if($order->notes)
                        <div>
                            <span style="color: var(--qm-muted); display: block; font-size: 12px;">Instructions</span>
                            <span>{{ $order->notes }}</span>
                        </div>
                    @endif
                    @if($order->leave_at_door)
                        <span class="badge badge-teal" style="width: fit-content;">Leave at door</span>
                    @endif
                </div>
            </section>

            <section class="panel summary-card" style="position: static;">
                <h2 class="summary-title">Payment summary</h2>
                <div class="order-info-list">
                    <div style="display: flex; justify-content: space-between;">
                        <span>Payment method</span>
                        <strong>{{ $order->payment_method->label() }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Payment status</span>
                        <span class="badge badge-{{ $order->payment_status->color() }}">{{ $order->payment_status->label() }}</span>
                    </div>
                </div>

                <div class="summary-rows">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>{{ format_egp($order->subtotal) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="summary-row discount">
                            <span>Discount @if($order->coupon_code) ({{ $order->coupon_code }}) @endif</span>
                            <span>-{{ format_egp($order->discount_amount) }}</span>
                        </div>
                    @endif
                    @if($order->subscription_discount_amount > 0)
                        <div class="summary-row discount">
                            <span>Membership discount @if($order->subscription?->plan) ({{ $order->subscription->plan->name }}) @endif</span>
                            <span>-{{ format_egp($order->subscription_discount_amount) }}</span>
                        </div>
                    @endif
                    <div class="summary-row">
                        <span>Delivery fee</span>
                        <span>{{ $order->delivery_fee > 0 ? format_egp($order->delivery_fee) : 'Free' }}</span>
                    </div>
                    @if($order->tax_amount > 0)
                        <div class="summary-row">
                            <span>VAT</span>
                            <span>{{ format_egp($order->tax_amount) }}</span>
                        </div>
                    @endif
                    @if($order->tip_amount > 0)
                        <div class="summary-row">
                            <span>Rider tip</span>
                            <span>{{ format_egp($order->tip_amount) }}</span>
                        </div>
                    @endif
                    <div class="summary-total">
                        <span>Total</span>
                        <strong>{{ format_egp($order->total) }}</strong>
                    </div>
                </div>

                @if($order->cashback_earned > 0)
                    <div class="cashback-note">
                        <x-icon name="sparkles" :size="15" />
                        {{ format_egp($order->cashback_earned) }} added to your QuickWallet.
                    </div>
                @endif
            </section>
        </aside>
    </div>
@endsection
