<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PermissionSeeder::class,
            RoomSeeder::class,
        ]);

        if (filter_var(env('SPACEHUB_SEED_DEMO_BOOKINGS', true), FILTER_VALIDATE_BOOLEAN)) {
            $this->call(DemoBookingSeeder::class);
        }
    }
}
