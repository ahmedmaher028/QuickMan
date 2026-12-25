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
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => array_filter([
                'nullable',
                'date',
                $this->filled('starts_at') ? 'after_or_equal:starts_at' : null,
            ]),
            'product_ids' => ['required', 'array', 'min:2'],
            'product_ids.*' => ['integer', 'distinct', Rule::exists('products', 'id')->where('store_id', $storeId)],
            'quantities' => ['nullable', 'array'],
            'quantities.*' => ['integer', 'min:1', 'max:25'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_ids.required' => 'Choose at least two products for this grouped offer.',
            'product_ids.min' => 'Choose at least two products for this grouped offer.',
            'ends_at.after_or_equal' => 'The offer end date must be after or equal to the start date.',
        ];
    }
}
