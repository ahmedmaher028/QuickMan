@extends('layouts.store')
@section('title', 'Your Cart — QuickMan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Your cart</h1>
            <p>{{ $cart->itemCount() }} {{ Str::plural('item', $cart->itemCount()) }} ready to check out</p>
        </div>
        <a href="{{ route('shop.index') }}" class="btn btn-outline btn-sm">
            <x-icon name="arrow-right" :size="15" style="transform: rotate(180deg);" /> Continue shopping
        </a>
    </div>

    @if($cart->isEmpty())
        <div class="panel empty-state">
            <div class="empty-icon"><x-icon name="bag" :size="28" /></div>
            <h2>Your cart is empty</h2>
            <p>Add fresh bakery, produce and pantry staples from your nearest hub to get started.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary btn-lg">Browse groceries</a>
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
                                    <img src="{{ $imageUrl }}" alt="{{ $product?->name }}">
                                @else
                                    <x-icon name="bag" :size="26" />
                                @endif
                            </a>

                            <div class="cart-info">
                                <h3><a href="{{ $product ? route('products.show', $product) : '#' }}">{{ $product?->name ?? 'Unavailable product' }}</a></h3>
                                <p>{{ $product?->unit_label }} · {{ format_egp($item->effectivePrice()) }} each</p>

                                <div class="cart-item-controls">
                                    <form method="POST" action="{{ route('cart.update', $item) }}" class="cart-qty-form">
                                        @csrf
                                        @method('PATCH')
                                        <label class="visually-hidden" for="qty-{{ $item->id }}">Quantity for {{ $product?->name }}</label>
                                        <input id="qty-{{ $item->id }}" type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ min($product?->stock_quantity ?? 25, 25) }}" class="form-control">
                                        <button type="submit" class="btn btn-outline btn-sm">Update</button>
                                    </form>

                                    <form method="POST" action="{{ route('cart.remove', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--qm-rose);">
                                            <x-icon name="trash" :size="14" /> Remove
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="cart-item-end">
                                <span class="cart-line-total">{{ format_egp($item->lineTotal()) }}</span>
                                @if($product && $product->isLowStock())
                                    <span class="badge badge-amber">Only {{ $product->stock_quantity }} left</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <aside class="panel summary-card">
                <h2 class="summary-title">Order summary</h2>

                @include('store.partials.location-picker', ['compact' => true, 'showHeading' => false, 'prefix' => 'cart'])
                @if(isset($activeZones) && $activeZones->isNotEmpty())
                    <form method="POST" action="{{ route('cart.zone.set') }}" class="zone-form">
                        @csrf
                        <label class="form-label" for="cart-zone">Delivery area</label>
                        <select id="cart-zone" name="delivery_zone_id" class="form-control" onchange="this.form.submit()">
                            @foreach($activeZones as $zone)
                                <option value="{{ $zone->id }}" @selected($cart->delivery_zone_id === $zone->id)>
                                    {{ $zone->name }} · {{ $zone->eta_label }} · {{ format_egp($zone->delivery_fee, false) }}
                                </option>
                            @endforeach
                        </select>
                        <span class="form-hint">Delivery fee depends on the hub covering your address.</span>
                    </form>
                @endif

                @if($coupon)
                    <div class="coupon-pill">
                        <span><strong>{{ $coupon->code }}</strong> applied</span>
                        <form method="POST" action="{{ route('cart.coupon.remove') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Remove</button>
                        </form>
                    </div>
                @else
                    <form method="POST" action="{{ route('cart.coupon.apply') }}" class="coupon-form">
                        @csrf
                        <label class="visually-hidden" for="coupon-code">Coupon code</label>
                        <input id="coupon-code" type="text" name="coupon_code" value="{{ old('coupon_code') }}" class="form-control" placeholder="Promo code">
                        <button type="submit" class="btn btn-outline btn-sm">Apply</button>
                    </form>
                @endif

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
                        <span>Total</span>
                        <strong>{{ format_egp($summary['total']) }}</strong>
                    </div>
                </div>

                <div class="cashback-note">
                    <x-icon name="sparkles" :size="15" />
                    Estimated QuickWallet cashback: {{ format_egp($summary['estimated_cashback']) }}
                </div>

                <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg btn-block">
                    Proceed to checkout <x-icon name="arrow-right" :size="17" />
                </a>
                <p class="secure-note"><x-icon name="shield" :size="14" /> Delivery and payment options are confirmed at checkout.</p>
            </aside>
        </div>
    @endif

    @if($suggested->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Add before you go</span>
                    <h2>Often bought together</h2>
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
