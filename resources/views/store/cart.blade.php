@extends('layouts.store')
@section('title', 'Your Basket — QuickMan')

@section('content')
    <div style="padding-top:26px;">
        <h1 style="font-size:32px;font-weight:800;margin-bottom:18px;">Your QuickMan Basket</h1>

        @if($cart->isEmpty())
            <div class="qm-card" style="text-align:center;padding:56px 24px;">
                <div style="font-size:54px;margin-bottom:12px;">🛒</div>
                <h2>Your basket is currently empty</h2>
                <p style="color:var(--qm-muted);margin:8px 0 22px;">Fill it with warm croissants, farm produce, and barista espresso in seconds.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary btn-lg">Start Shopping</a>
            </div>
        @else
            <div class="grid-2" style="grid-template-columns:1.45fr 0.75fr;align-items:start;">
                <div class="qm-card table-wrap">
                    <table class="qm-table">
                        <thead>
                            <tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach($cart->items as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('products.show', $item->product) }}" style="font-weight:700;">{{ $item->product?->name }}</a>
                                        <div style="font-size:12px;color:var(--qm-muted);">{{ $item->product?->unit_label }}</div>
                                    </td>
                                    <td>{{ format_egp($item->effectivePrice()) }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.update', $item) }}" style="display:flex;gap:6px;">
                                            @csrf @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product?->stock_quantity ?? 25 }}" class="form-control" style="width:72px;padding:6px 8px;">
                                            <button type="submit" class="btn btn-outline btn-sm">Set</button>
                                        </form>
                                    </td>
                                    <td><strong>{{ format_egp($item->lineTotal()) }}</strong></td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.remove', $item) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">×</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <aside class="qm-card">
                    <h3 style="font-size:19px;margin-bottom:14px;">Order Summary</h3>

                    <form method="POST" action="{{ route('cart.coupon.apply') }}" style="display:flex;gap:8px;margin-bottom:14px;">
                        @csrf
                        <input type="text" name="coupon_code" value="{{ $coupon?->code }}" class="form-control" placeholder="Coupon (e.g. QUICK50)">
                        <button type="submit" class="btn btn-dark btn-sm">Apply</button>
                    </form>

                    @if($coupon)
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:12.5px;background:var(--qm-teal-soft);color:var(--qm-teal);padding:8px 12px;border-radius:10px;margin-bottom:12px;">
                            <span><strong>{{ $coupon->code }}</strong> applied</span>
                            <form method="POST" action="{{ route('cart.coupon.remove') }}">
                                @csrf @method('DELETE')
                                <button type="submit" style="border:none;background:none;color:inherit;font-weight:700;cursor:pointer;">Remove</button>
                            </form>
                        </div>
                    @endif

                    <div style="font-size:14px;display:flex;flex-direction:column;gap:8px;border-top:1px solid var(--qm-border);padding-top:12px;">
                        <div style="display:flex;justify-content:space-between;"><span>Subtotal</span><strong>{{ format_egp($summary->subtotal) }}</strong></div>
                        @if($summary->discountAmount > 0)
                            <div style="display:flex;justify-content:space-between;color:var(--qm-teal);"><span>Discount</span><strong>-{{ format_egp($summary->discountAmount) }}</strong></div>
                        @endif
                        <div style="display:flex;justify-content:space-between;">
                            <span>Delivery</span>
                            <strong>{{ $summary->deliveryFee == 0 ? 'FREE' : format_egp($summary->deliveryFee) }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:18px;border-top:1px solid var(--qm-border);padding-top:10px;margin-top:4px;">
                            <strong>Total</strong><strong>{{ format_egp($summary->total) }}</strong>
                        </div>
                        <div style="font-size:12px;color:var(--qm-teal);">✨ Est. QuickWallet cashback: {{ format_egp($summary->estimatedCashback) }}</div>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg" style="width:100%;margin-top:18px;">Proceed to Checkout →</a>
                </aside>
            </div>
        @endif

        @if($suggested->isNotEmpty())
            <section class="qm-section">
                <h2 style="font-size:21px;margin-bottom:14px;">Quick Add Before You Go</h2>
                <div class="grid-products">
                    @foreach($suggested as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
