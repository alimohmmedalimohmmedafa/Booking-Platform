<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\User\BookingController as UserBookingController;
use App\Http\Controllers\User\NotificationController as UserNotificationController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;




Route::get('/', function () {
    return view('landing');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Registration
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    // Password reset
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Logout route (authenticated users only)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Schedule routes (protected)
Route::middleware('auth')->group(function () {
    // User Dashboard
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        // Get user's appointments with schedule
        $appointments = \App\Models\Booking::with('schedule')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Get upcoming appointments with schedule
        $upcomingAppointments = \App\Models\Booking::with('schedule')
            ->where('user_id', $user->id)
            ->where('status', 'confirmed')
            ->whereHas('schedule', function($query) {
                $query->where('date', '>=', now()->format('Y-m-d'));
            })
            ->orderBy('created_at', 'asc')
            ->get();
        
        return view('dashboard', compact('appointments', 'upcomingAppointments'));
    })->name('dashboard');
    
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');

    // Booking routes
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');
    
    // User booking management
    Route::get('/my-bookings', [UserBookingController::class, 'index'])->name('my.bookings');
    Route::get('/my-bookings/{id}', [UserBookingController::class, 'show'])->name('my.bookings.show');
    
    // User profile management
    Route::get('/profile', [UserProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/picture', [UserProfileController::class, 'removeProfilePicture'])->name('profile.remove-picture');
    Route::post('/profile/preferences', [UserProfileController::class, 'updatePreferences'])->name('profile.preferences');
    
    // User notifications
    Route::get('/notifications', [UserNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [UserNotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [UserNotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/{id}', [UserNotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/api/notifications/unread-count', [UserNotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('/api/notifications/recent', [UserNotificationController::class, 'recent'])->name('notifications.recent');
});

// Admin routes (protected with admin middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin dashboard
    Route::get('/dashboard', [AdminBookingController::class, 'dashboard'])->name('dashboard');
    
    // Admin booking management
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{id}/confirm', [AdminBookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('/bookings/{id}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');
    
    // Admin schedule management
    Route::get('/schedules', [AdminScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/schedules/create', [AdminScheduleController::class, 'create'])->name('schedules.create');
    Route::post('/schedules', [AdminScheduleController::class, 'store'])->name('schedules.store');
    Route::get('/schedules/{id}', [AdminScheduleController::class, 'show'])->name('schedules.show');
    Route::get('/schedules/{id}/edit', [AdminScheduleController::class, 'edit'])->name('schedules.edit');
    Route::put('/schedules/{id}', [AdminScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('/schedules/{id}', [AdminScheduleController::class, 'destroy'])->name('schedules.destroy');
    
    // Admin user management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{id}/bookings', [AdminUserController::class, 'bookings'])->name('users.bookings');
    Route::post('/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::get('/users/export', [AdminUserController::class, 'export'])->name('users.export');
});

