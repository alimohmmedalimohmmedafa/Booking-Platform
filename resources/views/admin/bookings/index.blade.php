@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manage Bookings</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
            </div>
        </div>
    </div>

    <!-- Status Filter -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Filter by Status</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.bookings.index') }}">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <select name="status" class="form-select" id="statusFilter">
                                    <option value="">All Status</option>
                                    @foreach($validStatuses as $validStatus)
                                        <option value="{{ $validStatus }}" 
                                                {{ $status === $validStatus ? 'selected' : '' }}>
                                            {{ ucfirst($validStatus) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Clear</a>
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
                            ({{ ucfirst($status) }})
                        @endif
                    </h6>
                    <span class="text-muted">Total: {{ $bookings->total() }}</span>
                </div>
                <div class="card-body">
                    @if($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                        <tr>
                                            <td>{{ $booking->id }}</td>
                                            <td>{{ $booking->user->name }}</td>
                                            <td>{{ $booking->user->email }}</td>
                                            <td>{{ $booking->schedule->date->format('M d, Y') }}</td>
                                            <td>
                                                {{ $booking->schedule->start_time->format('h:i A') }} - 
                                                {{ $booking->schedule->end_time->format('h:i A') }}
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ app(\App\Services\AdminBookingService::class)->getStatusBadgeColor($booking->status) }}">
                                                    {{ app(\App\Services\AdminBookingService::class)->formatStatusText($booking->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $booking->created_at->format('M d, Y h:i A') }}</td>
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
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-success" 
                                                                    title="Confirm Booking"
                                                                    onclick="return confirm('Are you sure you want to confirm this booking?')">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                        
                                                        <form action="{{ route('admin.bookings.reject', $booking->id) }}" 
                                                              method="POST" style="display: inline;">
                                                            @csrf
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-danger" 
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
                                Showing {{ $bookings->firstItem() }} to {{ $bookings->lastItem() }} of {{ $bookings->total() }} entries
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
                                    No bookings with status "{{ ucfirst($status) }}" found.
                                @else
                                    No bookings have been created yet.
                                @endif
                            </p>
                            @if($status)
                                <a href="{{ route('admin.bookings.index') }}" class="btn btn-primary">Show All Bookings</a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-submit form on status change
    document.getElementById('statusFilter')?.addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endsection
