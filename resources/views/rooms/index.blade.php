@extends('layouts.app')

@section('title', 'Rooms')

@section('content')
    <header class="sh-page-head">
        <div>
            <h1 class="sh-page-title">Meeting rooms</h1>
            <p class="sh-page-subtitle">Capacity and floor for each bookable space.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="sh-btn-primary shrink-0">
            Book a room
        </a>
    </header>

    <div class="sh-card overflow-hidden p-0">
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3">Room</th>
                        <th scope="col" class="px-5 py-3">Capacity</th>
                        <th scope="col" class="px-5 py-3">Floor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rooms as $room)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-4 font-medium text-slate-900">{{ $room->name }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $room->capacity }} people</td>
                            <td class="px-5 py-4 text-slate-700">Floor {{ $room->floor }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-10 text-center text-slate-500">No rooms have been seeded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="grid gap-3 p-4 sm:grid-cols-2 md:hidden">
            @forelse ($rooms as $room)
                <article class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                    <h2 class="font-semibold text-slate-900">{{ $room->name }}</h2>
                    <p class="mt-1 text-sm text-slate-600">Capacity {{ $room->capacity }} · Floor {{ $room->floor }}</p>
                </article>
            @empty
                <p class="col-span-full py-8 text-center text-sm text-slate-500">No rooms have been seeded yet.</p>
            @endforelse
        </div>
    </div>
@endsection