<?php

namespace App\Exceptions\Booking;

class BookingValidationException extends BookingDomainException
{
    /**
     * @param  array<string, list<string>>  $errors
     */
    public function __construct(
        string $message,
        public readonly array $errors = [],
    ) {
        parent::__construct($message);
    }

    public function userMessage(): string
    {
        return $this->getMessage();
    }
}
