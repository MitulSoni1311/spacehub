<?php

use App\Enums\BookingStatus;
use App\Exceptions\Booking\BookingConflictException;
use App\Exceptions\Booking\BookingValidationException;
use App\Models\Booking;
use App\Models\Room;
use App\Services\BookingService;
use App\Services\Data\AvailabilitySearchCriteria;
use App\Services\Data\CreateBookingData;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;

beforeEach(function (): void {
    Carbon::setTestNow(Carbon::parse('2026-11-26 07:00:00', config('app.timezone')));
});

afterEach(function (): void {
    Carbon::setTestNow();
});

function bookingService(): BookingService
{
    return app(BookingService::class);
}

function at(string $time): Carbon
{
    return Carbon::parse('2026-11-26 '.$time, config('app.timezone'));
}

function createPayload(Room $room, string $start, string $end, array $overrides = []): CreateBookingData
{
    return new CreateBookingData(
        roomId: $overrides['room_id'] ?? $room->id,
        title: $overrides['title'] ?? 'Test meeting',
        bookedBy: $overrides['booked_by'] ?? 'Test User',
        startTime: $overrides['start_time'] ?? at($start),
        endTime: $overrides['end_time'] ?? at($end),
        attendeeCount: $overrides['attendee_count'] ?? null,
    );
}

describe('overlap detection on create', function (): void {
    it('allows adjacent back-to-back bookings in the same room', function (): void {
        $room = Room::factory()->create();
        Booking::factory()->for($room)->create([
            'start_time' => at('10:00'),
            'end_time' => at('11:00'),
        ]);

        $booking = bookingService()->create(createPayload($room, '11:00', '12:00'));

        expect($booking->start_time->format('H:i'))->toBe('11:00');
    });

    it('allows a booking that ends exactly when another begins', function (): void {
        $room = Room::factory()->create();
        Booking::factory()->for($room)->create([
            'start_time' => at('10:00'),
            'end_time' => at('11:00'),
        ]);

        bookingService()->create(createPayload($room, '09:00', '10:00'));

        expect(true)->toBeTrue();
    });

    it('rejects partial overlap', function (): void {
        $room = Room::factory()->create();
        Booking::factory()->for($room)->create([
            'start_time' => at('10:00'),
            'end_time' => at('11:00'),
        ]);

        bookingService()->create(createPayload($room, '10:30', '11:30'));
    })->throws(BookingConflictException::class);

    it('rejects a booking fully inside an existing one', function (): void {
        $room = Room::factory()->create();
        Booking::factory()->for($room)->create([
            'start_time' => at('10:00'),
            'end_time' => at('12:00'),
        ]);

        bookingService()->create(createPayload($room, '11:00', '11:30'));
    })->throws(BookingConflictException::class);

    it('rejects a booking that wraps an existing one', function (): void {
        $room = Room::factory()->create();
        Booking::factory()->for($room)->create([
            'start_time' => at('10:00'),
            'end_time' => at('11:00'),
        ]);

        bookingService()->create(createPayload($room, '09:30', '11:30'));
    })->throws(BookingConflictException::class);

    it('allows overlapping times in different rooms', function (): void {
        $roomA = Room::factory()->create();
        $roomB = Room::factory()->create();
        Booking::factory()->for($roomA)->create([
            'start_time' => at('10:00'),
            'end_time' => at('11:00'),
        ]);

        bookingService()->create(createPayload($roomB, '10:15', '10:45'));

        expect(true)->toBeTrue();
    });

    it('does not block a slot when an overlapping booking is cancelled', function (): void {
        $room = Room::factory()->create();
        Booking::factory()->for($room)->cancelled()->create([
            'start_time' => at('10:00'),
            'end_time' => at('11:00'),
        ]);

        bookingService()->create(createPayload($room, '10:30', '11:30'));

        expect(true)->toBeTrue();
    });

    it('rejects a second create for the same room and interval', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(createPayload($room, '10:00', '11:00'));
        bookingService()->create(createPayload($room, '10:00', '11:00'));
    })->throws(BookingConflictException::class);

    it('rejects create when room id does not exist', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(new CreateBookingData(
            roomId: 999999,
            title: 'Ghost room',
            bookedBy: 'Nobody',
            startTime: at('10:00'),
            endTime: at('11:00'),
        ));
    })->throws(ModelNotFoundException::class);
});

describe('schedule validation', function (): void {
    it('rejects end time equal to start time', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(createPayload($room, '10:00', '10:00'));
    })->throws(BookingValidationException::class);

    it('rejects end time before start time', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(createPayload($room, '11:00', '10:00'));
    })->throws(BookingValidationException::class);

    it('rejects a start time in the past', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(createPayload($room, '06:30', '07:30'));
    })->throws(BookingValidationException::class);

    it('allows exactly four hours duration', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(createPayload($room, '08:00', '12:00'));

        expect(true)->toBeTrue();
    });

    it('rejects duration greater than four hours', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(createPayload($room, '08:00', '12:01'));
    })->throws(BookingValidationException::class);

    it('rejects start before 08:00', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(createPayload($room, '07:30', '09:00'));
    })->throws(BookingValidationException::class);

    it('allows start at 08:00 with valid end', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(createPayload($room, '08:00', '09:00'));

        expect(true)->toBeTrue();
    });

    it('rejects end after 20:00', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(createPayload($room, '19:00', '20:30'));
    })->throws(BookingValidationException::class);

    it('allows end at 20:00', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(createPayload($room, '16:00', '20:00'));

        expect(true)->toBeTrue();
    });

    it('rejects bookings that cross midnight', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(new CreateBookingData(
            roomId: $room->id,
            title: 'Late',
            bookedBy: 'User',
            startTime: Carbon::parse('2026-11-26 19:00', config('app.timezone')),
            endTime: Carbon::parse('2026-11-27 01:00', config('app.timezone')),
        ));
    })->throws(BookingValidationException::class);

    it('trims title and booked_by and rejects blank values', function (): void {
        $room = Room::factory()->create();

        bookingService()->create(new CreateBookingData(
            roomId: $room->id,
            title: '   ',
            bookedBy: 'Valid',
            startTime: at('10:00'),
            endTime: at('11:00'),
        ));
    })->throws(BookingValidationException::class);
});

describe('cancellation', function (): void {
    it('soft-cancels a booking and frees the slot', function (): void {
        $room = Room::factory()->create();
        $booking = bookingService()->create(createPayload($room, '10:00', '11:00'));

        $cancelled = bookingService()->cancel($booking);

        expect($cancelled->status)->toBe(BookingStatus::Cancelled)
            ->and($cancelled->cancelled_at)->not->toBeNull();

        bookingService()->create(createPayload($room, '10:30', '10:45'));

        expect(true)->toBeTrue();
    });

    it('is idempotent when cancelling an already cancelled booking', function (): void {
        $booking = Booking::factory()->cancelled()->create();
        $originalCancelledAt = $booking->cancelled_at;

        $result = bookingService()->cancel($booking->fresh());

        expect($result->status)->toBe(BookingStatus::Cancelled)
            ->and($result->cancelled_at?->equalTo($originalCancelledAt))->toBeTrue();
    });
});

describe('find available rooms', function (): void {
    it('returns rooms with sufficient capacity and no active overlap', function (): void {
        $availableRoom = Room::factory()->create(['capacity' => 8]);
        $busyRoom = Room::factory()->create(['capacity' => 12]);
        Booking::factory()->for($busyRoom)->create([
            'start_time' => at('10:00'),
            'end_time' => at('11:00'),
        ]);

        $available = bookingService()->findAvailableRooms(new AvailabilitySearchCriteria(
            startTime: at('10:00'),
            endTime: at('11:00'),
            peopleCount: 6,
        ));

        expect($available)->toHaveCount(1)
            ->and($available->first()->is($availableRoom))->toBeTrue();
    });

    it('includes a room when the only overlap is cancelled', function (): void {
        $room = Room::factory()->create(['capacity' => 10]);
        Booking::factory()->for($room)->cancelled()->create([
            'start_time' => at('10:00'),
            'end_time' => at('11:00'),
        ]);

        $available = bookingService()->findAvailableRooms(new AvailabilitySearchCriteria(
            startTime: at('10:00'),
            endTime: at('11:00'),
            peopleCount: 4,
        ));

        expect($available->pluck('id'))->toContain($room->id);
    });

    it('throws validation error for invalid windows instead of returning empty', function (): void {
        bookingService()->findAvailableRooms(new AvailabilitySearchCriteria(
            startTime: at('10:00'),
            endTime: at('10:00'),
            peopleCount: 2,
        ));
    })->throws(BookingValidationException::class);

    it('rejects people count below one', function (): void {
        new AvailabilitySearchCriteria(
            startTime: at('10:00'),
            endTime: at('11:00'),
            peopleCount: 0,
        );
    })->throws(BookingValidationException::class);
});

describe('half-open overlap scope', function (): void {
    it('matches the documented SQL predicate on edge times', function (): void {
        $room = Room::factory()->create();
        Booking::factory()->for($room)->create([
            'start_time' => at('10:00'),
            'end_time' => at('11:00'),
        ]);

        expect(bookingService()->hasActiveOverlap($room, at('11:00'), at('12:00')))->toBeFalse();
        expect(bookingService()->hasActiveOverlap($room, at('09:00'), at('10:00')))->toBeFalse();
        expect(bookingService()->hasActiveOverlap($room, at('10:30'), at('11:30')))->toBeTrue();
    });
});
