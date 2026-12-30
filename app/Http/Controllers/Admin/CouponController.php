<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CouponRequest;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(): View
    {
        $coupons = Coupon::query()->latest()->paginate(15);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function store(CouponRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        Coupon::query()->create($data);

        return back()->with('success', __('flash.admin.coupon_created', ['code' => $data['code']]));
    }

    public function toggle(Coupon $coupon): RedirectResponse
    {
        $coupon->update(['is_active' => ! $coupon->is_active]);

        return back()->with('success', $coupon->is_active
            ? __('flash.admin.coupon_active', ['code' => $coupon->code])
            : __('flash.admin.coupon_disabled', ['code' => $coupon->code]));
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return back()->with('success', __('flash.admin.coupon_removed', ['code' => $coupon->code]));
    }
}
