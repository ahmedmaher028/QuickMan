<?php

namespace App\Exceptions;

use RuntimeException;

class ZoneUnavailableException extends RuntimeException
{
    public function __construct(?string $zoneName = null)
    {
        $zoneName ??= __('exceptions.zone_default_area');

        parent::__construct(__('exceptions.zone_unavailable', ['zone' => $zoneName]));
    }
}
