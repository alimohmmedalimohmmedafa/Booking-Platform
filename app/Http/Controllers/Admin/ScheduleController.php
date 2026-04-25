<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ScheduleService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __construct(
        private ScheduleService $scheduleService
    ) {}

    /**
     * Display all schedules with filters.
     */
    public function index(Request $request): View
    {
        $status = $request->get('status');
        $date = $request->get('date');
        $schedules = $this->scheduleService->getAllSchedules($status, $date);
        $validStatuses = $this->scheduleService->getValidStatuses();

        return view('admin.schedules.index', compact('schedules', 'status', 'date', 'validStatuses'));
    }

    /**
     * Show the form for creating a new schedule.
     */
    public function create(): View
    {
        return view('admin.schedules.create');
    }

    /**
     * Store a newly created schedule.
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'date' => ['required', 'date', 'after_or_equal:today'],
                'start_time' => ['required', 'date_format:H:i'],
                'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
                'status' => ['required', 'in:available,booked'],
            ]);

            $schedule = $this->scheduleService->createSchedule($validated);

            return redirect()
                ->route('admin.schedules.index')
                ->with('success', 'Schedule created successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified schedule.
     */
    public function edit(int $id): View
    {
        $schedule = $this->scheduleService->getScheduleById($id);

        if (!$schedule) {
            abort(404, 'Schedule not found');
        }

        return view('admin.schedules.edit', compact('schedule'));
    }

    /**
     * Update the specified schedule.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'date' => ['required', 'date', 'after_or_equal:today'],
                'start_time' => ['required', 'date_format:H:i'],
                'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
                'status' => ['required', 'in:available,booked'],
            ]);

            $schedule = $this->scheduleService->updateSchedule($id, $validated);

            return redirect()
                ->route('admin.schedules.index')
                ->with('success', 'Schedule updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified schedule.
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->scheduleService->deleteSchedule($id);

            return redirect()
                ->route('admin.schedules.index')
                ->with('success', 'Schedule deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.schedules.index')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show schedule details.
     */
    public function show(int $id): View
    {
        $schedule = $this->scheduleService->getScheduleById($id);

        if (!$schedule) {
            abort(404, 'Schedule not found');
        }

        return view('admin.schedules.show', compact('schedule'));
    }
}
