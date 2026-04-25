@extends('layouts.app')

@section('title', 'Patient Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-gradient-primary text-white rounded-3 p-4 mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="h2 fw-bold mb-2">
                            <i class="fas fa-heartbeat me-2"></i>
                            Welcome back, {{ Auth::user()->name }}!
                        </h1>
                        <p class="mb-0 opacity-90">
                            @php
                                $upcomingCount = $upcomingAppointments->count() ?? 0;
                                $message = $upcomingCount > 0 
                                    ? "You have {$upcomingCount} upcoming " . str_plural('appointment', $upcomingCount)
                                    : "No upcoming appointments. Book one to get started!";
                            @endphp
                            {{ $message }}
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="d-inline-block">
                            <div class="bg-white text-primary rounded-circle p-3 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <span class="fw-bold fs-3">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 shadow-sm stats-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-2">Total Bookings</h6>
                            <h3 class="fw-bold mb-0">{{ $appointments->count() ?? 0 }}</h3>
                            <small class="text-muted">All time appointments</small>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-calendar-alt text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 shadow-sm stats-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-2">Upcoming</h6>
                            <h3 class="fw-bold mb-0">{{ $upcomingAppointments->count() ?? 0 }}</h3>
                            <small class="text-muted">Scheduled appointments</small>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-clock text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 shadow-sm stats-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-muted mb-2">Completed</h6>
                            <h3 class="fw-bold mb-0">
                                @php
                                    $completedCount = $appointments->where('status', 'completed')->count() ?? 0;
                                @endphp
                                {{ $completedCount }}
                            </h3>
                            <small class="text-muted">Past appointments</small>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-check-circle text-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-bolt me-2"></i>
                        Quick Actions
                    </h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('schedules.index') }}" class="btn btn-primary btn-lg w-100 py-3 rounded-3">
                                <i class="fas fa-calendar-plus me-2"></i>
                                Book New Appointment
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('my.bookings') }}" class="btn btn-outline-primary btn-lg w-100 py-3 rounded-3">
                                <i class="fas fa-list me-2"></i>
                                View My Bookings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Next Appointment (IMPORTANT) -->
    @if($upcomingAppointments->count() > 0)
        @php
            $nextAppointment = $upcomingAppointments->first();
        @endphp
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm border-start border-4 border-success">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-calendar-check text-success fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-1">Next Appointment</h5>
                                <p class="text-muted mb-0">Your upcoming appointment details</p>
                            </div>
                            <span class="badge bg-success fs-6">
                                <i class="fas fa-clock me-1"></i>
                                {{ ucfirst($nextAppointment->status) }}
                            </span>
                        </div>
                        
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle p-3 me-3">
                                        <div class="text-center">
                                            <div class="fw-bold text-primary fs-4">
                                                {{ $nextAppointment->schedule->date->format('d') }}
                                            </div>
                                            <div class="small text-muted">
                                                {{ $nextAppointment->schedule->date->format('M') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">
                                            {{ $nextAppointment->schedule->date->format('l') }}
                                        </h6>
                                        <p class="mb-0 text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $nextAppointment->schedule->start_time->format('g:i A') }} - {{ $nextAppointment->schedule->end_time->format('g:i A') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="{{ route('my.bookings.show', $nextAppointment->id) }}" 
                                   class="btn btn-success btn-lg">
                                    <i class="fas fa-eye me-1"></i>
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Recent Activity / Empty State -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-history me-2"></i>
                        Recent Activity
                    </h5>
                    
                    @if($appointments->count() > 0)
                        <div class="row">
                            @foreach($appointments->take(3) as $appointment)
                                <div class="col-md-4 mb-3">
                                    <div class="card border-0 bg-light h-100">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="bg-white rounded-circle p-2 me-2">
                                                    <i class="fas fa-calendar text-primary fs-5"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0 fw-bold">
                                                        {{ $appointment->schedule->date->format('M d, Y') }}
                                                    </h6>
                                                    <small class="text-muted">
                                                        {{ $appointment->schedule->start_time->format('g:i A') }}
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-{{ $appointment->status === 'confirmed' ? 'success' : ($appointment->status === 'rejected' ? 'danger' : 'warning') }} bg-opacity-10 text-{{ $appointment->status === 'confirmed' ? 'success' : ($appointment->status === 'rejected' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($appointment->status) }}
                                                </span>
                                                <small class="text-muted">
                                                    {{ $appointment->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        @if($appointments->count() > 3)
                            <div class="text-center mt-3">
                                <a href="{{ route('my.bookings') }}" class="btn btn-outline-primary">
                                    View All Bookings
                                    <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        @endif
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-calendar-times fa-5x text-muted"></i>
                            </div>
                            <h4 class="text-muted mb-3">No Appointments Yet</h4>
                            <p class="text-muted mb-4">
                                You haven't booked any appointments yet. Take the first step towards better healthcare!
                            </p>
                            <a href="{{ route('schedules.index') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-calendar-plus me-2"></i>
                                Book Your First Appointment
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%) !important;
}

.stats-card {
    transition: all 0.3s ease;
    border-radius: 15px;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.border-start.border-4 {
    border-left-width: 4px !important;
}

.rounded-circle {
    border-radius: 50% !important;
}

.card {
    border-radius: 15px;
}

.btn-lg {
    border-radius: 12px;
    font-weight: 600;
}

@media (max-width: 768px) {
    .stats-card .card-body {
        padding: 1.5rem !important;
    }
    
    .btn-lg {
        padding: 1rem 1.5rem;
        font-size: 1rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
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

    document.querySelectorAll('.stats-card, .card').forEach(card => {
        observer.observe(card);
    });
});
</script>
@endpush
