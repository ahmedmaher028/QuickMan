<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(
        public readonly string $productName,
        public readonly int $requested,
        public readonly int $available,
    ) {
        parent::__construct(
            __('exceptions.insufficient_stock', ['available' => $available, 'product' => $productName, 'requested' => $requested])
        );
    }
}
