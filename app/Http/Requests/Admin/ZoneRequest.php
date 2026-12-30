<?php

namespace App\Http\Requests\Admin;

use App\Services\StoreContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ZoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $zoneId = $this->route('zone')?->id;
        $storeId = app(StoreContext::class)->id();

        return [
            'name' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:80'],
            'hub_name' => ['required', 'string', 'max:120'],
            'hub_code' => ['required', 'string', 'max:20', Rule::unique('delivery_zones', 'hub_code')->where('store_id', $storeId)->ignore($zoneId)],
            'delivery_fee' => ['required', 'numeric', 'min:0'],
            'min_order_amount' => ['required', 'numeric', 'min:0'],
            'free_delivery_threshold' => ['required', 'numeric', 'min:0'],
            'eta_minutes' => ['required', 'integer', 'min:10', 'max:180'],
            'coverage_notes' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
