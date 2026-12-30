<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidEgyptianPhone implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $normalized = preg_replace('/[\s\-]/', '', (string) $value) ?? '';

        if (! preg_match('/^(\+20|0020|0)?1[0125][0-9]{8}$/', $normalized)) {
            $fail(app()->bound('translator') ? __('exceptions.rule.invalid_phone') : 'The phone number must be a valid Egyptian mobile number.');
        }
    }
}
