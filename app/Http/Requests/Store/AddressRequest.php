<?php

namespace App\Http\Requests\Store;

use App\Rules\ValidEgyptianPhone;
use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:60'],
            'delivery_zone_id' => ['required', 'integer', 'exists:delivery_zones,id'],
            'street' => ['required', 'string', 'max:255'],
            'building' => ['required', 'string', 'max:60'],
            'floor' => ['nullable', 'string', 'max:30'],
            'apartment' => ['nullable', 'string', 'max:30'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', new ValidEgyptianPhone],
            'is_default' => ['nullable', 'boolean'],
        ];
    }
}
