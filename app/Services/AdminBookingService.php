<?php

namespace App\Services;

use App\Models\Booking;
use App\Notifications\BookingStatusNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminBookingService
{
    /**
     * Get all bookings with relationships and optional status filter.
     */
    public function getAllBookings(?string $status = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = Booking::with(['user', 'schedule']);

        if ($status && in_array($status, $this->getValidStatuses())) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get booking details by ID with relationships.
     */
    public function getBookingById(int $id): ?Booking
    {
        return Booking::with(['user', 'schedule'])->find($id);
    }

    /**
     * Confirm a booking.
     */
    public function confirmBooking(int $bookingId): Booking
    {
        $booking = $this->getBookingById($bookingId);

        if (!$booking) {
            throw new \Exception('Booking not found');
        }

        if ($booking->status === Booking::STATUS_CONFIRMED) {
            throw new \Exception('Booking is already confirmed');
        }

        $booking->update(['status' => Booking::STATUS_CONFIRMED]);

        // Send notification to user
        $booking->user->notify(new BookingStatusNotification($booking, Booking::STATUS_CONFIRMED));

        return $booking->fresh(['user', 'schedule']);
    }

    /**
     * Reject a booking.
     */
    public function rejectBooking(int $bookingId): Booking
    {
        $booking = $this->getBookingById($bookingId);

        if (!$booking) {
            throw new \Exception('Booking not found');
        }

        if ($booking->status === Booking::STATUS_REJECTED) {
            throw new \Exception('Booking is already rejected');
        }

        $booking->update(['status' => Booking::STATUS_REJECTED]);

        // Send notification to user
        $booking->user->notify(new BookingStatusNotification($booking, Booking::STATUS_REJECTED));

        return $booking->fresh(['user', 'schedule']);
    }

    /**
     * Get booking statistics for dashboard.
     */
    public function getBookingStats(): array
    {
        return [
            'total' => Booking::count(),
            'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'confirmed' => Booking::where('status', Booking::STATUS_CONFIRMED)->count(),
            'rejected' => Booking::where('status', Booking::STATUS_REJECTED)->count(),
        ];
    }

    /**
     * Get recent bookings for dashboard.
     */
    public function getRecentBookings(int $limit = 5): Collection
    {
        return Booking::with(['user', 'schedule'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get valid booking statuses.
     */
    public function getValidStatuses(): array
    {
        return [
            Booking::STATUS_PENDING,
            Booking::STATUS_CONFIRMED,
            Booking::STATUS_REJECTED,
        ];
    }

    /**
     * Get status badge color for Bootstrap.
     */
    public function getStatusBadgeColor(string $status): string
    {
        return match($status) {
            Booking::STATUS_PENDING => 'warning',
            Booking::STATUS_CONFIRMED => 'success',
            Booking::STATUS_REJECTED => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Format status text for display.
     */
    public function formatStatusText(string $status): string
    {
        return match($status) {
            Booking::STATUS_PENDING => 'Pending',
            Booking::STATUS_CONFIRMED => 'Confirmed',
            Booking::STATUS_REJECTED => 'Rejected',
            default => 'Unknown',
        };
    }
}
