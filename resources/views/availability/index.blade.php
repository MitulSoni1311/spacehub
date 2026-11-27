@extends('layouts.app')

@section('title', 'Find available rooms')

@section('content')
    @php
        $formDate = old('date', $criteria['date'] ?? today()->toDateString());
        $formPeople = old('people', $criteria['people'] ?? '');
        $formStart = old('start_time', $criteria['start_time'] ?? '');
        $formEnd = old('end_time', $criteria['end_time'] ?? '');
    @endphp

    <div class="sh-narrow-md">
        <header class="sh-page-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Search</p>
                <h1 class="sh-page-title">Find available rooms</h1>
                <p class="sh-page-subtitle">Rooms that fit your group and have no conflicting confirmed bookings.</p>
            </div>
        </header>

        <form
            method="POST"
            action="{{ route('availability.search') }}"
            class="sh-card mb-8 grid w-full gap-4 p-4 sm:grid-cols-2 sm:p-6 md:p-8"
        >
        @csrf
        <x-form-field label="Date" name="date" type="date" :required="true" :value="$formDate" />
        <x-form-field label="People" name="people" type="number" :required="true" :value="$formPeople" />

        <div class="sm:col-span-2 grid gap-4 sm:grid-cols-2">
            <x-form-field label="Start time" name="start_time" type="time" :required="true" :value="$formStart" />
            <x-form-field label="End time" name="end_time" type="time" :required="true" :value="$formEnd" />
        </div>

        <div class="sm:col-span-2">
            <button type="submit" class="sh-btn-primary">Search</button>
        </div>
        </form>
    </div>

    @if ($searched)
        @if ($rooms->isEmpty())
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-950" role="status">
                No rooms are available for that window and group size. Try a different time or fewer people.
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($rooms as $room)
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-900">{{ $room->name }}</h2>
                        <p class="mt-1 text-sm text-slate-600">Capacity {{ $room->capacity }} · Floor {{ $room->floor }}</p>
                        <a
                            href="{{ route('bookings.create') }}"
                            class="mt-4 inline-flex text-sm font-semibold text-indigo-700 hover:text-indigo-900"
                        >
                            Book this room →
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    @endif
@endsection