<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoBookingSeeder extends Seeder
{
    /**
     * Optional demo data for day view / overlap demos. Idempotent via stable title + room + start.
     */
    public function run(): void
    {
        $today = Carbon::today();

        $demos = [
            [
                'room' => 'Conference Room A',
                'title' => 'Demo: Morning standup',
                'booked_by' => 'Alex Rivera',
                'start' => $today->copy()->setTime(9, 0),
                'end' => $today->copy()->setTime(9, 30),
                'attendee_count' => 8,
                'status' => BookingStatus::Confirmed,
            ],
            [
                'room' => 'Meeting Room B',
                'title' => 'Demo: Client call',
                'booked_by' => 'Jamie Chen',
                'start' => $today->copy()->setTime(11, 0),
                'end' => $today->copy()->setTime(12, 0),
                'attendee_count' => 4,
                'status' => BookingStatus::Confirmed,
            ],
            [
                'room' => 'Board Room',
                'title' => 'Demo: Quarterly review (cancelled)',
                'booked_by' => 'Sam Ortiz',
                'start' => $today->copy()->setTime(14, 0),
                'end' => $today->copy()->setTime(15, 30),
                'attendee_count' => 10,
                'status' => BookingStatus::Cancelled,
            ],
        ];

        foreach ($demos as $demo) {
            $room = Room::query()->where('name', $demo['room'])->first();

            if ($room === null) {
                continue;
            }

            $booking = Booking::query()->updateOrCreate(
                [
                    'room_id' => $room->id,
                    'title' => $demo['title'],
                    'start_time' => $demo['start'],
                ],
                [
                    'booked_by' => $demo['booked_by'],
                    'end_time' => $demo['end'],
                    'attendee_count' => $demo['attendee_count'],
                ],
            );

            $booking->forceFill([
                'status' => $demo['status'],
                'cancelled_at' => $demo['status'] === BookingStatus::Cancelled
                    ? $today->copy()->setTime(8, 0)
                    : null,
            ])->save();
        }
    }
}
