<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminBookingService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        private AdminBookingService $adminBookingService
    ) {}

    /**
     * Display all bookings with optional status filter.
     */
    public function index(Request $request): View
    {
        $status = $request->get('status');
        $bookings = $this->adminBookingService->getAllBookings($status);
        $validStatuses = $this->adminBookingService->getValidStatuses();

        return view('admin.bookings.index', compact('bookings', 'status', 'validStatuses'));
    }

    /**
     * Display booking details.
     */
    public function show(int $id): View
    {
        $booking = $this->adminBookingService->getBookingById($id);

        if (!$booking) {
            abort(404, 'Booking not found');
        }

        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Confirm a booking.
     */
    public function confirm(int $id): RedirectResponse
    {
        try {
            $booking = $this->adminBookingService->confirmBooking($id);
            
            return redirect()
                ->route('admin.bookings.show', $booking->id)
                ->with('success', 'Booking has been confirmed successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Reject a booking.
     */
    public function reject(int $id): RedirectResponse
    {
        try {
            $booking = $this->adminBookingService->rejectBooking($id);
            
            return redirect()
                ->route('admin.bookings.show', $booking->id)
                ->with('success', 'Booking has been rejected successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display admin dashboard.
     */
    public function dashboard(): View
    {
        $stats = $this->adminBookingService->getBookingStats();
        $recentBookings = $this->adminBookingService->getRecentBookings(5);

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
}
