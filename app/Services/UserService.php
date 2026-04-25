<?php

namespace App\Services;

use App\Models\User;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserService
{
    /**
     * Get all users with relationships and pagination.
     */
    public function getAllUsers(?string $role = null, ?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = User::with(['bookings', 'bookings.schedule']);

        // Filter by role
        if ($role && in_array($role, $this->getValidRoles())) {
            $query->where('role', $role);
        }

        // Search by name, email, or phone
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Create a new user with validation.
     */
    public function createUser(array $data): User
    {
        // Validate business rules
        $this->validateUserData($data);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'] ?? 'patient',
        ]);

        return $user->fresh(['bookings', 'bookings.schedule']);
    }

    /**
     * Update an existing user.
     */
    public function updateUser(int $id, array $data): User
    {
        $user = User::findOrFail($id);

        // Validate business rules
        $this->validateUserData($data, $user);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => $data['role'] ?? $user->role,
        ];

        // Update password if provided
        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        return $user->fresh(['bookings', 'bookings.schedule']);
    }

    /**
     * Delete a user safely.
     */
    public function deleteUser(int $id): bool
    {
        $user = User::findOrFail($id);

        // Check if user has active bookings
        $activeBookings = $user->bookings()
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
            ->count();

        if ($activeBookings > 0) {
            throw new \Exception('Cannot delete user with active bookings');
        }

        return $user->delete();
    }

    /**
     * Get user by ID with relationships.
     */
    public function getUserById(int $id): ?User
    {
        return User::with(['bookings', 'bookings.schedule'])->find($id);
    }

    /**
     * Get user statistics for admin dashboard.
     */
    public function getUserStats(): array
    {
        return [
            'total' => User::count(),
            'patients' => User::where('role', 'patient')->count(),
            'doctors' => User::where('role', 'doctor')->count(),
            'receptionists' => User::where('role', 'receptionist')->count(),
            'new_this_month' => User::whereMonth('created_at', Carbon::now()->month)
                                   ->whereYear('created_at', Carbon::now()->year)
                                   ->count(),
            'active_today' => User::whereHas('bookings', function ($query) {
                $query->whereDate('created_at', today());
            })->count(),
        ];
    }

    /**
     * Get recent users for admin dashboard.
     */
    public function getRecentUsers(int $limit = 5): Collection
    {
        return User::withCount(['bookings'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get users with most bookings.
     */
    public function getUsersWithMostBookings(int $limit = 10): Collection
    {
        return User::withCount(['bookings'])
            ->orderBy('bookings_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get user booking history.
     */
    public function getUserBookingHistory(int $userId, ?string $status = null, int $perPage = 10): LengthAwarePaginator
    {
        $user = User::findOrFail($userId);
        
        $query = $user->bookings()->with(['schedule']);

        if ($status && in_array($status, ['pending', 'confirmed', 'rejected'])) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Validate user data.
     */
    protected function validateUserData(array $data, ?User $user = null): void
    {
        // Check if email is unique
        $emailQuery = User::where('email', $data['email']);
        if ($user) {
            $emailQuery->where('id', '!=', $user->id);
        }
        
        if ($emailQuery->exists()) {
            throw new \Exception('Email already exists');
        }

        // Check if phone is unique
        $phoneQuery = User::where('phone', $data['phone']);
        if ($user) {
            $phoneQuery->where('id', '!=', $user->id);
        }
        
        if ($phoneQuery->exists()) {
            throw new \Exception('Phone number already exists');
        }

        // Validate email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Invalid email format');
        }

        // Validate phone format (basic validation)
        if (!preg_match('/^[0-9+\-\s()]+$/', $data['phone'])) {
            throw new \Exception('Invalid phone number format');
        }

        // Validate password if provided
        if (!empty($data['password'])) {
            if (strlen($data['password']) < 8) {
                throw new \Exception('Password must be at least 8 characters long');
            }
        }

        // Validate role
        if (isset($data['role']) && !in_array($data['role'], $this->getValidRoles())) {
            throw new \Exception('Invalid user role');
        }
    }

    /**
     * Get valid user roles.
     */
    public function getValidRoles(): array
    {
        return ['patient', 'admin'];
    }

    /**
     * Get role badge color for Bootstrap.
     */
    public function getRoleBadgeColor(string $role): string
    {
        return match($role) {
            'patient' => 'primary',
            'admin' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Format role text for display.
     */
    public function formatRoleText(string $role): string
    {
        return match($role) {
            'patient' => 'Patient',
            'admin' => 'Admin',
            default => 'Unknown',
        };
    }

    /**
     * Check if user can be deleted.
     */
    public function canDeleteUser(User $user): bool
    {
        // Don't allow deleting the last admin
        if ($user->email === 'admin@example.com') {
            return false;
        }

        // Don't allow deleting users with active bookings
        $activeBookings = $user->bookings()
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
            ->count();

        return $activeBookings === 0;
    }

    /**
     * Get user activity summary.
     */
    public function getUserActivitySummary(User $user): array
    {
        $bookings = $user->bookings();
        
        return [
            'total_bookings' => $bookings->count(),
            'pending_bookings' => $bookings->where('status', Booking::STATUS_PENDING)->count(),
            'confirmed_bookings' => $bookings->where('status', Booking::STATUS_CONFIRMED)->count(),
            'rejected_bookings' => $bookings->where('status', Booking::STATUS_REJECTED)->count(),
            'last_booking' => $bookings->latest()->first(),
            'next_booking' => $bookings->where('status', Booking::STATUS_CONFIRMED)
                                   ->whereHas('schedule', function ($query) {
                                       $query->whereDate('date', '>=', today());
                                   })
                                   ->with('schedule')
                                   ->orderBy('created_at')
                                   ->first(),
        ];
    }
}
