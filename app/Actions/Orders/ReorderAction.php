<?php

namespace App\Actions\Orders;

use App\Models\Order;
use App\Services\CartService;

class ReorderAction
{
    public function __construct(private readonly CartService $cartService) {}

    public function execute(Order $order): int
    {
        $order->loadMissing('items.product');
        $added = 0;

        foreach ($order->items as $item) {
            if ($item->product && $item->product->is_active && $item->product->stock_quantity > 0) {
                $qty = min($item->quantity, $item->product->stock_quantity);
                $this->cartService->addProduct($item->product, $qty);
                $added++;
            }
        }

        return $added;
    }
}
