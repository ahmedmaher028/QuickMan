<?php

namespace App\Exceptions;

use RuntimeException;

class EmptyCartException extends RuntimeException
{
    public function __construct(string $message = 'Your QuickMan cart is empty. Add fresh essentials before checking out.')
    {
        parent::__construct($message);
    }
}
