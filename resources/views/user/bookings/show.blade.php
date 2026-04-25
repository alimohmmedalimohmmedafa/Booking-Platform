@extends('layouts.app')

@section('title', 'Booking Details')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Booking Details #{{ $booking->id }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('my.bookings') }}" class="btn btn-sm btn-outline-secondary">Back to My Bookings</a>
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Booking Information -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Appointment Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Booking ID:</strong> #{{ $booking->id }}</p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-{{ app(\App\Services\AdminBookingService::class)->getStatusBadgeColor($booking->status) }}">
                                    {{ app(\App\Services\AdminBookingService::class)->formatStatusText($booking->status) }}
                                </span>
                            </p>
                            <p><strong>Booked On:</strong> {{ $booking->created_at->format('M d, Y h:i A') }}</p>
                            <p><strong>Last Updated:</strong> {{ $booking->updated_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Date:</strong> {{ $booking->schedule->date->format('l, F d, Y') }}</p>
                            <p><strong>Time:</strong> 
                                {{ $booking->schedule->start_time->format('h:i A') }} - 
                                {{ $booking->schedule->end_time->format('h:i A') }}
                            </p>
                            <p><strong>Duration:</strong> 
                                {{ $booking->schedule->start_time->diffInMinutes($booking->schedule->end_time) }} minutes
                            </p>
                        </div>
                    </div>
                    
                    @if($booking->notes)
                        <div class="mt-3">
                            <p><strong>Notes:</strong></p>
                            <p class="text-muted">{{ $booking->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Status Panel -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Booking Status</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="mb-3">
                            <span class="badge bg-{{ app(\App\Services\AdminBookingService::class)->getStatusBadgeColor($booking->status) }} p-3" style="font-size: 1.2rem;">
                                {{ app(\App\Services\AdminBookingService::class)->formatStatusText($booking->status) }}
                            </span>
                        </div>
                        
                        @if($booking->status === 'pending')
                            <div class="alert alert-warning">
                                <i class="fas fa-clock me-2"></i>
                                <strong>Pending Approval</strong><br>
                                Your appointment is waiting for admin confirmation.
                            </div>
                        @elseif($booking->status === 'confirmed')
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Confirmed</strong><br>
                                Your appointment has been confirmed!
                            </div>
                        @else
                            <div class="alert alert-danger">
                                <i class="fas fa-times-circle me-2"></i>
                                <strong>Rejected</strong><br>
                                Your appointment request was rejected.
                            </div>
                        @endif
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('my.bookings') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to My Bookings
                        </a>
                        @if($booking->status === 'confirmed')
                            <a href="#" class="btn btn-outline-info">
                                <i class="fas fa-calendar-plus me-2"></i>Book Another
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Booking Timeline</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Booking Created</h6>
                                <p class="timeline-text">{{ $booking->created_at->format('M d, Y h:i A') }}</p>
                                <p class="text-muted">You created this booking request.</p>
                            </div>
                        </div>
                        
                        @if($booking->status !== 'pending')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $booking->status === 'confirmed' ? 'success' : 'danger' }}"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Booking {{ ucfirst($booking->status) }}</h6>
                                    <p class="timeline-text">{{ $booking->updated_at->format('M d, Y h:i A') }}</p>
                                    <p class="text-muted">
                                        @if($booking->status === 'confirmed')
                                            Your booking was confirmed by administrator.
                                        @else
                                            Your booking was rejected by administrator.
                                        @endif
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
