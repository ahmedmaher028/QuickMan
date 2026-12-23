<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProductBadge;
use App\Services\StoreContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;
        $storeId = app(StoreContext::class)->id();

        return [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('store_id', $storeId)],
            'brand_id' => ['nullable', 'integer', Rule::exists('brands', 'id')->where('store_id', $storeId)],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:60', Rule::unique('products', 'sku')->where('store_id', $storeId)->ignore($productId)],
            'barcode' => ['nullable', 'string', 'max:60'],
            'short_description' => ['nullable', 'string', 'max:280'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0.5'],
            'compare_at_price' => ['nullable', 'numeric', 'gt:price'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'unit_label' => ['required', 'string', 'max:50'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'weight_grams' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'storage_instructions' => ['nullable', 'string', 'max:500'],
            'origin' => ['nullable', 'string', 'max:80'],
            'badge' => ['nullable', Rule::enum(ProductBadge::class)],
            'image' => ['nullable', 'image', 'max:4096'],
            'is_featured' => ['nullable', 'boolean'],
            'is_flash_deal' => ['nullable', 'boolean'],
            'flash_ends_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
