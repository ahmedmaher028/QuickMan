@extends('layouts.admin')
@section('title', 'Coupons')
@section('heading', 'Coupons & Promo Codes')

@section('content')
    <div class="adm-grid-main">
        <div class="adm-card adm-table-wrap">
            <table class="adm-table">
                <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Usage</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach($coupons as $coupon)
                        <tr>
                            <td><strong>{{ $coupon->code }}</strong><div style="font-size:11.5px;color:#64748B;">{{ $coupon->title }}</div></td>
                            <td>{{ $coupon->type->label() }}</td>
                            <td>{{ $coupon->type->value === 'percentage' ? $coupon->value.'%' : format_egp($coupon->value, false) }}</td>
                            <td>{{ $coupon->times_used }} / {{ $coupon->usage_limit ?? '∞' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.coupons.toggle', $coupon) }}">@csrf
                                    <button class="badge badge-{{ $coupon->is_active ? 'teal' : 'slate' }}" style="border:none;cursor:pointer;">{{ $coupon->is_active ? 'Active' : 'Disabled' }}</button>
                                </form>
                            </td>
                            <td><form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}">@csrf @method('DELETE')<button class="adm-btn adm-btn-danger adm-btn-sm">Del</button></form></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="adm-card">
            <h3 style="margin-bottom:14px;">Create Coupon</h3>
            <form method="POST" action="{{ route('admin.coupons.store') }}">
                @csrf
                <div class="adm-field"><label class="adm-label">Code</label><input type="text" name="code" required class="adm-input" placeholder="SPRING25"></div>
                <div class="adm-field"><label class="adm-label">Title</label><input type="text" name="title" required class="adm-input"></div>
                <div class="adm-grid-2">
                    <div class="adm-field"><label class="adm-label">Type</label><select name="type" class="adm-select"><option value="percentage">Percentage</option><option value="fixed">Fixed EGP</option><option value="free_delivery">Free Delivery</option></select></div>
                    <div class="adm-field"><label class="adm-label">Value</label><input type="number" step="0.01" name="value" value="10" required class="adm-input"></div>
                </div>
                <div class="adm-grid-2">
                    <div class="adm-field"><label class="adm-label">Min Order</label><input type="number" step="0.01" name="min_order_amount" value="150" required class="adm-input"></div>
                    <div class="adm-field"><label class="adm-label">Per User Limit</label><input type="number" name="usage_limit_per_user" value="1" required class="adm-input"></div>
                </div>
                <div class="adm-field"><label class="adm-label">Expires At</label><input type="date" name="expires_at" class="adm-input"></div>
                <button type="submit" class="adm-btn adm-btn-primary">Create Coupon</button>
            </form>
        </div>
    </div>
@endsection
