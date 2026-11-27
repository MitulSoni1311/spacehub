<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

final class BookingTime
{
    /**
     * Merge a calendar date with HH:MM start/end in the application timezone.
     *
     * @return array{0: CarbonInterface, 1: CarbonInterface}
     */
    public static function window(string $date, string $startTime, string $endTime): array
    {
        $timezone = config('app.timezone');

        $start = Carbon::parse($date.' '.$startTime, $timezone);
        $end = Carbon::parse($date.' '.$endTime, $timezone);

        return [$start, $end];
    }
}
