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
            $name = $this->product->displayName();
            $message = app()->bound('translator')
                ? __('exceptions.rule.insufficient_stock', ['available' => $this->product->stock_quantity, 'product' => $name])
                : "Only {$this->product->stock_quantity} units of {$name} are available.";

            $fail($message);
        }
    }
}
