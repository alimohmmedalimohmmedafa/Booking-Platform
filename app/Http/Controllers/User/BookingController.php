<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display user's bookings.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        
        $bookings = Booking::with(['schedule'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.bookings.index', compact('bookings'));
    }

    /**
     * Display specific booking details.
     */
    public function show(int $id): View
    {
        $user = auth()->user();
        
        $booking = Booking::with(['schedule'])
            ->where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();

        return view('user.bookings.show', compact('booking'));
    }
}
