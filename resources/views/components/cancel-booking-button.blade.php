@props(['booking'])

@can('cancel', $booking)
@if ($booking->isConfirmed())
    <div x-data="{ open: false }" class="inline">
        <button
            type="button"
            class="rounded-md border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50"
            @click="open = true"
        >
            Cancel
        </button>

        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center"
            role="dialog"
            aria-modal="true"
            aria-labelledby="cancel-title-{{ $booking->id }}"
        >
            <div class="absolute inset-0 bg-slate-900/50" @click="open = false"></div>
            <div class="relative max-h-[min(32rem,90dvh)] w-full max-w-md overflow-y-auto rounded-t-2xl border border-slate-200 bg-white p-6 shadow-xl sm:rounded-xl">
                <h3 id="cancel-title-{{ $booking->id }}" class="text-lg font-semibold text-slate-900">Cancel this booking?</h3>
                <p class="mt-2 text-sm text-slate-600">
                    {{ $booking->title }} · {{ $booking->start_time->format('H:i') }}–{{ $booking->end_time->format('H:i') }}
                </p>
                <p class="mt-1 text-sm text-slate-500">The slot will become available for new bookings.</p>

                <div class="mt-6 flex flex-wrap justify-end gap-3">
                    <button
                        type="button"
                        class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                        @click="open = false"
                    >
                        Keep booking
                    </button>
                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500"
                        >
                            Confirm cancel
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@else
    <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">Cancelled</span>
@endif
@else
    @if ($booking->isConfirmed())
        <span class="text-xs text-slate-500">Admin can cancel</span>
    @else
        <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">Cancelled</span>
    @endif
@endcan