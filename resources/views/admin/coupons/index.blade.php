@extends('layouts.admin')
@section('title', __('admin/coupons/index.title'))
@section('section', __('admin/coupons/index.section'))
@section('heading', __('admin/coupons/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/coupons/index.page_heading') }}</h2>
            <p>{{ __('admin/coupons/index.subtitle') }}</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr><th>{{ __('admin/coupons/index.code') }}</th><th>{{ __('admin/coupons/index.type') }}</th><th>{{ __('admin/coupons/index.value') }}</th><th>{{ __('admin/coupons/index.min_order') }}</th><th>{{ __('admin/coupons/index.usage') }}</th><th>{{ __('admin/coupons/index.status') }}</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($coupons as $coupon)
                            <tr>
                                <td>
                                    <span class="adm-code">{{ $coupon->code }}</span>
                                    <div class="adm-row-sub">{{ $coupon->displayTitle() }}</div>
                                </td>
                                <td>{{ $coupon->type->label() }}</td>
                                <td>
                                    @if($coupon->type->value === 'percentage')
                                        {{ (float) $coupon->value }}%
                                    @elseif($coupon->type->value === 'free_delivery')
                                        {{ __('admin/coupons/index.free_delivery') }}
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
                                            {{ $coupon->is_active ? __('admin/coupons/index.active') : __('admin/coupons/index.disabled') }}
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" data-confirm="{{ __('admin/coupons/index.delete_confirm', ['code' => $coupon->code]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">{{ __('admin/coupons/index.delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="adm-empty">{{ __('admin/coupons/index.empty') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/coupons/index.create_title') }}</h3>
                    <p>{{ __('admin/coupons/index.create_sub') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.coupons.store') }}">
                @csrf
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-code">{{ __('admin/coupons/index.code') }}</label>
                        <input id="coupon-code" type="text" name="code" value="{{ old('code') }}" placeholder="{{ __('admin/coupons/index.code_placeholder') }}" required class="adm-input">
                        @error('code')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-title">{{ __('admin/coupons/index.title') }}</label>
                        <input id="coupon-title" type="text" name="title" value="{{ old('title') }}" required class="adm-input">
                        @error('title')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="coupon-description">{{ __('admin/coupons/index.description') }}</label>
                    <input id="coupon-description" type="text" name="description" value="{{ old('description') }}" class="adm-input">
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-type">{{ __('admin/coupons/index.type') }}</label>
                        <select id="coupon-type" name="type" class="adm-select">
                            <option value="percentage" @selected(old('type') === 'percentage')>{{ __('admin/coupons/index.type_percentage') }}</option>
                            <option value="fixed" @selected(old('type') === 'fixed')>{{ __('admin/coupons/index.type_fixed') }}</option>
                            <option value="free_delivery" @selected(old('type') === 'free_delivery')>{{ __('admin/coupons/index.type_free_delivery') }}</option>
                        </select>
                        @error('type')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-value">{{ __('admin/coupons/index.value') }}</label>
                        <input id="coupon-value" type="number" step="0.01" min="0" name="value" value="{{ old('value', 10) }}" required class="adm-input">
                        <span class="adm-hint">{{ __('admin/coupons/index.value_hint', ['currency' => __('common.currency_symbol')]) }}</span>
                        @error('value')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-min">{{ __('admin/coupons/index.min_order_label', ['currency' => __('common.currency_symbol')]) }}</label>
                        <input id="coupon-min" type="number" step="0.01" min="0" name="min_order_amount" value="{{ old('min_order_amount', 150) }}" required class="adm-input">
                        @error('min_order_amount')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-max">{{ __('admin/coupons/index.max_discount', ['currency' => __('common.currency_symbol')]) }}</label>
                        <input id="coupon-max" type="number" step="0.01" min="0" name="max_discount_amount" value="{{ old('max_discount_amount') }}" class="adm-input">
                    </div>
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-usage">{{ __('admin/coupons/index.usage_limit') }}</label>
                        <input id="coupon-usage" type="number" min="1" name="usage_limit" value="{{ old('usage_limit') }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-per-user">{{ __('admin/coupons/index.per_customer_limit') }}</label>
                        <input id="coupon-per-user" type="number" min="1" name="usage_limit_per_user" value="{{ old('usage_limit_per_user', 1) }}" required class="adm-input">
                        @error('usage_limit_per_user')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-form-grid">
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-starts">{{ __('admin/coupons/index.starts_at') }}</label>
                        <input id="coupon-starts" type="date" name="starts_at" value="{{ old('starts_at') }}" class="adm-input">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label" for="coupon-expires">{{ __('admin/coupons/index.expires_at') }}</label>
                        <input id="coupon-expires" type="date" name="expires_at" value="{{ old('expires_at') }}" class="adm-input">
                        @error('expires_at')<span class="adm-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="adm-check-row">
                    <label class="adm-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> {{ __('admin/coupons/index.active') }}</label>
                </div>
                <button type="submit" class="adm-btn adm-btn-primary">{{ __('admin/coupons/index.create_button') }}</button>
            </form>
        </section>
    </div>

    {{ $coupons->links() }}
@endsection
