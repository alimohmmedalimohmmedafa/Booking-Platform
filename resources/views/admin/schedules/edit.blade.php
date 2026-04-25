@extends('layouts.app')

@section('title', 'Edit Schedule')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Schedule #{{ $schedule->id }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-sm btn-outline-secondary">Back to Schedules</a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
            </div>
        </div>
    </div>

    @if($schedule->status === 'booked')
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Warning:</strong> This schedule is booked and cannot be edited.
        </div>
    @endif

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Schedule Information</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.schedules.update', $schedule->id) }}">
                        @csrf
                        @method('PUT')
                        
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
                                       value="{{ old('date', $schedule->date->format('Y-m-d')) }}" 
                                       required 
                                       min="{{ now()->format('Y-m-d') }}"
                                       @if($schedule->status === 'booked') disabled @endif>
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
                                       value="{{ old('start_time', $schedule->start_time->format('H:i')) }}" 
                                       required
                                       @if($schedule->status === 'booked') disabled @endif>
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
                                       value="{{ old('end_time', $schedule->end_time->format('H:i')) }}" 
                                       required
                                       @if($schedule->status === 'booked') disabled @endif>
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
                                    <option value="available" {{ old('status', $schedule->status) == 'available' ? 'selected' : '' }}>
                                        Available
                                    </option>
                                    <option value="booked" {{ old('status', $schedule->status) == 'booked' ? 'selected' : '' }}>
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
                            @if($schedule->status !== 'booked')
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Update Schedule
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Schedule Details & Booking Info -->
        <div class="col-lg-6">
            <!-- Current Schedule Info -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle me-2"></i>Current Schedule Details
                    </h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Schedule ID:</strong></td>
                            <td>#{{ $schedule->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Current Date:</strong></td>
                            <td>{{ $schedule->date->format('M d, Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Current Time:</strong></td>
                            <td>{{ $schedule->start_time->format('h:i A') }} - {{ $schedule->end_time->format('h:i A') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Duration:</strong></td>
                            <td>{{ $schedule->start_time->diffInMinutes($schedule->end_time) }} minutes</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                <span class="badge bg-{{ app(\App\Services\ScheduleService::class)->getStatusBadgeColor($schedule->status) }}">
                                    {{ app(\App\Services\ScheduleService::class)->formatStatusText($schedule->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Created:</strong></td>
                            <td>{{ $schedule->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Booking Information -->
            @if($schedule->booking)
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">
                            <i class="fas fa-calendar-check me-2"></i>Booking Information
                        </h6>
                    </div>
                    <div class="card-body">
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
                                <td><strong>User:</strong></td>
                                <td>{{ $schedule->booking->user->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>{{ $schedule->booking->user->email }}</td>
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
                        </table>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            This schedule is booked and cannot be modified.
                        </div>
                    </div>
                </div>
            @else
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-warning">
                            <i class="fas fa-calendar-times me-2"></i>No Booking
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            This schedule is not booked yet and can be modified.
                        </div>
                    </div>
                </div>
            @endif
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
