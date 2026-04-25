@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">
                <i class="fas fa-calendar-check me-2"></i>
                My Bookings
            </h1>
            <p class="text-muted mb-0">Manage your appointment bookings</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Dashboard
            </a>
            <a href="{{ route('schedules.index') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Book New
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Total Bookings</h6>
                            <h3 class="mb-0">{{ $bookings->total() }}</h3>
                        </div>
                        <div class="fs-1 opacity-50">
                            <i class="fas fa-calendar"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Pending</h6>
                            <h3 class="mb-0">{{ $bookings->where('status', 'pending')->count() }}</h3>
                        </div>
                        <div class="fs-1 opacity-50">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Confirmed</h6>
                            <h3 class="mb-0">{{ $bookings->where('status', 'confirmed')->count() }}</h3>
                        </div>
                        <div class="fs-1 opacity-50">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-0">Rejected</h6>
                            <h3 class="mb-0">{{ $bookings->where('status', 'rejected')->count() }}</h3>
                        </div>
                        <div class="fs-1 opacity-50">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings Cards -->
    @if($bookings->count() > 0)
        <div class="row">
            @foreach($bookings as $booking)
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card border-0 shadow-sm booking-card h-100">
                        <div class="card-body p-4">
                            <!-- Card Header -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge bg-light text-dark mb-2">
                                        #{{ $booking->id }}
                                    </span>
                                    <h6 class="mb-0 text-muted small">
                                        Booked {{ $booking->created_at->diffForHumans() }}
                                    </h6>
                                </div>
                                <div class="text-end">
                                    @php
                                        $statusColor = match($booking->status) {
                                            'pending' => 'warning',
                                            'confirmed' => 'success',
                                            'rejected' => 'danger',
                                            default => 'secondary'
                                        };
                                        $statusIcon = match($booking->status) {
                                            'pending' => 'clock',
                                            'confirmed' => 'check-circle',
                                            'rejected' => 'times-circle',
                                            default => 'question-circle'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusColor }} fs-6">
                                        <i class="fas fa-{{ $statusIcon }} me-1"></i>
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Date & Time -->
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-light rounded-circle p-3 me-3">
                                    <div class="text-center">
                                        <div class="fw-bold text-primary fs-4">
                                            {{ $booking->schedule->date->format('d') }}
                                        </div>
                                        <div class="small text-muted">
                                            {{ $booking->schedule->date->format('M') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="mb-1 fw-bold">
                                        {{ $booking->schedule->date->format('l') }}
                                    </h5>
                                    <p class="mb-0 text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $booking->schedule->start_time->format('g:i A') }} - 
                                        {{ $booking->schedule->end_time->format('g:i A') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="small text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $booking->schedule->date->format('M j, Y') }}
                                </div>
                                <div class="btn-group">
                                    <a href="{{ route('my.bookings.show', $booking->id) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="View Details">
                                        <i class="fas fa-eye me-1"></i>View
                                    </a>
                                    
                                    @if($booking->status === 'pending')
                                        <button class="btn btn-sm btn-outline-warning" 
                                                title="Cancel Booking"
                                                onclick="confirmCancel({{ $booking->id }})">
                                            <i class="fas fa-times me-1"></i>Cancel
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted">
                Showing {{ $bookings->firstItem() }} to {{ $bookings->lastItem() }} of {{ $bookings->total() }} bookings
            </div>
            <div>
                {{ $bookings->links() }}
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-calendar-times fa-5x text-muted"></i>
            </div>
            <h3 class="text-muted mb-3">No Bookings Yet</h3>
            <p class="text-muted mb-4">You haven't made any appointments. Book your first appointment to get started!</p>
            <a href="{{ route('schedules.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-calendar-plus me-2"></i>
                Book Your First Appointment
            </a>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.booking-card {
    transition: all 0.3s ease;
    border-radius: 15px;
}

.booking-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.booking-card .badge {
    font-weight: 500;
    border-radius: 8px;
    padding: 0.5em 0.75em;
}

.bg-light {
    background-color: #f8f9fa !important;
}

.rounded-circle {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stats-card {
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

@media (max-width: 768px) {
    .booking-card .card-body {
        padding: 1.5rem !important;
    }
    
    .rounded-circle {
        width: 50px;
        height: 50px;
    }
    
    .booking-card .fs-4 {
        font-size: 1.25rem !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
function confirmCancel(bookingId) {
    if (confirm('Are you sure you want to cancel this booking?')) {
        // Add loading state
        event.target.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Canceling...';
        event.target.disabled = true;
        
        // Submit cancel request (you'll need to implement this route)
        window.location.href = `/my-bookings/${bookingId}/cancel`;
    }
}

// Add smooth scroll behavior
document.addEventListener('DOMContentLoaded', function() {
    // Add animation to cards on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '0';
                entry.target.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    entry.target.style.transition = 'all 0.5s ease';
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, 100);
            }
        });
    });

    document.querySelectorAll('.booking-card').forEach(card => {
        observer.observe(card);
    });
});
</script>
@endpush
