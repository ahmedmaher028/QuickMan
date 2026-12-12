@extends('layouts.store')
@section('title', 'Checkout — QuickMan')

@section('content')
    <div style="padding-top:26px;">
        <h1 style="font-size:32px;font-weight:800;margin-bottom:20px;">Checkout</h1>

        @if($addresses->isEmpty())
            <div class="qm-card" style="margin-bottom:20px;border-left:4px solid var(--qm-accent);">
                <h3 style="margin-bottom:8px;">Add a Delivery Address First</h3>
                <p style="margin:0 0 12px;color:var(--qm-muted);">Save your address once and reorder in two taps forever.</p>
                <a href="{{ route('account.index') }}" class="btn btn-primary btn-sm">Add Address in Account →</a>
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="grid-2" style="grid-template-columns:1.35fr 0.75fr;align-items:start;">
            @csrf
            <div style="display:flex;flex-direction:column;gap:18px;">
                <div class="qm-card">
                    <h3 style="font-size:18px;margin-bottom:12px;">1. Delivery Address &amp; Hub</h3>
                    <div class="form-group">
                        <label class="form-label">Saved Address</label>
                        <select name="address_id" class="form-control" required>
                            @foreach($addresses as $addr)
                                <option value="{{ $addr->id }}">{{ $addr->label }} — {{ $addr->formatted_address }}</option>
                            @endforeach
                        </select>
                        @error('address_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Dispatch QuickHub Zone</label>
                        <select name="delivery_zone_id" class="form-control" required>
                            @foreach($zones as $zone)
                                <option value="{{ $zone->id }}" @selected(($addresses->first()?->delivery_zone_id ?? $cart->delivery_zone_id) === $zone->id)>
                                    {{ $zone->name }} ({{ $zone->city }}) — {{ $zone->eta_minutes }}m avg
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="qm-card">
                    <h3 style="font-size:18px;margin-bottom:12px;">2. Fulfillment Mode</h3>
                    <div class="grid-2">
                        @foreach($deliveryTypes as $type)
                            <label style="border:1px solid var(--qm-border);padding:14px;border-radius:14px;cursor:pointer;display:block;">
                                <input type="radio" name="delivery_type" value="{{ $type->value }}" @checked(old('delivery_type', 'quick_now') === $type->value)>
                                <strong style="margin-left:6px;">{{ $type->label() }}</strong>
                                <div style="font-size:12.5px;color:var(--qm-muted);margin-top:4px;">{{ $type->badge() }} · from {{ format_egp($type->baseFee(), false) }}</div>
                            </label>
                        @endforeach
                    </div>

                    <div id="quickdawn-slots" style="margin-top:14px;display:none;">
                        <label class="form-label">Select QuickDawn Morning Window</label>
                        <select name="delivery_slot_id" class="form-control">
                            <option value="">Choose morning slot...</option>
                            @foreach($slots as $slot)
                                <option value="{{ $slot->id }}">
                                    {{ $slot->slot_date->format('D, M j') }} · {{ $slot->label }} ({{ $slot->time_window }}) — {{ $slot->deliveryZone?->name }} [{{ $slot->remaining_spots }} left]
                                </option>
                            @endforeach
                        </select>
                        @error('delivery_slot_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="qm-card">
                    <h3 style="font-size:18px;margin-bottom:12px;">3. Payment Method</h3>
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        @foreach($paymentMethods as $method)
                            <label style="border:1px solid var(--qm-border);padding:12px 14px;border-radius:14px;cursor:pointer;display:block;">
                                <input type="radio" name="payment_method" value="{{ $method->value }}" @checked(old('payment_method', 'cod') === $method->value)>
                                <strong style="margin-left:6px;">{{ $method->label() }}</strong>
                                @if($method->value === 'wallet')
                                    <span class="badge badge-teal" style="margin-left:8px;">Bal: {{ format_egp(auth()->user()->wallet_balance) }}</span>
                                @endif
                                <div style="font-size:12.5px;color:var(--qm-muted);margin-top:3px;">{{ $method->description() }}</div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="qm-card">
                    <h3 style="font-size:18px;margin-bottom:12px;">4. Rider Notes &amp; Tip</h3>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Rider Tip (EGP)</label>
                            <input type="number" name="tip_amount" value="{{ old('tip_amount', 0) }}" min="0" step="5" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Coupon Code</label>
                            <input type="text" name="coupon_code" value="{{ old('coupon_code', $cart->coupon_code) }}" class="form-control" placeholder="Optional">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Delivery Instructions</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="Ring doorbell twice, call on arrival..."></textarea>
                    </div>
                    <label style="display:flex;gap:8px;align-items:center;font-size:14px;">
                        <input type="checkbox" name="leave_at_door" value="1"> Leave safely at my door
                    </label>
                </div>
            </div>

            <aside class="qm-card" style="position:sticky;top:110px;">
                <h3 style="font-size:19px;margin-bottom:14px;">Basket ({{ $cart->itemCount() }} items)</h3>
                <ul style="list-style:none;padding:0;margin:0 0 14px;font-size:13.5px;">
                    @foreach($cart->items as $item)
                        <li style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px dashed var(--qm-border);">
                            <span>{{ $item->quantity }}× {{ $item->product?->name }}</span>
                            <strong>{{ format_egp($item->lineTotal(), false) }}</strong>
                        </li>
                    @endforeach
                </ul>
                <div style="display:flex;flex-direction:column;gap:8px;font-size:14px;">
                    <div style="display:flex;justify-content:space-between;"><span>Subtotal</span><span>{{ format_egp($summary->subtotal) }}</span></div>
                    @if($summary->discountAmount > 0)
                        <div style="display:flex;justify-content:space-between;color:var(--qm-teal);"><span>Discount</span><span>-{{ format_egp($summary->discountAmount) }}</span></div>
                    @endif
                    <div style="display:flex;justify-content:space-between;"><span>Delivery</span><span>{{ $summary->deliveryFee == 0 ? 'FREE' : format_egp($summary->deliveryFee) }}</span></div>
                    <div style="display:flex;justify-content:space-between;font-size:19px;border-top:1px solid var(--qm-border);padding-top:10px;margin-top:4px;">
                        <strong>Estimated Total</strong><strong>{{ format_egp($summary->total) }}</strong>
                    </div>
                    <div style="font-size:12px;color:var(--qm-teal);">Earns ~{{ format_egp($summary->estimatedCashback) }} QuickWallet cashback</div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;margin-top:18px;" @disabled($addresses->isEmpty())>Place QuickMan Order ⚡</button>
            </aside>
        </form>
    </div>
@endsection
