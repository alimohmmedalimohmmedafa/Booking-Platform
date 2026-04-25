<?php

namespace App\Http\Controllers;

use App\Services\ScheduleService;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    protected $scheduleService;

    /**
     * Inject ScheduleService and apply auth middleware.
     */
    public function __construct(ScheduleService $scheduleService)
    {
        $this->middleware('auth');
        $this->scheduleService = $scheduleService;
    }

    /**
     * Display a listing of available schedules grouped by date.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $schedules = $this->scheduleService->getAvailableSchedules();
        
        // Group schedules by date
        $groupedSchedules = $schedules->groupBy(function ($schedule) {
            return $schedule->date->format('Y-m-d');
        });
        
        return view('schedules.index', compact('groupedSchedules'));
    }
}
