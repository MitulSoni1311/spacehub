<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Exceptions\Booking\BookingConflictException;
use App\Exceptions\Booking\BookingValidationException;
use App\Models\Booking;
use App\Models\Room;
use App\Services\Data\AvailabilitySearchCriteria;
use App\Services\Data\CreateBookingData;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    public function __construct(
        private readonly BookingScheduleValidator $scheduleValidator,
    ) {}

    public function create(CreateBookingData $data, ?string $seriesId = null): Booking
    {
        $this->assertCreatePayload($data);
        $this->scheduleValidator->assertValidWindow($data->startTime, $data->endTime);

        return DB::transaction(fn (): Booking => $this->persistBooking($data, $seriesId));
    }

    /**
     * Create the same weekly slot for the given number of weeks (all-or-nothing).
     *
     * @return Collection<int, Booking>
     */
    public function createWeeklySeries(CreateBookingData $data, int $weekCount = 4): Collection
    {
        $this->assertCreatePayload($data);
        $seriesId = (string) Str::uuid();

        return DB::transaction(function () use ($data, $weekCount, $seriesId): Collection {
            $bookings = new Collection;

            for ($week = 0; $week < $weekCount; $week++) {
                $start = $data->startTime->copy()->addWeeks($week);
                $end = $data->endTime->copy()->addWeeks($week);
                $this->scheduleValidator->assertValidWindow($start, $end);

                $occurrence = new CreateBookingData(
                    roomId: $data->roomId,
                    title: $data->title,
                    bookedBy: $data->bookedBy,
                    startTime: $start,
                    endTime: $end,
                    attendeeCount: $data->attendeeCount,
                );

                try {
                    $bookings->push($this->persistBooking($occurrence, $seriesId));
                } catch (BookingConflictException) {
                    throw new BookingConflictException(
                        'Occurrence '.($week + 1)." of {$weekCount} conflicts with an existing booking.",
                    );
                }
            }

            return $bookings;
        });
    }

    public function cancel(Booking $booking): Booking
    {
        if ($booking->isCancelled()) {
            return $booking;
        }

        $booking->forceFill([
            'status' => BookingStatus::Cancelled,
            'cancelled_at' => now(),
        ])->save();

        return $booking->fresh(['room']);
    }

    /**
     * @return Collection<int, Room>
     */
    public function findAvailableRooms(AvailabilitySearchCriteria $criteria): Collection
    {
        $this->scheduleValidator->assertValidWindow($criteria->startTime, $criteria->endTime);

        return Room::query()
            ->withMinimumCapacity($criteria->peopleCount)
            ->whereDoesntHave('bookings', function ($query) use ($criteria): void {
                /** @var Builder<Booking> $query */
                $query->active()->overlapping($criteria->startTime, $criteria->endTime);
            })
            ->ordered()
            ->get();
    }

    public function hasActiveOverlap(
        Room|int $room,
        CarbonInterface $start,
        CarbonInterface $end,
        ?int $exceptBookingId = null,
    ): bool {
        $query = Booking::query()
            ->active()
            ->forRoom($room)
            ->overlapping($start, $end);

        if ($exceptBookingId !== null) {
            $query->whereKeyNot($exceptBookingId);
        }

        return $query->exists();
    }

    /**
     * @throws BookingValidationException
     */
    private function assertCreatePayload(CreateBookingData $data): void
    {
        $errors = [];

        if ($data->title === '') {
            $errors['title'][] = 'Meeting title is required.';
        } elseif (strlen($data->title) > 255) {
            $errors['title'][] = 'Meeting title may not exceed 255 characters.';
        }

        if ($data->bookedBy === '') {
            $errors['booked_by'][] = 'Booked-by name is required.';
        } elseif (strlen($data->bookedBy) > 100) {
            $errors['booked_by'][] = 'Booked-by name may not exceed 100 characters.';
        }

        if ($data->attendeeCount !== null && $data->attendeeCount < 1) {
            $errors['attendee_count'][] = 'Attendee count must be at least 1 when provided.';
        }

        if ($errors !== []) {
            throw new BookingValidationException('The booking details are invalid.', $errors);
        }
    }

    private function persistBooking(CreateBookingData $data, ?string $seriesId = null): Booking
    {
        $room = Room::query()
            ->whereKey($data->roomId)
            ->lockForUpdate()
            ->firstOrFail();

        if ($this->hasActiveOverlap($room, $data->startTime, $data->endTime)) {
            throw new BookingConflictException;
        }

        $booking = Booking::query()->create([
            'room_id' => $room->id,
            'title' => $data->title,
            'booked_by' => $data->bookedBy,
            'start_time' => $data->startTime,
            'end_time' => $data->endTime,
            'attendee_count' => $data->attendeeCount,
            'series_id' => $seriesId,
        ]);

        $booking->forceFill([
            'status' => BookingStatus::Confirmed,
            'cancelled_at' => null,
        ])->save();

        return $booking->load('room');
    }
}
