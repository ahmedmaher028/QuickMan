<?php

namespace App\Http\Controllers\Store;

use App\Actions\Coupons\ApplyCouponAction;
use App\Actions\Orders\PlaceOrderAction;
use App\DTOs\CheckoutData;
use App\Enums\DeliveryType;
use App\Enums\PaymentMethod;
use App\Exceptions\EmptyCartException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InsufficientWalletBalanceException;
use App\Exceptions\InvalidCouponException;
use App\Exceptions\ZoneUnavailableException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Store\CheckoutRequest;
use App\Models\DeliverySlot;
use App\Models\DeliveryZone;
use App\Services\CartService;
use App\Services\CheckoutCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(CartService $cartService, CheckoutCalculator $calculator, ApplyCouponAction $applyCoupon): View|RedirectResponse
    {
        $cart = $cartService->current();
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Add items to your basket before checking out.');
        }

        if (setting('maintenance_mode', false)) {
            return redirect()->route('cart.index')->with('error', 'QuickMan checkout is briefly paused for maintenance.');
        }

        $user = auth()->user();
        $addresses = $user->addresses()->with('deliveryZone')->get();
        $zones = DeliveryZone::query()->active()->orderBy('city')->orderBy('name')->get();
        $slots = DeliverySlot::query()->with('deliveryZone')->available()->orderBy('slot_date')->orderBy('starts_at')->limit(16)->get();

        $coupon = null;
        if ($cart->coupon_code) {
            try {
                $coupon = $applyCoupon->execute($cart->coupon_code, $cart->subtotal(), $user);
            } catch (InvalidCouponException) {
                $cartService->applyCouponCode(null);
            }
        }

        $selectedZone = $addresses->first()?->deliveryZone ?? $cart->deliveryZone ?? $zones->first();
        $summary = $calculator->calculate($cart, DeliveryType::QuickNow, $selectedZone, $coupon, $user);
        $paymentMethods = PaymentMethod::cases();
        $deliveryTypes = DeliveryType::cases();

        return view('store.checkout', compact('cart', 'addresses', 'zones', 'slots', 'summary', 'coupon', 'paymentMethods', 'deliveryTypes'));
    }

    public function store(CheckoutRequest $request, CartService $cartService, PlaceOrderAction $placeOrder): RedirectResponse
    {
        try {
            $data = CheckoutData::fromArray($request->user()->id, $request->validated());
            $order = $placeOrder->execute($request->user(), $cartService->current(), $data);
        } catch (EmptyCartException|InsufficientStockException|InvalidCouponException|ZoneUnavailableException|InsufficientWalletBalanceException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order)
            ->with('success', "Order {$order->order_number} confirmed! Your QuickMan rider is preparing your basket.");
    }
}
