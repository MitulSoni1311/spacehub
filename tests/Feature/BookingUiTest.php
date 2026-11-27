<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;

beforeEach(function (): void {
    Carbon::setTestNow(Carbon::parse('2026-11-26 09:00:00', config('app.timezone')));
    signInAsStaff();
});

afterEach(function (): void {
    Carbon::setTestNow();
});

function uiBookingPayload(Room $room, array $overrides = []): array
{
    return array_merge([
        'room_id' => $room->id,
        'title' => 'UI flow meeting',
        'booked_by' => 'Reception',
        'date' => '2026-11-26',
        'start_time' => '10:00',
        'end_time' => '11:00',
    ], $overrides);
}

it('renders the main pages', function (): void {
    signInAsAdmin();
    $room = Room::factory()->create(['name' => 'UI Test Room']);

    $this->get(route('dashboard'))->assertOk()->assertSee('Dashboard');
    $this->get(route('rooms.index'))->assertOk()->assertSee($room->name);
    $this->get(route('bookings.create'))->assertOk()->assertSee('Create booking');
    $this->get(route('bookings.index'))->assertOk()->assertSee('Bookings by room');
    $this->get(route('availability.index'))->assertOk()->assertSee('Find available rooms');
});

it('creates a booking through the store action', function (): void {
    $room = Room::factory()->create();

    $response = $this->post(route('bookings.store'), uiBookingPayload($room));

    $response->assertRedirect(route('bookings.index'));
    $response->assertSessionHas('success');

    expect(Booking::query()->where('room_id', $room->id)->count())->toBe(1);
});

it('shows a conflict message when the slot overlaps', function (): void {
    $room = Room::factory()->create();
    Booking::factory()->for($room)->create([
        'start_time' => Carbon::parse('2026-11-26 10:00', config('app.timezone')),
        'end_time' => Carbon::parse('2026-11-26 11:00', config('app.timezone')),
    ]);

    $response = $this->from(route('bookings.create'))
        ->post(route('bookings.store'), uiBookingPayload($room, [
            'start_time' => '10:30',
            'end_time' => '11:30',
        ]));

    $response->assertRedirect(route('bookings.create'));
    $response->assertSessionHasErrors('conflict');

    $this->followingRedirects()->post(route('bookings.store'), uiBookingPayload($room, [
        'start_time' => '10:30',
        'end_time' => '11:30',
    ]))->assertOk()->assertSee('This room is already booked for that time.', escape: false);
});

it('shows validation errors for an invalid schedule', function (): void {
    $room = Room::factory()->create();

    $response = $this->from(route('bookings.create'))
        ->post(route('bookings.store'), uiBookingPayload($room, [
            'start_time' => '10:00',
            'end_time' => '10:00',
        ]));

    $response->assertRedirect(route('bookings.create'));
    $response->assertSessionHasErrors('end_time');
});

it('shows each field validation message only once on the create form', function (): void {
    $room = Room::factory()->create();

    $page = $this->from(route('bookings.create'))
        ->followingRedirects()
        ->post(route('bookings.store'), uiBookingPayload($room, [
            'date' => '2026-11-27',
            'start_time' => '03:00',
            'end_time' => '04:00',
        ]));

    $page->assertOk();

    $message = 'Booking must be within operating hours (08:00–20:00).';
    expect(substr_count($page->getContent(), $message))->toBe(1);
});

it('filters the day view by room', function (): void {
    $roomA = Room::factory()->create(['name' => 'Alpha Suite']);
    $roomB = Room::factory()->create(['name' => 'Beta Lounge']);

    Booking::factory()->for($roomA)->create([
        'title' => 'Only in Alpha',
        'start_time' => Carbon::parse('2026-11-26 10:00', config('app.timezone')),
        'end_time' => Carbon::parse('2026-11-26 11:00', config('app.timezone')),
    ]);

    Booking::factory()->for($roomB)->create([
        'title' => 'Only in Beta',
        'start_time' => Carbon::parse('2026-11-26 12:00', config('app.timezone')),
        'end_time' => Carbon::parse('2026-11-26 13:00', config('app.timezone')),
    ]);

    $this->post(route('bookings.filter'), [
        'date' => '2026-11-26',
        'room_id' => $roomA->id,
    ])->assertRedirect(route('bookings.index'));

    $this->get(route('bookings.index'))
        ->assertOk()
        ->assertSee('Only in Alpha')
        ->assertDontSee('Only in Beta');
});

it('cancels a booking from the day view action', function (): void {
    signInAsAdmin();
    $booking = Booking::factory()->create();

    $response = $this->from(route('bookings.index'))
        ->post(route('bookings.cancel', $booking));

    $response->assertRedirect(route('bookings.index'));
    $response->assertSessionHas('success');

    expect($booking->fresh()->status)->toBe(BookingStatus::Cancelled);
});

it('searches for available rooms via the UI route', function (): void {
    $small = Room::factory()->create(['name' => 'Compact', 'capacity' => 8]);
    $busy = Room::factory()->create(['name' => 'Busy Hall', 'capacity' => 20]);

    Booking::factory()->for($busy)->create([
        'start_time' => Carbon::parse('2026-11-26 14:00', config('app.timezone')),
        'end_time' => Carbon::parse('2026-11-26 15:00', config('app.timezone')),
    ]);

    $this->post(route('availability.search'), [
        'date' => '2026-11-26',
        'start_time' => '14:00',
        'end_time' => '15:00',
        'people' => 6,
    ])->assertRedirect(route('availability.index'));

    $this->get(route('availability.index'))
        ->assertOk()
        ->assertSee($small->name)
        ->assertDontSee('No rooms are available');
});
