<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Bundle;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\DeliveryZone;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class CartService
{
    public function current(): Cart
    {
        $user = Auth::user();

        if ($user) {
            return Cart::query()->firstOrCreate(
                ['user_id' => $user->id],
                ['last_activity_at' => now()]
            )->loadMissing(['items.product.category', 'deliveryZone']);
        }

        $cookieName = (string) config('quickman.cart.cookie_name', 'quickman_cart_token');
        $token = request()?->cookie($cookieName);

        if (! $token) {
            $token = Str::random(40);
            Cookie::queue($cookieName, $token, (int) config('quickman.cart.cookie_lifetime_minutes', 43200));
        }

        return Cart::query()->firstOrCreate(
            ['guest_token' => $token],
            ['last_activity_at' => now()]
        )->loadMissing(['items.product.category', 'deliveryZone']);
    }

    public function addProduct(Product $product, int $quantity = 1): CartItem
    {
        $cart = $this->current();
        $quantity = max(1, min($quantity, (int) config('quickman.cart.max_quantity_per_item', 25)));

        $existing = $cart->items()->where('product_id', $product->id)->first();
        $newQty = ($existing?->quantity ?? 0) + $quantity;

        if ($newQty > $product->stock_quantity) {
            throw new InsufficientStockException($product->displayName(), $newQty, $product->stock_quantity);
        }

        $item = $cart->items()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'quantity' => $newQty,
                'unit_price_snapshot' => $product->price,
            ]
        );

        $cart->update(['last_activity_at' => now()]);

        return $item;
    }

    /**
     * Add every in-stock product from a grouped offer at its configured quantity.
     *
     * @return array{units: int, skipped: list<string>}
     */
    public function addBundle(Bundle $bundle): array
    {
        $bundle->loadMissing('products');
        $cart = $this->current();
        $maxPerItem = (int) config('quickman.cart.max_quantity_per_item', 25);
        $units = 0;
        $skipped = [];

        foreach ($bundle->products as $product) {
            $requiredQty = max(1, (int) $product->pivot->quantity);

            if (! $product->is_active) {
                $skipped[] = $product->displayName();

                continue;
            }

            $existingQty = (int) ($cart->items()->where('product_id', $product->id)->value('quantity') ?? 0);
            $targetQty = $existingQty + $requiredQty;

            if ($targetQty > $product->stock_quantity || $targetQty > $maxPerItem) {
                $skipped[] = $product->displayName();

                continue;
            }

            $this->addProduct($product, $requiredQty);
            $units += $requiredQty;
        }

        return ['units' => $units, 'skipped' => $skipped];
    }

    public function updateQuantity(CartItem $item, int $quantity): void
    {
        $cart = $this->current();
        if ($item->cart_id !== $cart->id) {
            return;
        }

        if ($quantity <= 0) {
            $item->delete();
            $cart->update(['last_activity_at' => now()]);

            return;
        }

        $product = $item->product;
        if ($product && $quantity > $product->stock_quantity) {
            throw new InsufficientStockException($product->displayName(), $quantity, $product->stock_quantity);
        }

        $item->update(['quantity' => min($quantity, (int) config('quickman.cart.max_quantity_per_item', 25))]);
        $cart->update(['last_activity_at' => now()]);
    }

    public function removeItem(CartItem $item): void
    {
        $cart = $this->current();
        if ($item->cart_id === $cart->id) {
            $item->delete();
            $cart->update(['last_activity_at' => now()]);
        }
    }

    public function applyCouponCode(?string $code): void
    {
        $this->current()->update([
            'coupon_code' => $code ? strtoupper(trim($code)) : null,
            'last_activity_at' => now(),
        ]);
    }

    public function setDeliveryZone(DeliveryZone $zone): void
    {
        $this->current()->update([
            'delivery_zone_id' => $zone->id,
            'last_activity_at' => now(),
        ]);
    }

    public function clear(?Cart $cart = null): void
    {
        $target = $cart ?? $this->current();
        $target->items()->delete();
        $target->update(['coupon_code' => null, 'last_activity_at' => now()]);
    }

    public function mergeGuestCartIntoUser(User $user): void
    {
        $cookieName = (string) config('quickman.cart.cookie_name', 'quickman_cart_token');
        $token = request()?->cookie($cookieName);
        if (! $token) {
            return;
        }

        $guestCart = Cart::query()->with('items.product')->where('guest_token', $token)->first();
        if (! $guestCart || $guestCart->items->isEmpty()) {
            return;
        }

        $userCart = Cart::query()->firstOrCreate(['user_id' => $user->id], ['last_activity_at' => now()]);

        foreach ($guestCart->items as $guestItem) {
            if (! $guestItem->product) {
                continue;
            }

            $existing = $userCart->items()->where('product_id', $guestItem->product_id)->first();
            $combinedQty = min(
                $guestItem->product->stock_quantity,
                ($existing?->quantity ?? 0) + $guestItem->quantity
            );

            if ($combinedQty > 0) {
                $userCart->items()->updateOrCreate(
                    ['product_id' => $guestItem->product_id],
                    ['quantity' => $combinedQty, 'unit_price_snapshot' => $guestItem->product->price]
                );
            }
        }

        if (! $userCart->coupon_code && $guestCart->coupon_code) {
            $userCart->update(['coupon_code' => $guestCart->coupon_code]);
        }

        $guestCart->delete();
        Cookie::queue(Cookie::forget($cookieName));
    }
}
