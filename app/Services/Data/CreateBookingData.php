<?php

namespace App\Services\Data;

use Carbon\CarbonInterface;

final readonly class CreateBookingData
{
    public string $title;

    public string $bookedBy;

    public function __construct(
        public int $roomId,
        string $title,
        string $bookedBy,
        public CarbonInterface $startTime,
        public CarbonInterface $endTime,
        public ?int $attendeeCount = null,
    ) {
        $this->title = trim($title);
        $this->bookedBy = trim($bookedBy);
    }
}
