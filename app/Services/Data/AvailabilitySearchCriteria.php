<?php

namespace App\Services\Data;

use App\Exceptions\Booking\BookingValidationException;
use Carbon\CarbonInterface;

final readonly class AvailabilitySearchCriteria
{
    public function __construct(
        public CarbonInterface $startTime,
        public CarbonInterface $endTime,
        public int $peopleCount,
    ) {
        if ($peopleCount < 1) {
            throw new BookingValidationException(
                'Number of people must be at least 1.',
                ['people_count' => ['Number of people must be at least 1.']],
            );
        }
    }
}
