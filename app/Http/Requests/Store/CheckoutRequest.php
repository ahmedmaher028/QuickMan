<?php

namespace App\Http\Requests\Store;

use App\Enums\DeliveryType;
use App\Enums\PaymentMethod;
use App\Services\StoreContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $storeId = app(StoreContext::class)->id();

        return [
            'address_id' => ['required', 'integer', Rule::exists('addresses', 'id')->where('user_id', $this->user()?->id)->where('store_id', $storeId)],
            'delivery_zone_id' => ['required', 'integer', Rule::exists('delivery_zones', 'id')->where('store_id', $storeId)],
            'delivery_type' => ['required', Rule::enum(DeliveryType::class)],
            'delivery_slot_id' => ['nullable', 'required_if:delivery_type,quick_dawn', 'integer', Rule::exists('delivery_slots', 'id')->where('store_id', $storeId)],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'tip_amount' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
            'leave_at_door' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'address_id.required' => 'Please select a delivery address before placing your order.',
            'delivery_slot_id.required_if' => 'Please choose a QuickDawn morning window for scheduled delivery.',
        ];
    }
}
