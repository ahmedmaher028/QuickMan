<?php

namespace App\Http\Requests\Admin;

use App\Services\StoreContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BundleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $storeId = app(StoreContext::class)->id();

        return [
            'name' => ['required', 'string', 'max:160'],
            'tagline' => ['nullable', 'string', 'max:220'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:1'],
            'compare_at_price' => ['nullable', 'numeric', 'gt:price'],
            'accent_color' => ['nullable', 'string', 'max:20'],
            'servings' => ['required', 'integer', 'min:1', 'max:50'],
            'product_ids' => ['required', 'array', 'min:2'],
            'product_ids.*' => ['integer', Rule::exists('products', 'id')->where('store_id', $storeId)],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
