<?php

namespace App\Rules;

use App\Models\Product;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SufficientStock implements ValidationRule
{
    public function __construct(private readonly Product $product) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ((int) $value > $this->product->stock_quantity) {
            $fail("Only {$this->product->stock_quantity} unit(s) of {$this->product->name} remain in stock.");
        }
    }
}
