<?php

namespace App\Http\Requests\Admin;

use App\Models\Banner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:280'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'cta_label' => ['required', 'string', 'max:60'],
            'cta_url' => ['required', 'string', 'max:255'],
            'placement' => ['required', Rule::in(array_keys(Banner::PLACEMENTS))],
            'bg_gradient' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => array_filter([
                'nullable',
                'date',
                $this->filled('starts_at') ? 'after_or_equal:starts_at' : null,
            ]),
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'placement.in' => 'Choose one of the available banner placements.',
            'ends_at.after_or_equal' => 'The banner end date must be after or equal to the start date.',
            'image.image' => 'Upload a JPG, PNG, GIF or WebP image up to 4 MB.',
        ];
    }
}
