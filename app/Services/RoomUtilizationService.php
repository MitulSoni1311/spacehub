<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class RoomUtilizationService
{
    /**
     * @return Collection<int, array{room: Room, booking_count: int, booked_minutes: int}>
     */
    public function rankedByUsage(): Collection
    {
        $rooms = Room::query()->ordered()->get()->keyBy('id');

        /** @var Collection<int, object{room_id: int, booking_count: int, booked_minutes: float|int|string}> $aggregates */
        $aggregates = Booking::query()
            ->active()
            ->selectRaw('room_id, COUNT(*) as booking_count')
            ->groupBy('room_id')
            ->get()
            ->keyBy('room_id');

        $minutesByRoom = [];
        foreach (Booking::query()->active()->with('room')->get() as $booking) {
            $minutesByRoom[$booking->room_id] = ($minutesByRoom[$booking->room_id] ?? 0)
                + $this->bookedMinutesFor($booking);
        }

        return $rooms->map(function (Room $room) use ($aggregates, $minutesByRoom) {
            $row = $aggregates->get($room->id);

            return [
                'room' => $room,
                'booking_count' => (int) ($row->booking_count ?? 0),
                'booked_minutes' => (int) ($minutesByRoom[$room->id] ?? 0),
            ];
        })->sortByDesc('booked_minutes')->values();
    }

    private function bookedMinutesFor(Booking $booking): int
    {
        $start = $booking->start_time;
        $end = $booking->end_time;

        if (! $start instanceof CarbonInterface || ! $end instanceof CarbonInterface) {
            return 0;
        }

        return (int) $start->diffInMinutes($end);
    }
}
