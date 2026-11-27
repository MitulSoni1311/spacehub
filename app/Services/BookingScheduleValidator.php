<?php

namespace App\Services;

use App\Exceptions\Booking\BookingValidationException;
use App\Support\BookingRules;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class BookingScheduleValidator
{
    /**
     * Enforce assignment time rules in the application timezone.
     *
     * @throws BookingValidationException
     */
    public function assertValidWindow(CarbonInterface $start, CarbonInterface $end): void
    {
        $errors = [];

        $start = Carbon::parse($start)->timezone(config('app.timezone'));
        $end = Carbon::parse($end)->timezone(config('app.timezone'));

        if ($end->lessThanOrEqualTo($start)) {
            $errors['end_time'][] = 'End time must be after start time.';
        }

        if ($start->lessThan(now())) {
            $errors['start_time'][] = 'Start time cannot be in the past.';
        }

        if (! $start->isSameDay($end)) {
            $errors['end_time'][] = 'Booking must start and end on the same calendar day.';
        }

        if ($end->greaterThan($start)) {
            $durationMinutes = $start->diffInMinutes($end);
            if ($durationMinutes > BookingRules::MAX_DURATION_MINUTES) {
                $errors['end_time'][] = 'Booking duration cannot exceed four hours.';
            }
        }

        $openAt = $start->copy()->startOfDay()->setTimeFromTimeString(BookingRules::OPERATING_OPEN);
        $closeAt = $start->copy()->startOfDay()->setTimeFromTimeString(BookingRules::OPERATING_CLOSE);

        if ($start->lessThan($openAt)) {
            $errors['start_time'][] = 'Booking must be within operating hours (08:00–20:00).';
        }

        if ($end->greaterThan($closeAt)) {
            $errors['end_time'][] = 'Booking must be within operating hours (08:00–20:00).';
        }

        if ($errors !== []) {
            throw new BookingValidationException(
                'The booking time is invalid.',
                $errors,
            );
        }
    }
}
