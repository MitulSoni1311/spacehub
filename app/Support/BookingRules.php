<?php

namespace App\Support;

final class BookingRules
{
    public const MAX_DURATION_MINUTES = 240;

    public const OPERATING_OPEN = '08:00';

    public const OPERATING_CLOSE = '20:00';

    private function __construct() {}
}
