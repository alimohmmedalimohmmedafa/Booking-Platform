<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check if user is admin (you can modify this logic based on your admin detection)
        $user = Auth::user();
        
        // Simple admin check - you can customize this
        // Option 1: Check if email contains admin
        // Option 2: Add is_admin column to users table
        // Option 3: Check against a specific admin user ID
        
        if (!$this->isAdmin($user)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }

    /**
     * Check if user is admin.
     * Customize this method based on your admin logic.
     */
    protected function isAdmin($user): bool
    {
        // Option 1: Email-based admin check
        if (str_contains($user->email, 'admin')) {
            return true;
        }

        // Option 2: Check for is_admin column (uncomment if you have this column)
        // return $user->is_admin;

        // Option 3: Check for specific admin user ID
        // return $user->id === 1;

        // Option 4: Check if user is in admin role (if using roles)
        // return $user->hasRole('admin');

        return false;
    }
}
