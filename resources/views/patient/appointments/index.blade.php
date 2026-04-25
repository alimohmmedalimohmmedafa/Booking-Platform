@extends('layouts.patient')

@section('title', __('patient.appointments.title'))

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ __('patient.appointments.title') }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> {{ __('patient.appointments.book_new') }}
            </a>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<div class="row mb-4">
    <div class="col-12">
        <ul class="nav nav-tabs" id="appointmentTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button" role="tab">
                    <i class="fas fa-calendar-check me-2"></i>{{ __('patient.appointments.upcoming') }}
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="past-tab" data-bs-toggle="tab" data-bs-target="#past" type="button" role="tab">
                    <i class="fas fa-history me-2"></i>{{ __('patient.appointments.past') }}
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="cancelled-tab" data-bs-toggle="tab" data-bs-target="#cancelled" type="button" role="tab">
                    <i class="fas fa-times-circle me-2"></i>{{ __('patient.appointments.cancelled') }}
                </button>
            </li>
        </ul>
    </div>
</div>

<!-- Tab Content -->
<div class="tab-content" id="appointmentTabsContent">
    <!-- Upcoming Appointments -->
    <div class="tab-pane fade show active" id="upcoming" role="tabpanel">
        <div class="row g-4">
            @if(isset($upcomingAppointments) && $upcomingAppointments->count() > 0)
                @foreach($upcomingAppointments as $appointment)
                    <div class="col-md-6 col-lg-4">
                        <div class="card appointment-card {{ $appointment->status }} h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="card-title mb-1">
                                            {{ __('patient.appointments.appointment_id') }} #{{ $appointment->id }}
                                        </h6>
                                        <span class="badge bg-{{ getAppointmentStatusColor($appointment->status) }}">
                                            {{ __('patient.appointments.' . $appointment->status) }}
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <i class="fas fa-calendar-alt text-primary"></i>
                                    </div>
                                </div>
                                
                                <div class="appointment-details">
                                    <div class="mb-2">
                                        <i class="fas fa-calendar me-2 text-muted"></i>
                                        <strong>{{ __('patient.appointments.date') }}:</strong>
                                        {{ $appointment->date->format('M d, Y') }}
                                    </div>
                                    <div class="mb-2">
                                        <i class="fas fa-clock me-2 text-muted"></i>
                                        <strong>{{ __('patient.appointments.time') }}:</strong>
                                        {{ $appointment->time->format('h:i A') }}
                                    </div>
                                    <div class="mb-2">
                                        <i class="fas fa-user-md me-2 text-muted"></i>
                                        <strong>{{ __('patient.appointments.doctor') }}:</strong>
                                        Dr. {{ $appointment->doctor->name }}
                                    </div>
                                    <div class="mb-2">
                                        <i class="fas fa-hospital me-2 text-muted"></i>
                                        <strong>{{ __('patient.appointments.department') }}:</strong>
                                        {{ $appointment->department }}
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between mt-3">
                                    <a href="{{ route('patient.appointments.show', $appointment->id) }}" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i> {{ __('patient.appointments.view') }}
                                    </a>
                                    @if($appointment->status === 'confirmed')
                                        <button class="btn btn-outline-warning btn-sm" 
                                                onclick="rescheduleAppointment({{ $appointment->id }})">
                                            <i class="fas fa-calendar-alt me-1"></i> {{ __('patient.appointments.reschedule') }}
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">{{ __('patient.appointments.no_appointments') }}</h4>
                        <p class="text-muted">{{ __('patient.messages.no_data') }}</p>
                        <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> {{ __('patient.appointments.book_new') }}
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Past Appointments -->
    <div class="tab-pane fade" id="past" role="tabpanel">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>{{ __('patient.appointments.appointment_id') }}</th>
                        <th>{{ __('patient.appointments.date') }}</th>
                        <th>{{ __('patient.appointments.time') }}</th>
                        <th>{{ __('patient.appointments.doctor') }}</th>
                        <th>{{ __('patient.appointments.department') }}</th>
                        <th>{{ __('patient.appointments.status') }}</th>
                        <th>{{ __('patient.appointments.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($pastAppointments) && $pastAppointments->count() > 0)
                        @foreach($pastAppointments as $appointment)
                            <tr>
                                <td>#{{ $appointment->id }}</td>
                                <td>{{ $appointment->date->format('M d, Y') }}</td>
                                <td>{{ $appointment->time->format('h:i A') }}</td>
                                <td>Dr. {{ $appointment->doctor->name }}</td>
                                <td>{{ $appointment->department }}</td>
                                <td>
                                    <span class="badge bg-{{ getAppointmentStatusColor($appointment->status) }}">
                                        {{ __('patient.appointments.' . $appointment->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('patient.appointments.show', $appointment->id) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <p class="text-muted">{{ __('patient.appointments.no_appointments') }}</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Cancelled Appointments -->
    <div class="tab-pane fade" id="cancelled" role="tabpanel">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>{{ __('patient.appointments.appointment_id') }}</th>
                        <th>{{ __('patient.appointments.date') }}</th>
                        <th>{{ __('patient.appointments.time') }}</th>
                        <th>{{ __('patient.appointments.doctor') }}</th>
                        <th>{{ __('patient.appointments.department') }}</th>
                        <th>{{ __('patient.appointments.status') }}</th>
                        <th>{{ __('patient.appointments.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($cancelledAppointments) && $cancelledAppointments->count() > 0)
                        @foreach($cancelledAppointments as $appointment)
                            <tr>
                                <td>#{{ $appointment->id }}</td>
                                <td>{{ $appointment->date->format('M d, Y') }}</td>
                                <td>{{ $appointment->time->format('h:i A') }}</td>
                                <td>Dr. {{ $appointment->doctor->name }}</td>
                                <td>{{ $appointment->department }}</td>
                                <td>
                                    <span class="badge bg-{{ getAppointmentStatusColor($appointment->status) }}">
                                        {{ __('patient.appointments.' . $appointment->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('patient.appointments.show', $appointment->id) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <p class="text-muted">{{ __('patient.appointments.no_appointments') }}</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Reschedule Modal -->
<div class="modal fade" id="rescheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('patient.appointments.reschedule') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rescheduleForm">
                    @csrf
                    <input type="hidden" id="appointmentId" name="appointment_id">
                    
                    <div class="mb-3">
                        <label for="newDate" class="form-label">{{ __('patient.forms.select_date') }}</label>
                        <input type="date" class="form-control" id="newDate" name="new_date" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="newTime" class="form-label">{{ __('patient.forms.select_time') }}</label>
                        <input type="time" class="form-control" id="newTime" name="new_time" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason" class="form-label">{{ __('patient.forms.reason') }}</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3" 
                                  placeholder="{{ __('patient.forms.reason') }}"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    {{ __('patient.forms.cancel') }}
                </button>
                <button type="button" class="btn btn-primary" onclick="submitReschedule()">
                    {{ __('patient.forms.submit') }}
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function rescheduleAppointment(appointmentId) {
    document.getElementById('appointmentId').value = appointmentId;
    const modal = new bootstrap.Modal(document.getElementById('rescheduleModal'));
    modal.show();
}

function submitReschedule() {
    const form = document.getElementById('rescheduleForm');
    const formData = new FormData(form);
    
    fetch('{{ route("patient.appointments.reschedule") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('rescheduleModal')).hide();
            location.reload();
        } else {
            alert(data.message || 'Error rescheduling appointment');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error rescheduling appointment');
    });
}
</script>
@endpush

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
