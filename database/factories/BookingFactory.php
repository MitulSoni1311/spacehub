<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = Carbon::today()->setTime(10, 0);
        $end = (clone $start)->addHour();

        return [
            'room_id' => Room::factory(),
            'title' => fake()->sentence(3),
            'booked_by' => fake()->name(),
            'start_time' => $start,
            'end_time' => $end,
            'attendee_count' => fake()->optional()->numberBetween(1, 12),
            'status' => BookingStatus::Confirmed,
            'cancelled_at' => null,
        ];
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BookingStatus::Cancelled,
            'cancelled_at' => now(),
        ]);
    }
}
