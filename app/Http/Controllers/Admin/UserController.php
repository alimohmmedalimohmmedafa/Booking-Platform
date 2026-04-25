<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    /**
     * Display all users with filters.
     */
    public function index(Request $request): View
    {
        $role = $request->get('role');
        $search = $request->get('search');
        $users = $this->userService->getAllUsers($role, $search);
        $validRoles = $this->userService->getValidRoles();

        return view('admin.users.index', compact('users', 'role', 'search', 'validRoles'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        $validRoles = $this->userService->getValidRoles();
        return view('admin.users.create', compact('validRoles'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'unique:users,email'],
                'phone' => ['required', 'string', 'unique:users,phone'],
                'password' => ['required', 'string', 'min:8'],
                'role' => ['required', 'in:patient,admin'],
            ]);

            $user = $this->userService->createUser($validated);

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User created successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(int $id): View
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            abort(404, 'User not found');
        }

        $validRoles = $this->userService->getValidRoles();
        return view('admin.users.edit', compact('user', 'validRoles'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email'],
                'phone' => ['required', 'string'],
                'password' => ['nullable', 'string', 'min:8'],
                'role' => ['required', 'in:patient,admin'],
            ]);

            $user = $this->userService->updateUser($id, $validated);

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified user.
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->userService->deleteUser($id);

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show user details and activity.
     */
    public function show(int $id): View
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            abort(404, 'User not found');
        }

        $activitySummary = $this->userService->getUserActivitySummary($user);
        $canDelete = $this->userService->canDeleteUser($user);

        return view('admin.users.show', compact('user', 'activitySummary', 'canDelete'));
    }

    /**
     * Show user booking history.
     */
    public function bookings(Request $request, int $id): View
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            abort(404, 'User not found');
        }

        $status = $request->get('status');
        $bookings = $this->userService->getUserBookingHistory($id, $status);

        return view('admin.users.bookings', compact('user', 'bookings', 'status'));
    }

    /**
     * Toggle user status (active/inactive) - bonus feature.
     */
    public function toggleStatus(int $id): RedirectResponse
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            abort(404, 'User not found');
        }

        // Prevent deactivating the main admin
        if ($user->email === 'admin@example.com') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Cannot deactivate the main admin account.');
        }

        // This would require adding an 'is_active' column to users table
        // For now, we'll just show a message
        return redirect()
            ->route('admin.users.index')
            ->with('info', 'User status toggle feature requires database schema update.');
    }

    /**
     * Export users to CSV - bonus feature.
     */
    public function export(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $role = $request->get('role');
        $search = $request->get('search');
        $users = $this->userService->getAllUsers($role, $search, 10000); // Get all for export

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($users) {
            $file = fopen('php://output', 'w');
            
            // CSV header
            fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Role', 'Total Bookings', 'Created At']);
            
            // CSV data
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->phone,
                    $user->role,
                    $user->bookings_count ?? 0,
                    $user->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
