@extends('layouts.patient')

@section('title', __('patient.nav.dashboard'))

@section('content')
<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-1">{{ __('patient.welcome.title') }}, {{ auth()->user()->name }}!</h1>
                        <p class="mb-0 opacity-75">{{ __('patient.welcome.subtitle') }}</p>
                        <small class="opacity-75">
                            {{ __('patient.welcome.last_login') }}: {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : __('patient.time.now') }}
                        </small>
                    </div>
                    <div class="text-center">
                        @if(auth()->user()->profile_picture)
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                                 alt="Profile" 
                                 class="rounded-circle"
                                 style="width: 80px; height: 80px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-white text-primary d-inline-flex align-items-center justify-content-center"
                                 style="width: 80px; height: 80px; font-size: 2rem;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">{{ __('patient.cards.upcoming_appointments') }}</h6>
                        <h3 class="mb-0">{{ $upcomingAppointmentsCount ?? 2 }}</h3>
                    </div>
                    <div class="text-end">
                        <i class="fas fa-calendar-check fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">{{ __('patient.cards.completed_appointments') }}</h6>
                        <h3 class="mb-0">{{ $completedAppointmentsCount ?? 8 }}</h3>
                    </div>
                    <div class="text-end">
                        <i class="fas fa-check-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">{{ __('patient.cards.pending_appointments') }}</h6>
                        <h3 class="mb-0">{{ $pendingAppointmentsCount ?? 1 }}</h3>
                    </div>
                    <div class="text-end">
                        <i class="fas fa-clock fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card stat-card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">{{ __('patient.cards.cancelled_appointments') }}</h6>
                        <h3 class="mb-0">{{ $cancelledAppointmentsCount ?? 1 }}</h3>
                    </div>
                    <div class="text-end">
                        <i class="fas fa-times-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Appointments -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ __('patient.appointments.title') }}</h5>
                <a href="{{ route('patient.appointments.index') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-list me-1"></i> {{ __('patient.appointments.view_all') }}
                </a>
            </div>
            <div class="card-body">
                @if(isset($recentAppointments) && $recentAppointments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>{{ __('patient.appointments.appointment_id') }}</th>
                                    <th>{{ __('patient.appointments.date') }}</th>
                                    <th>{{ __('patient.appointments.time') }}</th>
                                    <th>{{ __('patient.appointments.doctor') }}</th>
                                    <th>{{ __('patient.appointments.status') }}</th>
                                    <th>{{ __('patient.appointments.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAppointments as $appointment)
                                    <tr>
                                        <td>#{{ $appointment->id }}</td>
                                        <td>{{ $appointment->date->format('M d, Y') }}</td>
                                        <td>{{ $appointment->time->format('h:i A') }}</td>
                                        <td>Dr. {{ $appointment->doctor->name }}</td>
                                        <td>
                                            <span class="badge bg-{{ getAppointmentStatusColor($appointment->status) }}">
                                                {{ __('patient.appointments.' . $appointment->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('patient.appointments.show', $appointment->id) }}" 
                                                   class="btn btn-info"
                                                   data-bs-toggle="tooltip" 
                                                   title="{{ __('patient.appointments.view') }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if($appointment->status === 'confirmed')
                                                    <button class="btn btn-warning"
                                                            data-bs-toggle="tooltip" 
                                                            title="{{ __('patient.appointments.reschedule') }}">
                                                        <i class="fas fa-calendar-alt"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">{{ __('patient.appointments.no_appointments') }}</h5>
                        <p class="text-muted">{{ __('patient.messages.no_data') }}</p>
                        <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> {{ __('patient.appointments.book_new') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Health Status -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">{{ __('patient.cards.health_status') }}</h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="mb-3">
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 85%"></div>
                        </div>
                    </div>
                    <h4 class="text-success">{{ __('patient.cards.excellent') }}</h4>
                    <p class="text-muted">{{ __('patient.welcome.subtitle') }}</p>
                </div>
            </div>
        </div>
        
        <!-- Recent Notifications -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ __('patient.notifications.title') }}</h5>
                <a href="{{ route('patient.notifications.index') }}" class="btn btn-outline-primary btn-sm">
                    {{ __('patient.forms.view_all') }}
                </a>
            </div>
            <div class="card-body">
                @if(isset($recentNotifications) && $recentNotifications->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentNotifications as $notification)
                            <div class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $notification->title }}</h6>
                                        <p class="mb-1 text-muted small">{{ $notification->message }}</p>
                                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                    </div>
                                    @if(!$notification->read_at)
                                        <span class="badge bg-primary rounded-pill">New</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-bell-slash fa-2x text-muted mb-2"></i>
                        <p class="text-muted">{{ __('patient.notifications.no_notifications') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@php
function getAppointmentStatusColor($status) {
    return match($status) {
        'confirmed' => 'success',
        'pending' => 'warning',
        'cancelled' => 'danger',
        'completed' => 'info',
        'in_progress' => 'primary',
        default => 'secondary'
    };
}
@endphp
