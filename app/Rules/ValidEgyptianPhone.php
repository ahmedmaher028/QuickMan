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
            $fail('Please enter a valid Egyptian mobile number (e.g., 01012345678).');
        }
    }
}
