<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class BookingService
{
    /**
     * Store a new booking for a user and schedule.
     *
     * @param int $userId
     * @param int $scheduleId
     * @param string|null $notes
     * @return Booking
     * @throws Exception
     */
    public function storeBooking(int $userId, int $scheduleId, ?string $notes = null): Booking
    {
        // Check if schedule exists and is available
        $schedule = Schedule::where('id', $scheduleId)->lockForUpdate()->first();
        if (!$schedule) {
            throw new ModelNotFoundException('Schedule not found.');
        }
        if ($schedule->status !== Schedule::STATUS_AVAILABLE) {
            throw new Exception('Schedule is not available.');
        }
        // Prevent duplicate booking (one booking per schedule)
        if ($schedule->booking) {
            throw new Exception('This schedule is already booked.');
        }
        // Transaction: create booking and update schedule
        return DB::transaction(function () use ($userId, $schedule, $notes) {
            $booking = Booking::create([
                'user_id' => $userId,
                'schedule_id' => $schedule->id,
                'status' => Booking::STATUS_PENDING,
                'notes' => $notes,
            ]);
            $schedule->update(['status' => Schedule::STATUS_BOOKED]);
            return $booking;
        });
    }
}
