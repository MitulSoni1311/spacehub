@extends('layouts.app')

@section('title', 'Day view')

@section('content')
    <header class="sh-page-head">
        <div>
            <h1 class="sh-page-title">Bookings by room</h1>
            <p class="sh-page-subtitle">Grouped schedule for the selected day.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="sh-btn-primary shrink-0">
            New booking
        </a>
    </header>

    <form method="POST" action="{{ route('bookings.filter') }}" class="sh-card mb-8 grid gap-4 p-4 sm:p-6 md:grid-cols-2 lg:grid-cols-3 lg:items-end">
        @csrf
        <div class="space-y-1">
            <label for="date" class="block text-sm font-medium text-slate-700">Date</label>
            <input
                type="date"
                name="date"
                id="date"
                value="{{ $date->toDateString() }}"
                class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
            />
        </div>
        <div class="space-y-1">
            <label for="room_id" class="block text-sm font-medium text-slate-700">Room</label>
            <select
                name="room_id"
                id="room_id"
                class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
            >
                <option value="">All rooms</option>
                @foreach ($allRooms as $room)
                    <option value="{{ $room->id }}" @selected($roomId === $room->id)>{{ $room->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row md:col-span-2 lg:col-span-1">
            <button type="submit" class="sh-btn-primary !bg-slate-900 hover:!bg-slate-800">Apply</button>
            <button
                type="submit"
                formaction="{{ route('bookings.filter.reset') }}"
                formmethod="post"
                class="sh-btn-secondary"
            >
                Reset
            </button>
        </div>
    </form>

    <div class="space-y-6">
        @forelse ($rooms as $room)
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <header class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50 px-5 py-3">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">{{ $room->name }}</h2>
                        <p class="text-xs text-slate-500">Floor {{ $room->floor }} · Capacity {{ $room->capacity }}</p>
                    </div>
                </header>

                @if ($room->bookings->isEmpty())
                    <p class="px-5 py-6 text-sm text-slate-500">No bookings on this date.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($room->bookings as $booking)
                            <li class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between @if($booking->isCancelled()) opacity-75 @endif">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-medium text-slate-900">{{ $booking->title }}</p>
                                        @if ($booking->isConfirmed())
                                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800">Confirmed</span>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">Cancelled</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-slate-600">{{ $booking->booked_by }}</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-4">
                                    <p class="text-sm font-medium text-slate-800">
                                        {{ $booking->start_time->format('H:i') }}–{{ $booking->end_time->format('H:i') }}
                                    </p>
                                    <x-cancel-booking-button :booking="$booking" />
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center text-sm text-slate-500">
                No rooms match your filter.
            </div>
        @endforelse
    </div>
@endsection