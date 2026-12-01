<?php

namespace App\Exceptions;

use RuntimeException;

class ZoneUnavailableException extends RuntimeException
{
    public function __construct(string $zoneName = 'selected area')
    {
        parent::__construct("QuickMan delivery is currently unavailable in {$zoneName}.");
    }
}
