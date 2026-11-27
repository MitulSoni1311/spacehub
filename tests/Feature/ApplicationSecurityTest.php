<?php

use App\Models\Room;
use Carbon\Carbon;

beforeEach(function (): void {
    Carbon::setTestNow(Carbon::parse('2026-11-26 09:00:00', config('app.timezone')));
});

afterEach(function (): void {
    Carbon::setTestNow();
});

it('includes csrf fields on the booking creation form', function (): void {
    signInAsStaff();

    $this->get(route('bookings.create'))
        ->assertOk()
        ->assertSee('name="_token"', false);
});

it('places booking mutations on the web middleware group', function (): void {
    $route = app('router')->getRoutes()->getByName('bookings.store');

    expect($route)->not->toBeNull();
    expect($route->middleware())->toContain('web');
});

it('rejects prohibited status fields on booking create', function (): void {
    signInAsStaff();
    $room = Room::factory()->create();

    $this->from(route('bookings.create'))
        ->post(route('bookings.store'), [
            'room_id' => $room->id,
            'title' => 'Sneaky cancel',
            'booked_by' => 'Tester',
            'date' => '2026-11-26',
            'start_time' => '10:00',
            'end_time' => '11:00',
            'status' => 'cancelled',
        ])
        ->assertSessionHasErrors('status');
});
