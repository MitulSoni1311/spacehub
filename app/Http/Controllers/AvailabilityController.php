<?php

namespace App\Http\Controllers;

use App\Exceptions\Booking\BookingValidationException;
use App\Http\Requests\SearchAvailabilityRequest;
use App\Models\Room;
use App\Services\BookingService;
use App\Services\Data\AvailabilitySearchCriteria;
use App\Support\BookingTime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AvailabilityController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService,
    ) {}

    public function index(Request $request): View
    {
        $searched = (bool) $request->session()->get('availability.searched', false);
        $criteria = $request->session()->get('availability.criteria', []);

        $rooms = $searched && is_array($criteria)
            ? $this->roomsForCriteria($criteria)
            : collect();

        return view('availability.index', [
            'rooms' => $rooms,
            'searched' => $searched,
            'criteria' => is_array($criteria) ? $criteria : [],
        ]);
    }

    public function search(SearchAvailabilityRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $this->roomsForCriteria($validated);
        } catch (BookingValidationException $exception) {
            return back()
                ->withInput()
                ->withErrors($exception->errors);
        }

        $request->session()->put('availability.criteria', $validated);
        $request->session()->put('availability.searched', true);

        return redirect()->route('availability.index');
    }

    /**
     * @param  array<string, mixed>  $criteria
     * @return Collection<int, Room>
     */
    private function roomsForCriteria(array $criteria): Collection
    {
        [$start, $end] = BookingTime::window(
            (string) $criteria['date'],
            (string) $criteria['start_time'],
            (string) $criteria['end_time'],
        );

        $search = new AvailabilitySearchCriteria(
            startTime: $start,
            endTime: $end,
            peopleCount: (int) $criteria['people'],
        );

        return $this->bookingService->findAvailableRooms($search);
    }
}
