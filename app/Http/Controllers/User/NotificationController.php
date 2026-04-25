<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Display all notifications for the authenticated user.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        
        // Get notifications with pagination
        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Get unread count
        $unreadCount = $user->unreadNotifications()->count();

        return view('user.notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead(string $id): RedirectResponse
    {
        $user = auth()->user();
        $notification = $user->notifications()->findOrFail($id);
        
        $notification->markAsRead();

        // If it's a booking notification, redirect to booking details
        if ($notification->type === 'App\Notifications\BookingStatusNotification') {
            $bookingId = $notification->data['booking_id'] ?? null;
            if ($bookingId) {
                return redirect()
                    ->route('my.bookings.show', $bookingId)
                    ->with('success', 'Notification marked as read.');
            }
        }

        return redirect()
            ->back()
            ->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(): RedirectResponse
    {
        $user = auth()->user();
        $user->unreadNotifications->markAsRead();

        return redirect()
            ->back()
            ->with('success', 'All notifications marked as read.');
    }

    /**
     * Delete a specific notification.
     */
    public function destroy(string $id): RedirectResponse
    {
        $user = auth()->user();
        $notification = $user->notifications()->findOrFail($id);
        
        $notification->delete();

        return redirect()
            ->back()
            ->with('success', 'Notification deleted.');
    }

    /**
     * Get unread notifications count for API/ajax usage.
     */
    public function unreadCount(): \Illuminate\Http\JsonResponse
    {
        $count = auth()->user()->unreadNotifications()->count();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Get recent notifications for dropdown.
     */
    public function recent(): \Illuminate\Http\JsonResponse
    {
        $notifications = auth()->user()
            ->notifications()
            ->with('notifiable')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'message' => $notification->data['message'] ?? 'New notification',
                    'status' => $notification->data['status'] ?? null,
                    'booking_id' => $notification->data['booking_id'] ?? null,
                    'created_at' => $notification->created_at->diffForHumans(),
                    'read_at' => $notification->read_at?->diffForHumans(),
                    'is_read' => $notification->read() ? true : false,
                    'icon' => $this->getNotificationIcon($notification),
                    'color' => $this->getNotificationColor($notification),
                ];
            });

        return response()->json(['notifications' => $notifications]);
    }

    /**
     * Get notification icon based on type.
     */
    private function getNotificationIcon($notification): string
    {
        if ($notification->type === 'App\Notifications\BookingStatusNotification') {
            $status = $notification->data['status'] ?? '';
            return $status === 'confirmed' ? 'fas fa-check-circle' : 'fas fa-times-circle';
        }

        return 'fas fa-bell';
    }

    /**
     * Get notification color based on type.
     */
    private function getNotificationColor($notification): string
    {
        if ($notification->type === 'App\Notifications\BookingStatusNotification') {
            $status = $notification->data['status'] ?? '';
            return $status === 'confirmed' ? 'success' : 'danger';
        }

        return 'info';
    }
}
