<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\User;
use App\Notifications\LowStockAlertNotification;
use Illuminate\Support\Facades\Notification;

class InventoryService
{
    public function decrement(Product $product, int $quantity): Product
    {
        if ($product->stock_quantity < $quantity) {
            throw new InsufficientStockException($product->displayName(), $quantity, $product->stock_quantity);
        }

        $product->decrement('stock_quantity', $quantity);
        $product->increment('sales_count', $quantity);
        $product->refresh();

        if ($product->stock_quantity <= $product->low_stock_threshold) {
            $this->notifyLowStock($product);
        }

        return $product;
    }

    public function restock(Product $product, int $quantity, ?string $note = null): Product
    {
        $product->increment('stock_quantity', max(0, $quantity));
        $product->refresh();
        $product->recordActivity('stock_adjusted', __('flash.activity.restocked', ['product' => $product->name, 'quantity' => $quantity]), [
            'new_stock' => $product->stock_quantity,
            'note' => $note,
        ]);

        return $product;
    }

    public function setExact(Product $product, int $quantity, ?string $note = null): Product
    {
        $previous = $product->stock_quantity;
        $product->update(['stock_quantity' => max(0, $quantity)]);
        $product->recordActivity('stock_adjusted', __('flash.activity.stock_updated', ['product' => $product->name, 'previous' => $previous, 'quantity' => $quantity]), [
            'previous' => $previous,
            'new_stock' => $product->stock_quantity,
            'note' => $note,
        ]);

        return $product;
    }

    public function notifyLowStock(Product $product): void
    {
        $staff = User::query()
            ->where('store_id', $product->store_id)
            ->whereIn('role', [UserRole::SuperAdmin->value, UserRole::Admin->value, UserRole::OperationsManager->value])
            ->get();

        if ($staff->isNotEmpty()) {
            Notification::send($staff, new LowStockAlertNotification($product));
        }
    }
}
