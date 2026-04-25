<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Services\BookingService;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class BookingController extends Controller
{
    protected $bookingService;

    /**
     * Inject BookingService and apply auth middleware.
     */
    public function __construct(BookingService $bookingService)
    {
        $this->middleware('auth');
        $this->bookingService = $bookingService;
    }

    /**
     * Store a new booking (validated by FormRequest).
     *
     * @param StoreBookingRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreBookingRequest $request)
    {
        try {
            $booking = $this->bookingService->storeBooking(
                Auth::id(),
                $request->input('schedule_id'),
                $request->input('notes')
            );
            return redirect()->route('bookings.show', $booking->id)
                ->with('success', 'Booking created successfully!');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->withErrors(['error' => 'Schedule not found.']);
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show booking confirmation/invoice page.
     *
     * @param int $id
     * @return \Illuminate\Contracts\View\View
     */
    public function show($id)
    {
        $booking = Booking::with(['user', 'schedule'])->findOrFail($id);
        // Optionally, ensure only the owner or admin can view
        if (Auth::id() !== $booking->user_id) {
            abort(403);
        }
        return view('bookings.show', compact('booking'));
    }
}
