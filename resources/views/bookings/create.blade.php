@extends('layouts.app')

@section('title', 'New booking')

@section('content')
    <div class="sh-narrow">
        <header class="sh-page-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Reception</p>
                <h1 class="sh-page-title">New booking</h1>
                <p class="sh-page-subtitle">
                    Same calendar day only · 08:00–20:00 · maximum 4 hours. Adjacent slots in the same room are allowed.
                </p>
            </div>
        </header>

        <form
            method="POST"
            action="{{ route('bookings.store') }}"
            class="sh-card w-full space-y-8 p-4 sm:p-6 md:p-8"
            novalidate
        >
        @csrf

        <section class="space-y-5">
            <h2 class="text-sm font-semibold text-slate-900">Room &amp; details</h2>

            <div class="space-y-1.5">
                <label for="room_id" class="block text-sm font-medium text-slate-800">
                    Room <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <select
                    name="room_id"
                    id="room_id"
                    required
                    @class([
                        'block w-full rounded-lg border bg-white px-3 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2',
                        'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has('room_id'),
                        'border-slate-300 focus:border-indigo-500 focus:ring-indigo-100' => ! $errors->has('room_id'),
                    ])
                >
                    <option value="">Select a room</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected((string) old('room_id') === (string) $room->id)>
                            {{ $room->name }} — {{ $room->capacity }} people, floor {{ $room->floor }}
                        </option>
                    @endforeach
                </select>
                @if ($errors->has('room_id'))
                    <p class="text-sm font-medium text-red-600">{{ $errors->first('room_id') }}</p>
                @endif
            </div>

            <x-form-field label="Meeting title" name="title" :required="true" />
            <x-form-field label="Booked by" name="booked_by" :required="true" hint="Name shown on the day view." />
        </section>

        <section class="space-y-5 border-t border-slate-100 pt-6">
            <h2 class="text-sm font-semibold text-slate-900">Schedule</h2>
            <x-form-field label="Date" name="date" type="date" :required="true" :value="old('date', today()->toDateString())" />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-form-field
                    label="Start time"
                    name="start_time"
                    type="time"
                    :required="true"
                    :value="old('start_time')"
                    hint="Earliest 08:00"
                />
                <x-form-field
                    label="End time"
                    name="end_time"
                    type="time"
                    :required="true"
                    :value="old('end_time')"
                    hint="Latest 20:00"
                />
            </div>
        </section>

        <section class="space-y-5 border-t border-slate-100 pt-6">
            <h2 class="text-sm font-semibold text-slate-900">Recurrence</h2>
            <div class="space-y-1.5">
                <label for="recurrence" class="block text-sm font-medium text-slate-800">Repeat</label>
                <select
                    name="recurrence"
                    id="recurrence"
                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                    <option value="none" @selected(old('recurrence', 'none') === 'none')>One-time booking</option>
                    <option value="weekly_4" @selected(old('recurrence') === 'weekly_4')>Weekly for 4 weeks</option>
                </select>
                <p class="text-xs text-slate-500">Series uses the same room and time slot each week. All four must be free or none are created.</p>
            </div>
        </section>

        <section class="space-y-5 border-t border-slate-100 pt-6">
            <x-form-field label="Attendees" name="attendee_count" type="number" :value="old('attendee_count')" hint="Optional — used when searching availability." />
        </section>

        <div class="flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:flex-wrap">
            <button type="submit" class="sh-btn-primary">Create booking</button>
            <a href="{{ route('bookings.index') }}" class="sh-btn-secondary">Back to day view</a>
        </div>
        </form>
    </div>
@endsection