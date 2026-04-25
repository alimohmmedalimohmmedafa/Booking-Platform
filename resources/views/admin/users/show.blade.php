@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">User Details #{{ $user->id }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Back to Users</a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- User Information -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ $user->name }}</h5>
                                    <span class="badge bg-{{ app(\App\Services\UserService::class)->getRoleBadgeColor($user->role) }}">
                                        {{ app(\App\Services\UserService::class)->formatRoleText($user->role) }}
                                    </span>
                                </div>
                            </div>
                            
                            <p><strong>User ID:</strong> #{{ $user->id }}</p>
                            <p><strong>Email:</strong> 
                                <a href="mailto:{{ $user->email }}" class="text-decoration-none">
                                    {{ $user->email }}
                                </a>
                            </p>
                            <p><strong>Phone:</strong> 
                                <a href="tel:{{ $user->phone }}" class="text-decoration-none">
                                    {{ $user->phone }}
                                </a>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Member Since:</strong> {{ $user->created_at->format('M d, Y') }}</p>
                            <p><strong>Last Updated:</strong> {{ $user->updated_at->format('M d, Y h:i A') }}</p>
                            <p><strong>Total Bookings:</strong> {{ $activitySummary['total_bookings'] }}</p>
                            <p><strong>Account Status:</strong> 
                                <span class="badge bg-success">Active</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Panel -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit User
                        </a>
                        
                        <a href="{{ route('admin.users.bookings', $user->id) }}" class="btn btn-info">
                            <i class="fas fa-list me-2"></i>View Bookings
                        </a>
                        
                        @if($canDelete)
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100"
                                        onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                    <i class="fas fa-trash me-2"></i>Delete User
                                </button>
                            </form>
                        @else
                            <button class="btn btn-danger w-100" disabled>
                                <i class="fas fa-trash me-2"></i>Cannot Delete User
                            </button>
                        @endif
                    </div>
                    
                    @if(!$canDelete)
                        <div class="alert alert-warning mt-3">
                            <small>
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                @if($user->email === 'admin@example.com')
                                    Cannot delete main admin account.
                                @else
                                    User has active bookings.
                                @endif
                            </small>
                        </div>
                    @endif
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Users
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Statistics -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Activity Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Bookings</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activitySummary['total_bookings'] }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Confirmed</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activitySummary['confirmed_bookings'] }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activitySummary['pending_bookings'] }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-left-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Rejected</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activitySummary['rejected_bookings'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Bookings</h6>
                    <a href="{{ route('admin.users.bookings', $user->id) }}" class="btn btn-sm btn-outline-primary">
                        View All Bookings
                    </a>
                </div>
                <div class="card-body">
                    @if($user->bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->bookings->take(5) as $booking)
                                        <tr>
                                            <td>#{{ $booking->id }}</td>
                                            <td>{{ $booking->schedule->date->format('M d, Y') }}</td>
                                            <td>{{ $booking->schedule->start_time->format('h:i A') }}</td>
                                            <td>
                                                <span class="badge bg-{{ app(\App\Services\AdminBookingService::class)->getStatusBadgeColor($booking->status) }}">
                                                    {{ app(\App\Services\AdminBookingService::class)->formatStatusText($booking->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $booking->created_at->diffForHumans() }}</td>
                                            <td>
                                                <a href="{{ route('admin.bookings.show', $booking->id) }}" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-2x text-muted mb-2"></i>
                            <h6 class="text-muted">No bookings yet</h6>
                            <p class="text-muted">This user hasn't made any bookings.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">User Timeline</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Account Created</h6>
                                <p class="timeline-text">{{ $user->created_at->format('M d, Y h:i A') }}</p>
                                <p class="text-muted">User account was created with role: {{ app(\App\Services\UserService::class)->formatRoleText($user->role) }}</p>
                            </div>
                        </div>
                        
                        @if($user->updated_at->gt($user->created_at))
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Profile Updated</h6>
                                    <p class="timeline-text">{{ $user->updated_at->format('M d, Y h:i A') }}</p>
                                    <p class="text-muted">User profile information was last updated.</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($activitySummary['last_booking'])
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Last Booking</h6>
                                    <p class="timeline-text">{{ $activitySummary['last_booking']->created_at->format('M d, Y h:i A') }}</p>
                                    <p class="text-muted">
                                        Last booking: #{{ $activitySummary['last_booking']->id }} 
                                        ({{ app(\App\Services\AdminBookingService::class)->formatStatusText($activitySummary['last_booking']->status) }})
                                    </p>
                                </div>
                            </div>
                        @endif
                        
                        @if($activitySummary['next_booking'])
                            <div class="timeline-item">
                                <div class="timeline-marker bg-warning"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Next Appointment</h6>
                                    <p class="timeline-text">{{ $activitySummary['next_booking']->schedule->date->format('M d, Y') }} at {{ $activitySummary['next_booking']->schedule->start_time->format('h:i A') }}</p>
                                    <p class="text-muted">Upcoming confirmed appointment scheduled.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-lg {
    width: 80px;
    height: 80px;
    font-size: 32px;
    font-weight: bold;
}

.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e3e6f0;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -23px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content {
    background: #f8f9fc;
    padding: 15px;
    border-radius: 5px;
    border-left: 3px solid #4e73df;
}

.timeline-title {
    margin: 0 0 5px 0;
    color: #5a5c69;
    font-size: 14px;
    font-weight: 600;
}

.timeline-text {
    margin: 0 0 5px 0;
    color: #858796;
    font-size: 12px;
}
</style>
@endsection
