@extends('layouts.app')

@section('title', 'User Bookings')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">
            <a href="{{ route('admin.users.show', $user->id) }}" class="text-decoration-none me-2">
                <i class="fas fa-arrow-left"></i>
            </a>
            {{ $user->name }}'s Bookings
        </h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-outline-secondary">Back to User</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">All Users</a>
            </div>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar-md bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <h5 class="mb-1">{{ $user->name }}</h5>
                            <p class="text-muted mb-0">
                                {{ $user->email }} • {{ $user->phone }}
                                <span class="badge bg-{{ app(\App\Services\UserService::class)->getRoleBadgeColor($user->role) }} ms-2">
                                    {{ app(\App\Services\UserService::class)->formatRoleText($user->role) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Filter Bookings</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.users.bookings', $user->id) }}">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" class="form-select" id="statusFilter">
                                    <option value="">All Status</option>
                                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>
                                        Confirmed
                                    </option>
                                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>
                                        Rejected
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <a href="{{ route('admin.users.bookings', $user->id) }}" class="btn btn-secondary">Clear</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        All Bookings
                        @if($status)
                            (Filtered: {{ ucfirst($status) }})
                        @endif
                    </h6>
                    <span class="text-muted">Total: {{ $bookings->total() }}</span>
                </div>
                <div class="card-body">
                    @if($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                        <tr>
                                            <td>#{{ $booking->id }}</td>
                                            <td>{{ $booking->schedule->date->format('M d, Y') }}</td>
                                            <td>{{ $booking->schedule->start_time->format('h:i A') }} - {{ $booking->schedule->end_time->format('h:i A') }}</td>
                                            <td>{{ $booking->schedule->start_time->diffInMinutes($booking->schedule->end_time) }} min</td>
                                            <td>
                                                <span class="badge bg-{{ app(\App\Services\AdminBookingService::class)->getStatusBadgeColor($booking->status) }}">
                                                    {{ app(\App\Services\AdminBookingService::class)->formatStatusText($booking->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $booking->created_at->format('M d, Y') }} ({{ $booking->created_at->diffForHumans() }})</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" 
                                                       class="btn btn-sm btn-info" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    
                                                    @if($booking->status === 'pending')
                                                        <form action="{{ route('admin.bookings.confirm', $booking->id) }}" 
                                                              method="POST" style="display: inline;">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success" 
                                                                    title="Confirm Booking"
                                                                    onclick="return confirm('Are you sure you want to confirm this booking?')">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                        
                                                        <form action="{{ route('admin.bookings.reject', $booking->id) }}" 
                                                              method="POST" style="display: inline;">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                                    title="Reject Booking"
                                                                    onclick="return confirm('Are you sure you want to reject this booking?')">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                Showing {{ $bookings->firstItem() }} to {{ $bookings->lastItem() }} of {{ $bookings->total() }} bookings
                            </div>
                            <div>
                                {{ $bookings->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No bookings found</h5>
                            <p class="text-muted">
                                @if($status)
                                    No bookings found with status "{{ $status }}".
                                @else
                                    This user hasn't made any bookings yet.
                                @endif
                            </p>
                            @if($status)
                                <a href="{{ route('admin.users.bookings', $user->id) }}" class="btn btn-primary">Show All Bookings</a>
                            @else
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-primary">
                                    <i class="fas fa-arrow-left me-1"></i>Back to User Profile
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-md {
    width: 50px;
    height: 50px;
    font-size: 20px;
    font-weight: bold;
}

.btn-group .btn {
    border-radius: 0.25rem;
}

.btn-group .btn:first-child {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}

.btn-group .btn:last-child {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}

.btn-group .btn:not(:first-child):not(:last-child) {
    border-radius: 0;
}
</style>

<script>
// Auto-submit form on status change
document.getElementById('statusFilter')?.addEventListener('change', function() {
    this.form.submit();
});
</script>
@endsection
