@extends('layouts.store')
@section('title', __('store/checkout.title'))

@section('content')
    <nav class="breadcrumbs" aria-label="{{ __('store/checkout.breadcrumb_aria') }}">
        <a href="{{ route('home') }}">{{ __('store/checkout.home') }}</a>
        <span class="sep">/</span>
        <a href="{{ route('cart.index') }}">{{ __('store/checkout.cart') }}</a>
        <span class="sep">/</span>
        <strong>{{ __('store/checkout.checkout') }}</strong>
    </nav>

    <div class="page-head">
        <div>
            <h1>{{ __('store/checkout.heading') }}</h1>
            <p>{{ __('store/checkout.subtitle') }}</p>
        </div>
    </div>

    @if($addresses->isEmpty())
        <div class="alert alert-warning" style="margin-bottom: 18px;">
            <span>
                {{ __('store/checkout.address_required') }}
                <a href="{{ route('account.index') }}" style="font-weight: 800; text-decoration: underline;">{{ __('store/checkout.add_address_link') }}</a>
                {{ __('store/checkout.and_come_back') }}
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
                    <h2>{{ __('store/checkout.delivery_address') }}</h2>
                </div>

                <div class="form-group">
                    <label class="form-label" for="address_id">{{ __('store/checkout.saved_address') }}</label>
                    <select id="address_id" name="address_id" class="form-control" required @disabled($addresses->isEmpty())>
                        @foreach($addresses as $address)
                            <option value="{{ $address->id }}" @selected((int) old('address_id') === $address->id)>
                                {{ $address->displayLabel() }} · {{ $address->formatted_address }}
                            </option>
                        @endforeach
                    </select>
                    @error('address_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="delivery_zone_id">{{ __('store/checkout.dispatch_area') }}</label>
                    <select id="delivery_zone_id" name="delivery_zone_id" class="form-control" required>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}" @selected((int) old('delivery_zone_id', $addresses->first()?->delivery_zone_id ?? $cart->delivery_zone_id) === $zone->id)>
                                {{ $zone->displayName() }} ({{ $zone->displayCity() }}) · {{ __('store/checkout.eta_average', ['minutes' => $zone->eta_minutes]) }}
                            </option>
                        @endforeach
                    </select>
                    @error('delivery_zone_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </section>

            <section class="panel checkout-card">
                <div class="checkout-step-head">
                    <span class="step-number">2</span>
                    <h2>{{ __('store/checkout.delivery_time') }}</h2>
                </div>

                <div class="choice-grid">
                    @foreach($deliveryTypes as $type)
                        <label class="choice-card">
                            <input type="radio" name="delivery_type" value="{{ $type->value }}" @checked(old('delivery_type', 'quick_now') === $type->value)>
                            <strong>{{ $type->label() }}</strong>
                            <span class="choice-sub">{{ $type->badge() }} · {{ __('store/checkout.delivery_from', ['fee' => format_egp($type->baseFee(), false)]) }}</span>
                        </label>
                    @endforeach
                </div>
                @error('delivery_type')<span class="form-error">{{ $message }}</span>@enderror

                <div id="quickdawn-slots" style="margin-top: 14px;" hidden>
                    <label class="form-label" for="delivery_slot_id">{{ __('store/checkout.morning_slot') }}</label>
                    <select id="delivery_slot_id" name="delivery_slot_id" class="form-control">
                        <option value="">{{ __('store/checkout.choose_morning_window') }}</option>
                        @foreach($slots as $slot)
                            <option value="{{ $slot->id }}" @selected((int) old('delivery_slot_id') === $slot->id)>
                                {{ $slot->slot_date->translatedFormat('D, M j') }} · {{ $slot->displayLabel() }} ({{ $slot->time_window }}) · {{ $slot->deliveryZone?->displayName() }} · {{ __('store/checkout.spots_left', ['count' => $slot->remaining_spots]) }}
                            </option>
                        @endforeach
                    </select>
                    @error('delivery_slot_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </section>

            <section class="panel checkout-card">
                <div class="checkout-step-head">
                    <span class="step-number">3</span>
                    <h2>{{ __('store/checkout.payment_method') }}</h2>
                </div>

                <div class="payment-list">
                    @foreach($paymentMethods as $method)
                        <label class="choice-card">
                            <input type="radio" name="payment_method" value="{{ $method->value }}" @checked(old('payment_method', 'cod') === $method->value)>
                            <strong>{{ $method->label() }}</strong>
                            @if($method->value === 'wallet')
                                <span class="badge badge-teal" style="margin-inline-start: 6px;">{{ __('store/checkout.wallet_balance', ['amount' => format_egp(auth()->user()->wallet_balance)]) }}</span>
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
                    <h2>{{ __('store/checkout.notes_and_tip') }}</h2>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="tip_amount">{{ __('store/checkout.rider_tip', ['currency' => __('common.currency_symbol')]) }}</label>
                        <input id="tip_amount" type="number" name="tip_amount" value="{{ old('tip_amount', 0) }}" min="0" max="500" step="5" class="form-control">
                        @error('tip_amount')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="coupon_code">{{ __('store/checkout.coupon_code') }}</label>
                        <input id="coupon_code" type="text" name="coupon_code" value="{{ old('coupon_code', $cart->coupon_code) }}" class="form-control" placeholder="{{ __('store/checkout.optional') }}">
                        @error('coupon_code')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="notes">{{ __('store/checkout.delivery_instructions') }}</label>
                    <textarea id="notes" name="notes" rows="2" class="form-control" placeholder="{{ __('store/checkout.instructions_placeholder') }}">{{ old('notes') }}</textarea>
                    @error('notes')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <label class="checkbox-row" style="margin-bottom: 0;">
                    <input type="checkbox" name="leave_at_door" value="1" @checked(old('leave_at_door'))> {{ __('store/checkout.leave_at_door') }}
                </label>
            </section>
        </div>

        <aside class="panel summary-card">
            <h2 class="summary-title">{{ __('store/checkout.your_order', ['count' => $cart->itemCount()]) }}</h2>

            <ul class="mini-list">
                @foreach($cart->items as $item)
                    <li class="mini-item">
                        <span>{{ $item->quantity }}× {{ $item->product?->displayName() }}</span>
                        <strong>{{ format_egp($item->lineTotal(), false) }}</strong>
                    </li>
                @endforeach
            </ul>

            <div class="summary-rows">
                <div class="summary-row">
                    <span>{{ __('store/checkout.subtotal') }}</span>
                    <strong>{{ format_egp($summary['subtotal']) }}</strong>
                </div>
                @if($summary['discount_amount'] > 0)
                    <div class="summary-row discount">
                        <span>{{ __('store/checkout.discount') }}</span>
                        <strong>-{{ format_egp($summary['discount_amount']) }}</strong>
                    </div>
                @endif
                @if(($summary['subscription_discount_amount'] ?? 0) > 0)
                    <div class="summary-row discount">
                        <span>{{ __('store/checkout.membership_discount') }}@if($summary['subscription_plan_name'] ?? false) ({{ $summary['subscription_plan_name'] }})@endif</span>
                        <strong>-{{ format_egp($summary['subscription_discount_amount']) }}</strong>
                    </div>
                @endif
                <div class="summary-row">
                    <span>{{ __('store/checkout.delivery') }}</span>
                    <strong>{{ $summary['free_delivery_applied'] ? __('store/checkout.free') : format_egp($summary['delivery_fee']) }}</strong>
                </div>
                @if($summary['tax_amount'] > 0)
                    <div class="summary-row">
                        <span>{{ __('store/checkout.vat') }}</span>
                        <strong>{{ format_egp($summary['tax_amount']) }}</strong>
                    </div>
                @endif
                <div class="summary-total">
                    <span>{{ __('store/checkout.estimated_total') }}</span>
                    <strong>{{ format_egp($summary['total']) }}</strong>
                </div>
            </div>

            <div class="cashback-note">
                <x-icon name="sparkles" :size="15" />
                {{ __('store/checkout.cashback', ['amount' => format_egp($summary['estimated_cashback'])]) }}
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block" @disabled($addresses->isEmpty())>
                {{ __('store/checkout.place_order') }}
            </button>
            <p class="secure-note"><x-icon name="shield" :size="14" /> {{ __('store/checkout.secure_note') }}</p>
        </aside>
    </form>
@endsection
