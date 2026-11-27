<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';

    public function blocksAvailability(): bool
    {
        return $this === self::Confirmed;
    }
}
