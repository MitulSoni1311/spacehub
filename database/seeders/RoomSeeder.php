<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Idempotent: safe to run on every migrate --seed / Docker entrypoint.
     *
     * @var list<array{name: string, capacity: int, floor: int}>
     */
    private const ROOMS = [
        ['name' => 'Conference Room A', 'capacity' => 10, 'floor' => 1],
        ['name' => 'Meeting Room B', 'capacity' => 6, 'floor' => 1],
        ['name' => 'Meeting Room C', 'capacity' => 8, 'floor' => 2],
        ['name' => 'Board Room', 'capacity' => 12, 'floor' => 2],
        ['name' => 'Focus Room', 'capacity' => 4, 'floor' => 3],
        ['name' => 'Training Room', 'capacity' => 15, 'floor' => 3],
    ];

    public function run(): void
    {
        foreach (self::ROOMS as $room) {
            Room::query()->updateOrCreate(
                ['name' => $room['name']],
                [
                    'capacity' => $room['capacity'],
                    'floor' => $room['floor'],
                ],
            );
        }
    }
}
