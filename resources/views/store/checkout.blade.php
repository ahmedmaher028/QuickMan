@extends('layouts.store')
@section('title', 'Checkout — QuickMan')

@section('content')
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <a href="{{ route('cart.index') }}">Cart</a>
        <span class="sep">/</span>
        <strong>Checkout</strong>
    </nav>

    <div class="page-head">
        <div>
            <h1>Checkout</h1>
            <p>Confirm your delivery details and place the order.</p>
        </div>
    </div>

    @if($addresses->isEmpty())
        <div class="alert alert-warning" style="margin-bottom: 18px;">
            <span>
                You need a saved delivery address before placing an order.
                <a href="{{ route('account.index') }}" style="font-weight: 800; text-decoration: underline;">Add an address in your account</a>
                and come back.
            </span>
        </div>
    @endif

    @include('store.partials.location-picker', ['compact' => true, 'showHeading' => false, 'prefix' => 'checkout'])

    <form method="POST" action="{{ route('checkout.store') }}" class="checkout-layout">
        @csrf
        <div class="checkout-main">
            <section class="panel checkout-card">
                <div class="checkout-step-head">
                    <span class="step-number">1</span>
                    <h2>Delivery address</h2>
                </div>

                <div class="form-group">
                    <label class="form-label" for="address_id">Saved address</label>
                    <select id="address_id" name="address_id" class="form-control" required @disabled($addresses->isEmpty())>
                        @foreach($addresses as $address)
                            <option value="{{ $address->id }}" @selected((int) old('address_id') === $address->id)>
                                {{ $address->label }} · {{ $address->formatted_address }}
                            </option>
                        @endforeach
                    </select>
                    @error('address_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="delivery_zone_id">Dispatch hub area</label>
                    <select id="delivery_zone_id" name="delivery_zone_id" class="form-control" required>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}" @selected((int) old('delivery_zone_id', $addresses->first()?->delivery_zone_id ?? $cart->delivery_zone_id) === $zone->id)>
                                {{ $zone->name }} ({{ $zone->city }}) · {{ $zone->eta_minutes }} min average
                            </option>
                        @endforeach
                    </select>
                    @error('delivery_zone_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </section>

            <section class="panel checkout-card">
                <div class="checkout-step-head">
                    <span class="step-number">2</span>
                    <h2>Delivery time</h2>
                </div>

                <div class="choice-grid">
                    @foreach($deliveryTypes as $type)
                        <label class="choice-card">
                            <input type="radio" name="delivery_type" value="{{ $type->value }}" @checked(old('delivery_type', 'quick_now') === $type->value)>
                            <strong>{{ $type->label() }}</strong>
                            <span class="choice-sub">{{ $type->badge() }} · delivery from {{ format_egp($type->baseFee(), false) }}</span>
                        </label>
                    @endforeach
                </div>
                @error('delivery_type')<span class="form-error">{{ $message }}</span>@enderror

                <div id="quickdawn-slots" style="margin-top: 14px;" hidden>
                    <label class="form-label" for="delivery_slot_id">Morning slot</label>
                    <select id="delivery_slot_id" name="delivery_slot_id" class="form-control">
                        <option value="">Choose a morning window</option>
                        @foreach($slots as $slot)
                            <option value="{{ $slot->id }}" @selected((int) old('delivery_slot_id') === $slot->id)>
                                {{ $slot->slot_date->format('D, M j') }} · {{ $slot->label }} ({{ $slot->time_window }}) · {{ $slot->deliveryZone?->name }} · {{ $slot->remaining_spots }} spots left
                            </option>
                        @endforeach
                    </select>
                    @error('delivery_slot_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </section>

            <section class="panel checkout-card">
                <div class="checkout-step-head">
                    <span class="step-number">3</span>
                    <h2>Payment method</h2>
                </div>

                <div class="payment-list">
                    @foreach($paymentMethods as $method)
                        <label class="choice-card">
                            <input type="radio" name="payment_method" value="{{ $method->value }}" @checked(old('payment_method', 'cod') === $method->value)>
                            <strong>{{ $method->label() }}</strong>
                            @if($method->value === 'wallet')
                                <span class="badge badge-teal" style="margin-left: 6px;">Balance {{ format_egp(auth()->user()->wallet_balance) }}</span>
                            @endif
                            <span class="choice-desc">{{ $method->description() }}</span>
                        </label>
                    @endforeach
                </div>
                @error('payment_method')<span class="form-error">{{ $message }}</span>@enderror
            </section>

            <section class="panel checkout-card">
                <div class="checkout-step-head">
                    <span class="step-number">4</span>
                    <h2>Notes and tip</h2>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="tip_amount">Rider tip (EGP)</label>
                        <input id="tip_amount" type="number" name="tip_amount" value="{{ old('tip_amount', 0) }}" min="0" max="500" step="5" class="form-control">
                        @error('tip_amount')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="coupon_code">Coupon code</label>
                        <input id="coupon_code" type="text" name="coupon_code" value="{{ old('coupon_code', $cart->coupon_code) }}" class="form-control" placeholder="Optional">
                        @error('coupon_code')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="notes">Delivery instructions</label>
                    <textarea id="notes" name="notes" rows="2" class="form-control" placeholder="Ring the bell twice, call on arrival...">{{ old('notes') }}</textarea>
                    @error('notes')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <label class="checkbox-row" style="margin-bottom: 0;">
                    <input type="checkbox" name="leave_at_door" value="1" @checked(old('leave_at_door'))> Leave at the door if I do not answer
                </label>
            </section>
        </div>

        <aside class="panel summary-card">
            <h2 class="summary-title">Your order ({{ $cart->itemCount() }})</h2>

            <ul class="mini-list">
                @foreach($cart->items as $item)
                    <li class="mini-item">
                        <span>{{ $item->quantity }}× {{ $item->product?->name }}</span>
                        <strong>{{ format_egp($item->lineTotal(), false) }}</strong>
                    </li>
                @endforeach
            </ul>

            <div class="summary-rows">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <strong>{{ format_egp($summary['subtotal']) }}</strong>
                </div>
                @if($summary['discount_amount'] > 0)
                    <div class="summary-row discount">
                        <span>Discount</span>
                        <strong>-{{ format_egp($summary['discount_amount']) }}</strong>
                    </div>
                @endif
                @if(($summary['subscription_discount_amount'] ?? 0) > 0)
                    <div class="summary-row discount">
                        <span>Membership discount @if($summary['subscription_plan_name'] ?? false) ({{ $summary['subscription_plan_name'] }}) @endif</span>
                        <strong>-{{ format_egp($summary['subscription_discount_amount']) }}</strong>
                    </div>
                @endif
                <div class="summary-row">
                    <span>Delivery</span>
                    <strong>{{ $summary['free_delivery_applied'] ? 'Free' : format_egp($summary['delivery_fee']) }}</strong>
                </div>
                @if($summary['tax_amount'] > 0)
                    <div class="summary-row">
                        <span>VAT</span>
                        <strong>{{ format_egp($summary['tax_amount']) }}</strong>
                    </div>
                @endif
                <div class="summary-total">
                    <span>Estimated total</span>
                    <strong>{{ format_egp($summary['total']) }}</strong>
                </div>
            </div>

            <div class="cashback-note">
                <x-icon name="sparkles" :size="15" />
                You will earn about {{ format_egp($summary['estimated_cashback']) }} in QuickWallet.
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block" @disabled($addresses->isEmpty())>
                Place order
            </button>
            <p class="secure-note"><x-icon name="shield" :size="14" /> Totals are recalculated after you confirm the order.</p>
        </aside>
    </form>
@endsection
