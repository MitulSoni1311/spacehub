<?php

namespace App\Http\Controllers;

use App\Exceptions\Booking\BookingConflictException;
use App\Exceptions\Booking\BookingValidationException;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Room;
use App\Services\BookingService;
use App\Services\Data\CreateBookingData;
use App\Support\BookingTime;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class BookingController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private readonly BookingService $bookingService,
    ) {}

    public function index(Request $request): View
    {
        $date = Carbon::parse($request->session()->get('day_view.date', today()->toDateString()))->startOfDay();
        $roomId = $request->session()->get('day_view.room_id');
        $roomId = is_numeric($roomId) ? (int) $roomId : null;

        $roomsQuery = Room::query()->ordered();
        if ($roomId !== null) {
            $roomsQuery->whereKey($roomId);
        }

        $rooms = $roomsQuery
            ->with([
                'bookings' => function ($query) use ($date): void {
                    /** @var Builder<Booking> $query */
                    $query->onDate($date)->orderedByStart();
                },
            ])
            ->get();

        return view('bookings.index', [
            'rooms' => $rooms,
            'date' => $date,
            'roomId' => $roomId,
            'allRooms' => Room::query()->ordered()->get(['id', 'name']),
        ]);
    }

    public function filterDayView(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'room_id' => ['nullable', 'integer', 'exists:rooms,id'],
        ]);

        $request->session()->put('day_view.date', $validated['date']);

        if ($request->filled('room_id')) {
            $request->session()->put('day_view.room_id', (int) $validated['room_id']);
        } else {
            $request->session()->forget('day_view.room_id');
        }

        return redirect()->route('bookings.index');
    }

    public function resetDayView(Request $request): RedirectResponse
    {
        $request->session()->forget(['day_view.date', 'day_view.room_id']);

        return redirect()->route('bookings.index');
    }

    public function create(): View
    {
        return view('bookings.create', [
            'rooms' => Room::query()->ordered()->get(),
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        [$start, $end] = BookingTime::window(
            $request->string('date')->toString(),
            $request->string('start_time')->toString(),
            $request->string('end_time')->toString(),
        );

        $data = new CreateBookingData(
            roomId: (int) $request->input('room_id'),
            title: $request->string('title')->toString(),
            bookedBy: $request->string('booked_by')->toString(),
            startTime: $start,
            endTime: $end,
            attendeeCount: $request->filled('attendee_count') ? (int) $request->input('attendee_count') : null,
        );

        $recurrence = $request->string('recurrence')->toString();

        try {
            if ($recurrence === 'weekly_4') {
                $this->bookingService->createWeeklySeries($data, 4);
                $successMessage = 'Four weekly bookings created successfully.';
            } else {
                $this->bookingService->create($data);
                $successMessage = 'Booking created successfully.';
            }
        } catch (BookingConflictException $exception) {
            return back()
                ->withInput()
                ->withErrors(['conflict' => $exception->userMessage()]);
        } catch (BookingValidationException $exception) {
            return back()
                ->withInput()
                ->withErrors($exception->errors);
        }

        $request->session()->put('day_view.date', $request->input('date'));

        return redirect()
            ->route('bookings.index')
            ->with('success', $successMessage);
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        $this->bookingService->cancel($booking);

        return back()->with('success', 'Booking cancelled.');
    }
}
