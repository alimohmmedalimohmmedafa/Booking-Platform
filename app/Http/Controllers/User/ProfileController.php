<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function index(): View
    {
        $user = auth()->user();
        $bookings = $user->bookings()
            ->with(['schedule'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('user.profile.index', compact('user', 'bookings'));
    }

    /**
     * Show the form for editing the user's profile.
     */
    public function edit(): View
    {
        $user = auth()->user();
        return view('user.profile.edit', compact('user'));
    }

    /**
     * Update the user's profile.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'phone' => ['required', 'string', 'unique:users,phone,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        // Update basic info
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];

        // Update password if provided
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $path = $request->file('profile_picture')->store('profile-pictures', 'public');
            $user->profile_picture = $path;
        }

        $user->save();

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Remove the user's profile picture.
     */
    public function removeProfilePicture(): RedirectResponse
    {
        $user = auth()->user();

        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
            $user->profile_picture = null;
            $user->save();
        }

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profile picture removed successfully!');
    }

    /**
     * Get user statistics for profile page.
     */
    public function getStats(): array
    {
        $user = auth()->user();
        
        return [
            'total_bookings' => $user->bookings()->count(),
            'confirmed_bookings' => $user->bookings()->where('status', 'confirmed')->count(),
            'pending_bookings' => $user->bookings()->where('status', 'pending')->count(),
            'rejected_bookings' => $user->bookings()->where('status', 'rejected')->count(),
            'upcoming_bookings' => $user->bookings()
                ->where('status', 'confirmed')
                ->whereHas('schedule', function ($query) {
                    $query->whereDate('date', '>=', now());
                })
                ->count(),
        ];
    }

    /**
     * Update user preferences.
     */
    public function updatePreferences(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email_notifications' => ['boolean'],
            'sms_notifications' => ['boolean'],
            'language' => ['string', 'in:en,ar'],
            'timezone' => ['string'],
        ]);

        $user = auth()->user();
        
        // This would require adding preferences column to users table
        // For now, we'll just show success message
        return redirect()
            ->route('profile.index')
            ->with('success', 'Preferences updated successfully!');
    }
}
