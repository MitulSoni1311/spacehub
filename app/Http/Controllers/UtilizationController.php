<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Services\RoomUtilizationService;
use Illuminate\View\View;

class UtilizationController extends Controller
{
    public function __construct(
        private readonly RoomUtilizationService $utilizationService,
    ) {}

    public function __invoke(): View
    {
        return view('utilization.index', [
            'stats' => $this->utilizationService->rankedByUsage(),
            'rooms' => Room::query()->ordered()->get(),
        ]);
    }
}
