<?php

namespace App\Exceptions;

use RuntimeException;

class EmptyCartException extends RuntimeException
{
    public function __construct(?string $message = null)
    {
        parent::__construct($message ?? __('exceptions.empty_cart'));
    }
}
