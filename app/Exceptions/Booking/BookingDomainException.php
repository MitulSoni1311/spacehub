<?php

namespace App\Exceptions\Booking;

use RuntimeException;

abstract class BookingDomainException extends RuntimeException
{
    abstract public function userMessage(): string;
}
