@extends('layouts.admin')
@section('title', 'Coupons')
@section('section', 'Marketing')
@section('heading', 'Coupons')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Promo codes</h2>
            <p>Discounts applied at basket and checkout.</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr><th>Code</th><th>Type</th><th>Value</th><th>Min order</th><th>Usage</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($coupons as $coupon)
                            <tr>
                                <td>
                                    <span class="adm-code">{{ $coupon->code }}</span>
                                    <div class="adm-row-sub">{{ $coupon->title }}</div>
                                </td>
                                <td>{{ $coupon->type->label() }}</td>
                                <td>
                                    @if($coupon->type->value === 'percentage')
                                        {{ (float) $coupon->value }}%
                                    @elseif($coupon->type->value === 'free_delivery')
                                        Free delivery
                                    @else
                                        {{ format_egp($coupon->value, false) }}
                                    @endif
                                </td>
                                <td>{{ format_egp($coupon->min_order_amount, false) }}</td>
                                <td>{{ $coupon->times_used }} / {{ $coupon->usage_limit ?? '∞' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.coupons.toggle', $coupon) }}">
                                        @csrf
                                        <button type="submit" class="badge badge-{{ $coupon->is_active ? 'teal' : 'slate' }} badge-btn">
                                            {{ $coupon->is_active ? 'Active' : 'Disabled' }}
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" data-confirm="Delete coupon {{ $coupon->code }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="adm-empty">No coupons created yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Create coupon</h3>
                    <p>Codes are stored uppercase.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.coupons.store') }}">
                @csrf
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-code">Code</label>
                        <input id="coupon-code" type="text" name="code" value="{{ old('code') }}" placeholder="WEEKEND20" required class="adm-input">
                        @error('code')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-title">Title</label>
                        <input id="coupon-title" type="text" name="title" value="{{ old('title') }}" required class="adm-input">
                        @error('title')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="coupon-description">Description</label>
                    <input id="coupon-description" type="text" name="description" value="{{ old('description') }}" class="adm-input">
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-type">Type</label>
                        <select id="coupon-type" name="type" class="adm-select">
                            <option value="percentage" @selected(old('type') === 'percentage')>Percentage off</option>
                            <option value="fixed" @selected(old('type') === 'fixed')>Fixed amount off</option>
                            <option value="free_delivery" @selected(old('type') === 'free_delivery')>Free delivery</option>
                        </select>
                        @error('type')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-value">Value</label>
                        <input id="coupon-value" type="number" step="0.01" min="0" name="value" value="{{ old('value', 10) }}" required class="adm-input">
                        <span class="adm-hint">Percent for percentage, EGP for fixed. Use 0 for free delivery.</span>
                        @error('value')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-min">Minimum order (EGP)</label>
                        <input id="coupon-min" type="number" step="0.01" min="0" name="min_order_amount" value="{{ old('min_order_amount', 150) }}" required class="adm-input">
                        @error('min_order_amount')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-max">Max discount (EGP)</label>
                        <input id="coupon-max" type="number" step="0.01" min="0" name="max_discount_amount" value="{{ old('max_discount_amount') }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-usage">Total usage limit</label>
                        <input id="coupon-usage" type="number" min="1" name="usage_limit" value="{{ old('usage_limit') }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-per-user">Per-customer limit</label>
                        <input id="coupon-per-user" type="number" min="1" name="usage_limit_per_user" value="{{ old('usage_limit_per_user', 1) }}" required class="adm-input">
                        @error('usage_limit_per_user')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-starts">Starts at</label>
                        <input id="coupon-starts" type="date" name="starts_at" value="{{ old('starts_at') }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-expires">Expires at</label>
                        <input id="coupon-expires" type="date" name="expires_at" value="{{ old('expires_at') }}" class="adm-input">
                        @error('expires_at')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-check-row">
                    <label class="adm-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Active</label>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">Create coupon</button>
            </form>
        </section>
    </div>

    {{ $coupons->links() }}
@endsection
