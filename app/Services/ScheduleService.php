<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class ScheduleService
{
    /**
     * Get available schedules (paginated).
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAvailableSchedules(int $perPage = 10)
    {
        return Schedule::available()
            ->orderBy('date')
            ->orderBy('start_time')
            ->paginate($perPage);
    }

    /**
     * Get all schedules for admin with relationships and pagination.
     */
    public function getAllSchedules(?string $status = null, ?string $date = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = Schedule::with(['booking']);

        // Filter by status
        if ($status && in_array($status, $this->getValidStatuses())) {
            $query->where('status', $status);
        }

        // Filter by date
        if ($date) {
            $query->whereDate('date', $date);
        }

        return $query->orderBy('date', 'desc')
                    ->orderBy('start_time', 'desc')
                    ->paginate($perPage);
    }

    /**
     * Create a new schedule with business validation.
     */
    public function createSchedule(array $data): Schedule
    {
        // Validate business rules
        $this->validateScheduleData($data);
        $this->checkForOverlappingSchedules($data);

        $schedule = Schedule::create([
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'status' => $data['status'] ?? Schedule::STATUS_AVAILABLE,
        ]);

        return $schedule->fresh(['booking']);
    }

    /**
     * Update an existing schedule.
     */
    public function updateSchedule(int $id, array $data): Schedule
    {
        $schedule = Schedule::findOrFail($id);

        // Check if schedule is booked
        if ($schedule->status === Schedule::STATUS_BOOKED) {
            throw new \Exception('Cannot update a booked schedule');
        }

        // Validate business rules
        $this->validateScheduleData($data);
        $this->checkForOverlappingSchedules($data, $id);

        $schedule->update([
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'status' => $data['status'] ?? $schedule->status,
        ]);

        return $schedule->fresh(['booking']);
    }

    /**
     * Delete a schedule safely.
     */
    public function deleteSchedule(int $id): bool
    {
        $schedule = Schedule::findOrFail($id);

        // Check if schedule is booked
        if ($schedule->status === Schedule::STATUS_BOOKED) {
            throw new \Exception('Cannot delete a booked schedule');
        }

        return $schedule->delete();
    }

    /**
     * Get schedule by ID with relationships.
     */
    public function getScheduleById(int $id): ?Schedule
    {
        return Schedule::with(['booking'])->find($id);
    }

    /**
     * Get schedule statistics for admin dashboard.
     */
    public function getScheduleStats(): array
    {
        return [
            'total' => Schedule::count(),
            'available' => Schedule::where('status', Schedule::STATUS_AVAILABLE)->count(),
            'booked' => Schedule::where('status', Schedule::STATUS_BOOKED)->count(),
            'today' => Schedule::whereDate('date', today())->count(),
        ];
    }

    /**
     * Get upcoming schedules for admin dashboard.
     */
    public function getUpcomingSchedules(int $limit = 5): Collection
    {
        return Schedule::with(['booking'])
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->orderBy('start_time')
            ->limit($limit)
            ->get();
    }

    /**
     * Validate schedule data.
     */
    protected function validateScheduleData(array $data): void
    {
        $startTime = Carbon::parse($data['start_time']);
        $endTime = Carbon::parse($data['end_time']);

        // Check if start time is before end time
        if ($startTime->gte($endTime)) {
            throw new \Exception('Start time must be before end time');
        }

        // Check if duration is reasonable (at least 15 minutes)
        if ($startTime->diffInMinutes($endTime) < 15) {
            throw new \Exception('Schedule duration must be at least 15 minutes');
        }

        // Check if date is not in the past
        if (Carbon::parse($data['date'])->lt(today()->startOfDay())) {
            throw new \Exception('Schedule date cannot be in the past');
        }
    }

    /**
     * Check for overlapping schedules.
     */
    protected function checkForOverlappingSchedules(array $data, ?int $excludeId = null): void
    {
        $query = Schedule::whereDate('date', $data['date'])
            ->where(function ($q) use ($data) {
                $q->where(function ($subQ) use ($data) {
                    // New schedule starts during existing schedule
                    $subQ->where('start_time', '<=', $data['start_time'])
                         ->where('end_time', '>', $data['start_time']);
                })->orWhere(function ($subQ) use ($data) {
                    // New schedule ends during existing schedule
                    $subQ->where('start_time', '<', $data['end_time'])
                         ->where('end_time', '>=', $data['end_time']);
                })->orWhere(function ($subQ) use ($data) {
                    // New schedule completely contains existing schedule
                    $subQ->where('start_time', '>=', $data['start_time'])
                         ->where('end_time', '<=', $data['end_time']);
                });
            });

        // Exclude current schedule when updating
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $overlappingSchedules = $query->get();

        if ($overlappingSchedules->isNotEmpty()) {
            throw new \Exception('Schedule overlaps with existing schedules');
        }
    }

    /**
     * Get valid schedule statuses.
     */
    public function getValidStatuses(): array
    {
        return [
            Schedule::STATUS_AVAILABLE,
            Schedule::STATUS_BOOKED,
        ];
    }

    /**
     * Get status badge color for Bootstrap.
     */
    public function getStatusBadgeColor(string $status): string
    {
        return match($status) {
            Schedule::STATUS_AVAILABLE => 'success',
            Schedule::STATUS_BOOKED => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Format status text for display.
     */
    public function formatStatusText(string $status): string
    {
        return match($status) {
            Schedule::STATUS_AVAILABLE => 'Available',
            Schedule::STATUS_BOOKED => 'Booked',
            default => 'Unknown',
        };
    }
}
