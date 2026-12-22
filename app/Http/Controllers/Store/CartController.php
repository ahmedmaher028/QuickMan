<?php

namespace App\Http\Controllers\Store;

use App\Actions\Coupons\ApplyCouponAction;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidCouponException;
use App\Http\Controllers\Controller;
use App\Models\Bundle;
use App\Models\CartItem;
use App\Models\DeliveryZone;
use App\Models\Product;
use App\Services\CartService;
use App\Services\CheckoutCalculator;
use App\Support\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cartService, CheckoutCalculator $calculator, ApplyCouponAction $applyCoupon): View
    {
        $cart = $cartService->current();
        $coupon = null;

        if ($cart->coupon_code) {
            try {
                $coupon = $applyCoupon->execute($cart->coupon_code, $cart->subtotal(), auth()->user());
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

        return back()->with('success', "Added {$product->name} to your QuickMan basket.");
    }

    public function addBundle(Bundle $bundle, CartService $cartService): RedirectResponse
    {
        $added = $cartService->addBundle($bundle);

        return redirect()->route('cart.index')
            ->with('success', "Added {$added} item(s) from \"{$bundle->name}\" bundle to your basket!");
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

        return back()->with('success', 'Basket updated.');
    }

    public function remove(CartItem $item, CartService $cartService): RedirectResponse
    {
        $this->ensureItemBelongsToCurrentCart($item, $cartService);

        $cartService->removeItem($item);

        return back()->with('success', 'Item removed from your basket.');
    }

    public function applyCoupon(Request $request, CartService $cartService, ApplyCouponAction $applyCoupon): RedirectResponse
    {
        $request->validate(['coupon_code' => ['required', 'string', 'max:50']]);
        $cart = $cartService->current();

        try {
            $coupon = $applyCoupon->execute($request->string('coupon_code')->toString(), $cart->subtotal(), $request->user());
            $cartService->applyCouponCode($coupon->code);
        } catch (InvalidCouponException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Coupon {$coupon->code} applied!");
    }

    public function removeCoupon(CartService $cartService): RedirectResponse
    {
        $cartService->applyCouponCode(null);

        return back()->with('success', 'Coupon removed.');
    }

    public function setZone(Request $request, CartService $cartService): RedirectResponse
    {
        $request->validate([
            'delivery_zone_id' => ['required', Rule::exists('delivery_zones', 'id')->where('store_id', app(StoreContext::class)->id())],
        ]);
        $zone = DeliveryZone::query()->findOrFail($request->integer('delivery_zone_id'));
        $cartService->setDeliveryZone($zone);

        return back()->with('success', "Delivering from {$zone->hub_name} ({$zone->eta_label}).");
    }

    private function ensureItemBelongsToCurrentCart(CartItem $item, CartService $cartService): void
    {
        abort_unless($item->cart_id === $cartService->current()->id, 404);
    }
}
