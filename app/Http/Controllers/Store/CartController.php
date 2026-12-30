<?php

namespace App\Http\Controllers\Store;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidCouponException;
use App\Http\Controllers\Controller;
use App\Models\Bundle;
use App\Models\CartItem;
use App\Models\DeliveryZone;
use App\Models\Product;
use App\Services\CartService;
use App\Services\CheckoutCalculator;
use App\Services\CouponService;
use App\Services\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cartService, CheckoutCalculator $calculator, CouponService $coupons): View
    {
        $cart = $cartService->current();
        $coupon = null;

        if ($cart->coupon_code) {
            try {
                $coupon = $coupons->validate($cart->coupon_code, $cart->subtotal(), auth()->user());
            } catch (InvalidCouponException) {
                $cartService->applyCouponCode(null);
            }
        }

        $summary = $calculator->calculate(
            cart: $cart,
            zone: $cart->deliveryZone,
            coupon: $coupon,
            user: auth()->user(),
        );

        $suggested = Product::query()->with('category')->active()->inStock()->featured()
            ->whereNotIn('id', $cart->items->pluck('product_id'))
            ->limit(4)
            ->get();

        return view('store.cart', compact('cart', 'summary', 'coupon', 'suggested'));
    }

    public function add(Request $request, Product $product, CartService $cartService): RedirectResponse
    {
        $quantity = max(1, (int) $request->input('quantity', 1));

        try {
            $cartService->addProduct($product, $quantity);
        } catch (InsufficientStockException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('flash.cart.product_added', ['name' => $product->displayName()]));
    }

    public function addBundle(Bundle $bundle, CartService $cartService): RedirectResponse
    {
        abort_unless($bundle->isLive(), 404);

        $result = $cartService->addBundle($bundle);

        if ($result['units'] === 0) {
            return back()->with('error', __('flash.cart.bundle_out_of_stock', ['name' => $bundle->name]));
        }

        $message = __('flash.cart.bundle_added', ['units' => $result['units'], 'name' => $bundle->name]);

        if ($result['skipped'] !== []) {
            $message = __('flash.cart.bundle_added_skipped', [
                'units' => $result['units'],
                'name' => $bundle->name,
                'skipped' => implode(', ', $result['skipped']),
            ]);
        }

        return redirect()->route('cart.index')->with('success', $message);
    }

    public function update(Request $request, CartItem $item, CartService $cartService): RedirectResponse
    {
        $this->ensureItemBelongsToCurrentCart($item, $cartService);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.(int) config('quickman.cart.max_quantity_per_item', 25)],
        ]);

        try {
            $cartService->updateQuantity($item, (int) $validated['quantity']);
        } catch (InsufficientStockException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('flash.cart.updated'));
    }

    public function remove(CartItem $item, CartService $cartService): RedirectResponse
    {
        $this->ensureItemBelongsToCurrentCart($item, $cartService);

        $cartService->removeItem($item);

        return back()->with('success', __('flash.cart.item_removed'));
    }

    public function applyCoupon(Request $request, CartService $cartService, CouponService $coupons): RedirectResponse
    {
        $request->validate(['coupon_code' => ['required', 'string', 'max:50']]);
        $cart = $cartService->current();

        try {
            $coupon = $coupons->validate($request->string('coupon_code')->toString(), $cart->subtotal(), $request->user());
            $cartService->applyCouponCode($coupon->code);
        } catch (InvalidCouponException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('flash.cart.coupon_applied', ['code' => $coupon->code]));
    }

    public function removeCoupon(CartService $cartService): RedirectResponse
    {
        $cartService->applyCouponCode(null);

        return back()->with('success', __('flash.cart.coupon_removed'));
    }

    public function setZone(Request $request, CartService $cartService): RedirectResponse
    {
        $request->validate([
            'delivery_zone_id' => ['required', Rule::exists('delivery_zones', 'id')->where('store_id', app(StoreContext::class)->id())],
        ]);
        $zone = DeliveryZone::query()->findOrFail($request->integer('delivery_zone_id'));
        $cartService->setDeliveryZone($zone);

        return back()->with('success', __('flash.cart.zone_set', ['hub' => $zone->displayHubName(), 'eta' => $zone->eta_label]));
    }

    private function ensureItemBelongsToCurrentCart(CartItem $item, CartService $cartService): void
    {
        abort_unless($item->cart_id === $cartService->current()->id, 404);
    }
}
