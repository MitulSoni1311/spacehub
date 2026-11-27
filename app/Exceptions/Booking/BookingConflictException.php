<?php

namespace App\Exceptions\Booking;

class BookingConflictException extends BookingDomainException
{
    public function __construct(
        string $message = 'This room is already booked for that time.',
    ) {
        parent::__construct($message);
    }

    public function userMessage(): string
    {
        return $this->getMessage();
    }
}
