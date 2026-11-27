@extends('layouts.app')

@section('title', 'Room utilization')

@section('content')
    @php
        $maxMinutes = max(1, (int) $stats->max('booked_minutes'));
    @endphp

    <div class="sh-narrow-lg">
        <header class="sh-page-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Insights</p>
                <h1 class="sh-page-title">Room utilization</h1>
                <p class="sh-page-subtitle">
                    Confirmed bookings ranked by total booked time. Cancelled slots are excluded.
                </p>
            </div>
        </header>

        <section class="sh-card w-full overflow-hidden">
        <div class="border-b border-slate-100 px-4 py-4 sm:px-6 md:px-8">
            <h2 class="text-sm font-semibold text-slate-900">Usage ranking</h2>
        </div>

        @if ($stats->every(fn ($row) => $row['booking_count'] === 0))
            <p class="px-6 py-12 text-center text-sm text-slate-500 sm:px-8">No confirmed bookings yet — utilization will appear after the first bookings.</p>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach ($stats as $index => $row)
                    @php
                        $pct = (int) round(($row['booked_minutes'] / $maxMinutes) * 100);
                        $hours = intdiv($row['booked_minutes'], 60);
                        $mins = $row['booked_minutes'] % 60;
                    @endphp
                    <li class="px-4 py-5 sm:px-6 md:px-8">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="font-medium text-slate-900">
                                    <span class="mr-2 text-sm text-slate-400">#{{ $index + 1 }}</span>
                                    {{ $row['room']->name }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-500">Floor {{ $row['room']->floor }} · capacity {{ $row['room']->capacity }}</p>
                            </div>
                            <div class="text-right text-sm">
                                <p class="font-semibold text-slate-900">{{ $row['booking_count'] }} {{ Str::plural('booking', $row['booking_count']) }}</p>
                                <p class="text-slate-500">{{ $hours }}h {{ $mins }}m total</p>
                            </div>
                        </div>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-indigo-500 transition-all" style="width: {{ $pct }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
        </section>
    </div>
@endsection