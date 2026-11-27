<?php

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;

beforeEach(function (): void {
    Carbon::setTestNow(Carbon::parse('2026-11-26 09:00:00', config('app.timezone')));
});

afterEach(function (): void {
    Carbon::setTestNow();
});

it('redirects guests to login', function (): void {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

it('allows staff to sign in and create a booking', function (): void {
    signInAsStaff();

    $room = Room::factory()->create();

    $this->post(route('bookings.store'), [
        'room_id' => $room->id,
        'title' => 'Staff booking',
        'booked_by' => 'Staff User',
        'date' => '2026-11-26',
        'start_time' => '15:00',
        'end_time' => '16:00',
        'recurrence' => 'none',
    ])->assertRedirect(route('bookings.index'));

    expect(Booking::query()->count())->toBe(1);
});

it('creates four weekly bookings when recurrence is selected', function (): void {
    signInAsStaff();

    $room = Room::factory()->create();

    $this->post(route('bookings.store'), [
        'room_id' => $room->id,
        'title' => 'Weekly standup',
        'booked_by' => 'Team',
        'date' => '2026-11-26',
        'start_time' => '16:00',
        'end_time' => '16:30',
        'recurrence' => 'weekly_4',
    ])->assertRedirect(route('bookings.index'))
        ->assertSessionHas('success');

    $bookings = Booking::query()->orderBy('start_time')->get();

    expect($bookings)->toHaveCount(4);
    expect($bookings->pluck('series_id')->unique()->count())->toBe(1);
    expect($bookings[0]->start_time->copy()->addWeek()->eq($bookings[1]->start_time))->toBeTrue();
});

it('forbids staff from cancelling bookings', function (): void {
    $staff = signInAsStaff();
    $booking = Booking::factory()->create();

    $this->post(route('bookings.cancel', $booking))->assertForbidden();

    expect($booking->fresh()->isConfirmed())->toBeTrue();
    expect($staff->isAdmin())->toBeFalse();
});

it('allows admin to cancel bookings', function (): void {
    signInAsAdmin();
    $booking = Booking::factory()->create();

    $this->post(route('bookings.cancel', $booking))
        ->assertRedirect();

    expect($booking->fresh()->isCancelled())->toBeTrue();
});

it('renders utilization rankings for admin users', function (): void {
    signInAsAdmin();

    $room = Room::factory()->create(['name' => 'Popular Room']);
    Booking::factory()->for($room)->create([
        'start_time' => Carbon::parse('2026-11-26 10:00', config('app.timezone')),
        'end_time' => Carbon::parse('2026-11-26 12:00', config('app.timezone')),
    ]);

    $this->get(route('utilization.index'))
        ->assertOk()
        ->assertSee('Popular Room')
        ->assertSee('Room utilization');
});
