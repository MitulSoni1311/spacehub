<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = Carbon::today();

        $todaySchedule = Booking::query()
            ->with('room')
            ->active()
            ->onDate($today)
            ->orderedByStart()
            ->limit(12)
            ->get();

        $now = now();
        $availableNowCount = Room::query()
            ->whereDoesntHave('bookings', function ($query) use ($now): void {
                /** @var Builder<Booking> $query */
                $query->active()
                    ->where('start_time', '<=', $now)
                    ->where('end_time', '>', $now);
            })
            ->count();

        return view('dashboard.index', [
            'roomCount' => Room::query()->count(),
            'todayBookingCount' => Booking::query()->active()->onDate($today)->count(),
            'availableNowCount' => $availableNowCount,
            'todaySchedule' => $todaySchedule,
        ]);
    }
}
