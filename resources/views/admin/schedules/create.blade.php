@extends('layouts.app')

@section('title', 'Create Schedule')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Create Schedule</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-sm btn-outline-secondary">Back to Schedules</a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Schedule Information</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.schedules.store') }}">
                        @csrf
                        
                        <!-- Date -->
                        <div class="mb-3">
                            <label for="date" class="form-label">Date *</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar"></i>
                                </span>
                                <input type="date" 
                                       id="date" 
                                       name="date" 
                                       class="form-control @error('date') is-invalid @enderror" 
                                       value="{{ old('date') }}" 
                                       required 
                                       min="{{ now()->format('Y-m-d') }}">
                            </div>
                            @error('date')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">Schedule date cannot be in the past.</div>
                        </div>

                        <!-- Start Time -->
                        <div class="mb-3">
                            <label for="start_time" class="form-label">Start Time *</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-clock"></i>
                                </span>
                                <input type="time" 
                                       id="start_time" 
                                       name="start_time" 
                                       class="form-control @error('start_time') is-invalid @enderror" 
                                       value="{{ old('start_time') }}" 
                                       required>
                            </div>
                            @error('start_time')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- End Time -->
                        <div class="mb-3">
                            <label for="end_time" class="form-label">End Time *</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-clock"></i>
                                </span>
                                <input type="time" 
                                       id="end_time" 
                                       name="end_time" 
                                       class="form-control @error('end_time') is-invalid @enderror" 
                                       value="{{ old('end_time') }}" 
                                       required>
                            </div>
                            @error('end_time')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">End time must be after start time (minimum 15 minutes).</div>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-info-circle"></i>
                                </span>
                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>
                                        Available
                                    </option>
                                    <option value="booked" {{ old('status') == 'booked' ? 'selected' : '' }}>
                                        Booked
                                    </option>
                                </select>
                            </div>
                            @error('status')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <strong>Available:</strong> Users can book this schedule<br>
                                <strong>Booked:</strong> Schedule is already booked
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Create Schedule
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Business Rules -->
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle me-2"></i>Business Rules
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-shield-alt me-2"></i>Validation Rules</h6>
                        <ul class="mb-0">
                            <li>Date cannot be in the past</li>
                            <li>Start time must be before end time</li>
                            <li>Minimum duration: 15 minutes</li>
                            <li>No overlapping schedules allowed</li>
                        </ul>
                    </div>

                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Important Notes</h6>
                        <ul class="mb-0">
                            <li>Booked schedules cannot be edited or deleted</li>
                            <li>System will automatically check for conflicts</li>
                            <li>All times are in 24-hour format</li>
                        </ul>
                    </div>

                    <div class="alert alert-success">
                        <h6><i class="fas fa-lightbulb me-2"></i>Tips</h6>
                        <ul class="mb-0">
                            <li>Create schedules in logical time blocks</li>
                            <li>Consider buffer time between appointments</li>
                            <li>Set status to "Available" for user booking</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Validate end time is after start time
    document.getElementById('end_time')?.addEventListener('change', function() {
        const startTime = document.getElementById('start_time').value;
        const endTime = this.value;
        
        if (startTime && endTime) {
            const start = new Date(`2000-01-01T${startTime}`);
            const end = new Date(`2000-01-01T${endTime}`);
            
            if (start >= end) {
                this.setCustomValidity('End time must be after start time');
            } else {
                this.setCustomValidity('');
            }
        }
    });

    // Validate start time when changed
    document.getElementById('start_time')?.addEventListener('change', function() {
        const endTime = document.getElementById('end_time');
        if (endTime.value) {
            endTime.dispatchEvent(new Event('change'));
        }
    });
</script>
@endsection
