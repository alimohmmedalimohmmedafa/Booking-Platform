@extends('layouts.app')

@section('title', __('patient.profile.title'))

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ __('patient.profile.title') }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('patient.profile.edit') }}" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i> {{ __('patient.profile.edit_profile') }}
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Profile Picture Card -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    @if(auth()->user()->profile_picture)
                        <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                             alt="Profile Picture" 
                             class="rounded-circle img-fluid"
                             style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                             style="width: 150px; height: 150px; font-size: 3rem;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                
                <h5 class="mb-1">{{ auth()->user()->name }}</h5>
                <p class="text-muted mb-2">{{ auth()->user()->email }}</p>
                <p class="text-muted mb-3">{{ auth()->user()->phone }}</p>
                
                <div class="d-flex justify-content-center gap-2">
                    <span class="badge bg-success">{{ __('patient.status.active') }}</span>
                    <span class="badge bg-info">{{ __('patient.nav.dashboard') }}</span>
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('patient.profile.edit') }}" class="btn btn-primary btn-sm me-2">
                        <i class="fas fa-edit"></i> {{ __('patient.forms.edit') }}
                    </a>
                    @if(auth()->user()->profile_picture)
                        <form action="{{ route('patient.profile.remove-photo') }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to remove your profile picture?')">
                                <i class="fas fa-trash"></i> {{ __('patient.profile.remove_photo') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Personal Information -->
    <div class="col-lg-8">
        <!-- Personal Info Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>{{ __('patient.profile.personal_info') }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">{{ __('patient.profile.full_name') }}</label>
                            <p class="form-control-plaintext">{{ auth()->user()->name }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">{{ __('patient.profile.email') }}</label>
                            <p class="form-control-plaintext">
                                <a href="mailto:{{ auth()->user()->email }}">{{ auth()->user()->email }}</a>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">{{ __('patient.profile.phone') }}</label>
                            <p class="form-control-plaintext">
                                <a href="tel:{{ auth()->user()->phone }}">{{ auth()->user()->phone }}</a>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">{{ __('patient.profile.date_of_birth') }}</label>
                            <p class="form-control-plaintext">
                                {{ auth()->user()->date_of_birth ? auth()->user()->date_of_birth->format('M d, Y') : 'Not provided' }}
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">{{ __('patient.profile.gender') }}</label>
                            <p class="form-control-plaintext">
                                {{ auth()->user()->gender ? __('patient.gender.' . auth()->user()->gender) : 'Not provided' }}
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">{{ __('patient.profile.address') }}</label>
                            <p class="form-control-plaintext">
                                {{ auth()->user()->address ?: 'Not provided' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Medical Information Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-heartbeat me-2"></i>{{ __('patient.profile.medical_info') }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">{{ __('patient.profile.blood_type') }}</label>
                            <p class="form-control-plaintext">
                                {{ auth()->user()->blood_type ?: 'Not provided' }}
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">{{ __('patient.profile.allergies') }}</label>
                            <p class="form-control-plaintext">
                                {{ auth()->user()->allergies ?: 'None' }}
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">{{ __('patient.profile.medications') }}</label>
                            <p class="form-control-plaintext">
                                {{ auth()->user()->medications ?: 'None' }}
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">{{ __('patient.profile.emergency_contact') }}</label>
                            <p class="form-control-plaintext">
                                {{ auth()->user()->emergency_contact ?: 'Not provided' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Account Statistics -->
<div class="row g-4 mt-2">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-calendar-check fa-2x text-primary mb-2"></i>
                <h4>{{ $totalAppointments ?? 12 }}</h4>
                <p class="text-muted">{{ __('patient.cards.total_appointments') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <h4>{{ $completedAppointments ?? 8 }}</h4>
                <p class="text-muted">{{ __('patient.cards.completed_appointments') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                <h4>{{ $pendingAppointments ?? 2 }}</h4>
                <p class="text-muted">{{ __('patient.cards.pending_appointments') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-bell fa-2x text-info mb-2"></i>
                <h4>{{ $unreadNotifications ?? 3 }}</h4>
                <p class="text-muted">{{ __('patient.cards.unread') }}</p>
            </div>
        </div>
    </div>
</div>

@endsection
