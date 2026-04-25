@extends('layouts.app')

@section('title', 'Schedule Details')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Schedule Details #{{ $schedule->id }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-sm btn-outline-secondary">Back to Schedules</a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Schedule Information -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Schedule Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Schedule ID:</strong> #{{ $schedule->id }}</p>
                            <p><strong>Date:</strong> {{ $schedule->date->format('l, F d, Y') }}</p>
                            <p><strong>Start Time:</strong> {{ $schedule->start_time->format('h:i A') }}</p>
                            <p><strong>End Time:</strong> {{ $schedule->end_time->format('h:i A') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Duration:</strong> {{ $schedule->start_time->diffInMinutes($schedule->end_time) }} minutes</p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-{{ app(\App\Services\ScheduleService::class)->getStatusBadgeColor($schedule->status) }}">
                                    {{ app(\App\Services\ScheduleService::class)->formatStatusText($schedule->status) }}
                                </span>
                            </p>
                            <p><strong>Created:</strong> {{ $schedule->created_at->format('M d, Y h:i A') }}</p>
                            <p><strong>Updated:</strong> {{ $schedule->updated_at->format('M d, Y h:i A') }}</p>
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
                    @if($schedule->status === 'available')
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.schedules.edit', $schedule->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit Schedule
                            </a>
                            
                            <form action="{{ route('admin.schedules.destroy', $schedule->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100"
                                        onclick="return confirm('Are you sure you want to delete this schedule?')">
                                    <i class="fas fa-trash me-2"></i>Delete Schedule
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Booked Schedule</strong><br>
                            This schedule is booked and cannot be modified.
                        </div>
                    @endif
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Schedules
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Information -->
    @if($schedule->booking)
        <div class="row">
            <div class="col-lg-12 mb-4">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">
                            <i class="fas fa-calendar-check me-2"></i>Booking Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Booking Details</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>Booking ID:</strong></td>
                                        <td>
                                            <a href="{{ route('admin.bookings.show', $schedule->booking->id) }}" 
                                               class="text-decoration-none">
                                                #{{ $schedule->booking->id }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Booking Status:</strong></td>
                                        <td>
                                            <span class="badge bg-{{ app(\App\Services\AdminBookingService::class)->getStatusBadgeColor($schedule->booking->status) }}">
                                                {{ app(\App\Services\AdminBookingService::class)->formatStatusText($schedule->booking->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Booked On:</strong></td>
                                        <td>{{ $schedule->booking->created_at->format('M d, Y h:i A') }}</td>
                                    </tr>
                                    @if($schedule->booking->notes)
                                        <tr>
                                            <td><strong>Notes:</strong></td>
                                            <td>{{ $schedule->booking->notes }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6>User Information</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>Name:</strong></td>
                                        <td>{{ $schedule->booking->user->name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>{{ $schedule->booking->user->email }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Phone:</strong></td>
                                        <td>{{ $schedule->booking->user->phone }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Member Since:</strong></td>
                                        <td>{{ $schedule->booking->user->created_at->format('M d, Y') }}</td>
                                    </tr>
                                </table>
                                
                                <div class="mt-3">
                                    <a href="{{ route('admin.bookings.show', $schedule->booking->id) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye me-1"></i>View Full Booking
                                    </a>
                                    <a href="mailto:{{ $schedule->booking->user->email }}" 
                                       class="btn btn-sm btn-outline-info ms-2">
                                        <i class="fas fa-envelope me-1"></i>Contact User
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-lg-12 mb-4">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-warning">
                            <i class="fas fa-calendar-times me-2"></i>No Booking
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            This schedule is currently available and has not been booked by any user.
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Schedule Availability</h6>
                                <ul>
                                    <li>Status: Available for booking</li>
                                    <li>Users can book this schedule</li>
                                    <li>Can be edited or deleted by admin</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Quick Actions</h6>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.schedules.edit', $schedule->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit me-1"></i>Edit Schedule
                                    </a>
                                    <form action="{{ route('admin.schedules.destroy', $schedule->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm w-100"
                                                onclick="return confirm('Are you sure you want to delete this schedule?')">
                                            <i class="fas fa-trash me-1"></i>Delete Schedule
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Timeline -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Schedule Timeline</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Schedule Created</h6>
                                <p class="timeline-text">{{ $schedule->created_at->format('M d, Y h:i A') }}</p>
                                <p class="text-muted">Schedule was created by administrator.</p>
                            </div>
                        </div>
                        
                        @if($schedule->updated_at->gt($schedule->created_at))
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Schedule Updated</h6>
                                    <p class="timeline-text">{{ $schedule->updated_at->format('M d, Y h:i A') }}</p>
                                    <p class="text-muted">Schedule details were modified.</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($schedule->booking)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Schedule Booked</h6>
                                    <p class="timeline-text">{{ $schedule->booking->created_at->format('M d, Y h:i A') }}</p>
                                    <p class="text-muted">
                                        Schedule was booked by {{ $schedule->booking->user->name }}.
                                        Booking status: {{ app(\App\Services\AdminBookingService::class)->formatStatusText($schedule->booking->status) }}
                                    </p>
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
