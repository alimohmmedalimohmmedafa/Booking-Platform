@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Booking Details #{{ $booking->id }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">Back to Bookings</a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Booking Information -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Booking Information</h6>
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
                            <p><strong>Created:</strong> {{ $booking->created_at->format('M d, Y h:i A') }}</p>
                            <p><strong>Updated:</strong> {{ $booking->updated_at->format('M d, Y h:i A') }}</p>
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

        <!-- Actions Panel -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    @if($booking->status === 'pending')
                        <div class="d-grid gap-2">
                            <form action="{{ route('admin.bookings.confirm', $booking->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="btn btn-success"
                                        onclick="return confirm('Are you sure you want to confirm this booking?')">
                                    <i class="fas fa-check me-2"></i>Confirm Booking
                                </button>
                            </form>
                            
                            <form action="{{ route('admin.bookings.reject', $booking->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to reject this booking?')">
                                    <i class="fas fa-times me-2"></i>Reject Booking
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            This booking has been {{ $booking->status }} and cannot be modified.
                        </div>
                    @endif
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Bookings
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- User Information -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Name:</strong> {{ $booking->user->name }}</p>
                            <p><strong>Email:</strong> {{ $booking->user->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>User ID:</strong> #{{ $booking->user->id }}</p>
                            <p><strong>Member Since:</strong> {{ $booking->user->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-user me-1"></i>View User Profile
                        </a>
                        <a href="mailto:{{ $booking->user->email }}" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-envelope me-1"></i>Send Email
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Schedule Information -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Schedule Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Schedule ID:</strong> #{{ $booking->schedule->id }}</p>
                            <p><strong>Date:</strong> {{ $booking->schedule->date->format('l, F d, Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Start:</strong> {{ $booking->schedule->start_time->format('h:i A') }}</p>
                            <p><strong>End:</strong> {{ $booking->schedule->end_time->format('h:i A') }}</p>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <p><strong>Status:</strong> 
                            <span class="badge bg-{{ $booking->schedule->status === 'available' ? 'success' : 'secondary' }}">
                                {{ ucfirst($booking->schedule->status) }}
                            </span>
                        </p>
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
                                <p class="text-muted">User {{ $booking->user->name }} created this booking request.</p>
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
                                            Booking was confirmed by administrator.
                                        @else
                                            Booking was rejected by administrator.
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
