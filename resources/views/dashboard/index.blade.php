@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $tz = config('app.timezone');
        $now = now()->timezone($tz);
        $occupiedNow = max(0, $roomCount - $availableNowCount);
    @endphp

    <div class="sh-dashboard-hero sh-bleed-sm mb-8 rounded-none px-5 py-8 sm:mb-10 sm:rounded-2xl sm:px-8 sm:py-10">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-xl">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-200">Overview</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-white sm:text-4xl">Dashboard</h1>
                <p class="mt-3 text-sm leading-relaxed text-indigo-100">
                    {{ $now->format('l, j F Y') }}
                    <span class="text-indigo-200/80">·</span>
                    <span class="font-medium text-white">{{ $now->format('H:i') }}</span>
                    <span class="text-indigo-200/80">{{ $now->format('T') }}</span>
                </p>
            </div>

            <div class="grid w-full gap-3 sm:flex sm:w-auto sm:flex-wrap" role="group" aria-label="Quick actions">
                @can('bookings.create')
                    <a href="{{ route('bookings.create') }}" class="sh-btn-primary sh-btn-on-dark">
                        New booking
                    </a>
                @endcan
                @can('availability.view')
                    <a href="{{ route('availability.index') }}" class="sh-btn-secondary sh-btn-on-dark">
                        Find rooms
                    </a>
                @endcan
                @can('bookings.view')
                    <a href="{{ route('bookings.index') }}" class="sh-btn-ghost-on-dark">
                        Day view
                    </a>
                @endcan
            </div>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <article class="sh-stat-card">
            <div class="sh-stat-card__icon sh-stat-card__icon--indigo" aria-hidden="true">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15v18h-15V3zm4.5 0v18m6-18v18M4.5 9h15M4.5 15h15" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-slate-500">Total rooms</p>
                <p class="mt-1 text-3xl font-semibold tabular-nums tracking-tight text-slate-900">{{ $roomCount }}</p>
                <p class="mt-1 text-xs text-slate-500">Registered in SpaceHub</p>
            </div>
        </article>

        <article class="sh-stat-card">
            <div class="sh-stat-card__icon sh-stat-card__icon--violet" aria-hidden="true">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M4.5 8.25h15M4.5 19.5h15a1.5 1.5 0 001.5-1.5V7.5a1.5 1.5 0 00-1.5-1.5h-15A1.5 1.5 0 003 7.5v10.5a1.5 1.5 0 001.5 1.5z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-slate-500">Today’s bookings</p>
                <p class="mt-1 text-3xl font-semibold tabular-nums tracking-tight text-slate-900">{{ $todayBookingCount }}</p>
                <p class="mt-1 text-xs text-slate-500">Active, not cancelled</p>
            </div>
        </article>

        <article class="sh-stat-card sm:col-span-2 lg:col-span-1">
            <div class="sh-stat-card__icon sh-stat-card__icon--emerald" aria-hidden="true">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-slate-500">Available right now</p>
                <p class="mt-1 text-3xl font-semibold tabular-nums tracking-tight text-emerald-700">{{ $availableNowCount }}</p>
                <p class="mt-1 text-xs text-slate-500">
                    @if ($roomCount > 0)
                        {{ $occupiedNow }} {{ Str::plural('room', $occupiedNow) }} in use
                    @else
                        No rooms configured yet
                    @endif
                </p>
            </div>
        </article>
    </div>

    <section class="sh-card mt-10 overflow-hidden" aria-labelledby="schedule-heading">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <div>
                <h2 id="schedule-heading" class="text-base font-semibold text-slate-900">Today’s schedule</h2>
                <p class="mt-0.5 text-sm text-slate-500">Confirmed bookings for today (cancelled entries appear only in day view)</p>
            </div>
            <a href="{{ route('bookings.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                Open day view →
            </a>
        </div>

        @if ($todaySchedule->isEmpty())
            <div class="flex flex-col items-center px-6 py-14 text-center sm:px-8">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400" aria-hidden="true">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="mt-4 text-sm font-medium text-slate-800">No confirmed bookings today</p>
                <p class="mt-1 max-w-sm text-sm text-slate-500">Create a booking or open day view for the full list including cancelled.</p>
                <a href="{{ route('bookings.create') }}" class="sh-btn-primary mt-6">Create booking</a>
            </div>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach ($todaySchedule as $booking)
                    @php
                        $inProgress = $booking->start_time->lte($now) && $booking->end_time->gt($now);
                        $finished = $booking->end_time->lte($now);
                        $upcoming = $booking->start_time->gt($now);
                    @endphp
                    <li @class([
                        'flex flex-col gap-3 px-4 py-5 transition hover:bg-slate-50/80 sm:flex-row sm:gap-4 sm:px-6 md:px-8',
                        'opacity-70' => $finished,
                    ])>
                        <div class="flex shrink-0 items-baseline gap-2 sm:block sm:w-28 sm:text-left">
                            <p class="text-sm font-semibold tabular-nums text-slate-900">
                                {{ $booking->start_time->format('H:i') }}
                            </p>
                            <p class="text-xs tabular-nums text-slate-500">
                                {{ $booking->end_time->format('H:i') }}
                            </p>
                        </div>

                        <div class="hidden w-px shrink-0 bg-slate-200 sm:block" aria-hidden="true"></div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-medium text-slate-900">{{ $booking->title }}</p>
                                @if ($inProgress)
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-600/20">
                                        In progress
                                    </span>
                                @elseif ($upcoming)
                                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-800 ring-1 ring-indigo-600/20">
                                        Upcoming
                                    </span>
                                @elseif ($finished)
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600">
                                        Finished
                                    </span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm text-slate-600">
                                <span class="font-medium text-slate-700">{{ $booking->room->name }}</span>
                                <span class="text-slate-400">·</span>
                                {{ $booking->booked_by }}
                            </p>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection