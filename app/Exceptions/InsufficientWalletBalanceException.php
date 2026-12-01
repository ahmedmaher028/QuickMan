<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientWalletBalanceException extends RuntimeException
{
    public function __construct(
        public readonly float $balance,
        public readonly float $required,
    ) {
        parent::__construct(
            'Insufficient QuickWallet balance. Available: '.format_egp($balance).', required: '.format_egp($required).'.'
        );
    }
}
