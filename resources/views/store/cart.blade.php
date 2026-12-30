@extends('layouts.store')
@section('title', __('store/cart.title'))

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ __('store/cart.heading') }}</h1>
            <p>
                @if($cart->itemCount() === 1)
                    {{ __('store/cart.items_ready_one', ['count' => 1]) }}
                @else
                    {{ __('store/cart.items_ready_many', ['count' => $cart->itemCount()]) }}
                @endif
            </p>
        </div>
        <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">
            <x-icon name="arrow-right" :size="15" class="icon-back" /> {{ __('store/cart.continue_shopping') }}
        </a>
    </div>

    @if($cart->isEmpty())
        <div class="panel empty-state">
            <div class="empty-icon"><x-icon name="bag" :size="28" /></div>
            <h2>{{ __('store/cart.empty_title') }}</h2>
            <p>{{ __('store/cart.empty_body') }}</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary btn-lg">{{ __('store/cart.browse_groceries') }}</a>
        </div>
    @else
        <div class="two-col">
            <section class="panel cart-card">
                <div class="cart-list">
                    @foreach($cart->items as $item)
                        @php
                            $product = $item->product;
                            $imageUrl = product_image_url($product?->image_path);
                        @endphp
                        <article class="cart-item">
                            <a href="{{ $product ? route('products.show', $product) : '#' }}" class="cart-thumb">
                                @if($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="{{ $product?->displayName() }}">
                                @else
                                    <x-icon name="bag" :size="26" />
                                @endif
                            </a>

                            <div class="cart-info">
                                <h3><a href="{{ $product ? route('products.show', $product) : '#' }}">{{ $product?->displayName() ?? __('store/cart.unavailable_product') }}</a></h3>
                                <p>{{ $product?->displayUnitLabel() }} · {{ __('store/cart.price_each', ['price' => format_egp($item->effectivePrice())]) }}</p>

                                <div class="cart-item-controls">
                                    <form method="POST" action="{{ route('cart.update', $item) }}" class="cart-qty-form">
                                        @csrf
                                        @method('PATCH')
                                        <label class="visually-hidden" for="qty-{{ $item->id }}">{{ __('store/cart.quantity_for', ['name' => $product?->displayName()]) }}</label>
                                        <input id="qty-{{ $item->id }}" type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ min($product?->stock_quantity ?? 25, 25) }}" class="form-control">
                                        <button type="submit" class="btn btn-outline btn-sm">{{ __('store/cart.update') }}</button>
                                    </form>

                                    <form method="POST" action="{{ route('cart.remove', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--qm-rose);">
                                            <x-icon name="trash" :size="14" /> {{ __('store/cart.remove') }}
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="cart-item-end">
                                <span class="cart-line-total">{{ format_egp($item->lineTotal()) }}</span>
                                @if($product && $product->isLowStock())
                                    <span class="badge badge-amber">{{ __('store/cart.only_left', ['count' => $product->stock_quantity]) }}</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <aside class="panel summary-card">
                <h2 class="summary-title">{{ __('store/cart.order_summary') }}</h2>

                @include('store.partials.location-picker', ['compact' => true, 'showHeading' => false, 'prefix' => 'cart'])
                @if(isset($activeZones) && $activeZones->isNotEmpty())
                    <form method="POST" action="{{ route('cart.zone.set') }}" class="zone-form">
                        @csrf
                        <label class="form-label" for="cart-zone">{{ __('store/cart.delivery_area') }}</label>
                        <select id="cart-zone" name="delivery_zone_id" class="form-control" onchange="this.form.submit()">
                            @foreach($activeZones as $zone)
                                <option value="{{ $zone->id }}" @selected($cart->delivery_zone_id === $zone->id)>
                                    {{ $zone->displayName() }} · {{ $zone->eta_label }} · {{ format_egp($zone->delivery_fee, false) }}
                                </option>
                            @endforeach
                        </select>
                        <span class="form-hint">{{ __('store/cart.delivery_fee_hint') }}</span>
                    </form>
                @endif

                @if($coupon)
                    <div class="coupon-pill">
                        <span><strong>{{ $coupon->code }}</strong> {{ __('store/cart.applied') }}</span>
                        <form method="POST" action="{{ route('cart.coupon.remove') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">{{ __('store/cart.remove') }}</button>
                        </form>
                    </div>
                @else
                    <form method="POST" action="{{ route('cart.coupon.apply') }}" class="coupon-form">
                        @csrf
                        <label class="visually-hidden" for="coupon-code">{{ __('store/cart.coupon_code') }}</label>
                        <input id="coupon-code" type="text" name="coupon_code" value="{{ old('coupon_code') }}" class="form-control" placeholder="{{ __('store/cart.promo_code') }}">
                        <button type="submit" class="btn btn-outline btn-sm">{{ __('store/cart.apply') }}</button>
                    </form>
                @endif

                <div class="summary-rows">
                    <div class="summary-row">
                        <span>{{ __('store/cart.subtotal') }}</span>
                        <strong>{{ format_egp($summary['subtotal']) }}</strong>
                    </div>
                    @if($summary['discount_amount'] > 0)
                        <div class="summary-row discount">
                            <span>{{ __('store/cart.discount') }}</span>
                            <strong>-{{ format_egp($summary['discount_amount']) }}</strong>
                        </div>
                    @endif
                    @if(($summary['subscription_discount_amount'] ?? 0) > 0)
                        <div class="summary-row discount">
                            <span>{{ __('store/cart.membership_discount') }}@if($summary['subscription_plan_name'] ?? false) ({{ $summary['subscription_plan_name'] }})@endif</span>
                            <strong>-{{ format_egp($summary['subscription_discount_amount']) }}</strong>
                        </div>
                    @endif
                    <div class="summary-row">
                        <span>{{ __('store/cart.delivery') }}</span>
                        <strong>{{ $summary['free_delivery_applied'] ? __('store/cart.free') : format_egp($summary['delivery_fee']) }}</strong>
                    </div>
                    @if($summary['tax_amount'] > 0)
                        <div class="summary-row">
                            <span>{{ __('store/cart.vat') }}</span>
                            <strong>{{ format_egp($summary['tax_amount']) }}</strong>
                        </div>
                    @endif
                    <div class="summary-total">
                        <span>{{ __('store/cart.total') }}</span>
                        <strong>{{ format_egp($summary['total']) }}</strong>
                    </div>
                </div>

                <div class="cashback-note">
                    <x-icon name="sparkles" :size="15" />
                    {{ __('store/cart.estimated_cashback', ['amount' => format_egp($summary['estimated_cashback'])]) }}
                </div>

                <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg btn-block">
                    {{ __('store/cart.proceed_to_checkout') }} <x-icon name="arrow-right" :size="17" />
                </a>
                <p class="secure-note"><x-icon name="shield" :size="14" /> {{ __('store/cart.secure_note') }}</p>
            </aside>
        </div>
    @endif

    @if($suggested->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">{{ __('store/cart.add_before_you_go') }}</span>
                    <h2>{{ __('store/cart.often_bought_together') }}</h2>
                </div>
            </div>
            <div class="product-grid">
                @foreach($suggested as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
