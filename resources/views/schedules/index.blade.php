@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Select Your Appointment Time
                </h2>
                <p class="text-muted">Choose a convenient time slot for your appointment</p>
            </div>

            @forelse($groupedSchedules as $date => $schedules)
                <!-- Date Section -->
                <div class="mb-5">
                    <!-- Date Header -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary text-white rounded-pill px-4 py-2">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-calendar-day me-2"></i>
                                {{ \Carbon\Carbon::parse($date)->format('l, F j, Y') }}
                            </h5>
                        </div>
                        <div class="ms-3">
                            <span class="badge bg-success">{{ $schedules->count() }} slots available</span>
                        </div>
                    </div>

                    <!-- Time Slots Grid -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="row g-2">
                                @foreach($schedules as $schedule)
                                    <div class="col-sm-6 col-md-4 col-lg-3">
                                        <button type="button" 
                                                class="time-slot btn btn-outline-primary w-100 py-3 px-2 d-flex flex-column align-items-center justify-content-center"
                                                data-schedule-id="{{ $schedule->id }}"
                                                data-time="{{ $schedule->start_time->format('H:i') }}"
                                                data-date="{{ $schedule->date->format('Y-m-d') }}">
                                            <div class="fw-bold fs-5 mb-1">
                                                {{ $schedule->start_time->format('g:i A') }}
                                            </div>
                                            <div class="small text-muted">
                                                {{ $schedule->start_time->format('H:i') }} - {{ $schedule->end_time->format('H:i') }}
                                            </div>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-calendar-times fa-4x text-muted"></i>
                    </div>
                    <h4 class="text-muted mb-3">No Available Schedules</h4>
                    <p class="text-muted">There are no available time slots at the moment. Please check back later.</p>
                </div>
            @endforelse

            <!-- Booking Confirmation Section -->
            <div class="mt-5" id="bookingSection" style="display: none;">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-gradient-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-check-circle me-2"></i>
                            Confirm Your Selection
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle p-3 me-3">
                                        <i class="fas fa-clock text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Selected Time Slot</h6>
                                        <p class="mb-0 text-muted" id="selectedTimeDisplay">
                                            Please select a time slot
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                                    @csrf
                                    <input type="hidden" name="schedule_id" id="selectedScheduleId">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-calendar-check me-2"></i>
                                        Confirm Booking
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.time-slot {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    transition: all 0.3s ease;
    min-height: 80px;
    position: relative;
    overflow: hidden;
}

.time-slot:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-color: #0d6efd;
    background-color: #f8f9ff;
}

.time-slot.selected {
    background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
    color: white;
    border-color: #0d6efd;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(13, 110, 253, 0.3);
}

.time-slot.selected .text-muted {
    color: rgba(255, 255, 255, 0.8) !important;
}

.time-slot.selected::before {
    content: '✓';
    position: absolute;
    top: 5px;
    right: 10px;
    font-weight: bold;
    font-size: 16px;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%) !important;
}

.card {
    border-radius: 15px;
}

.rounded-pill {
    border-radius: 50px !important;
}

@media (max-width: 768px) {
    .time-slot {
        min-height: 70px;
        font-size: 14px;
    }
    
    .time-slot .fs-5 {
        font-size: 16px !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const timeSlots = document.querySelectorAll('.time-slot');
    const bookingSection = document.getElementById('bookingSection');
    const selectedScheduleId = document.getElementById('selectedScheduleId');
    const selectedTimeDisplay = document.getElementById('selectedTimeDisplay');
    const bookingForm = document.getElementById('bookingForm');

    // Handle time slot selection
    timeSlots.forEach(slot => {
        slot.addEventListener('click', function() {
            // Remove selected class from all slots
            timeSlots.forEach(s => s.classList.remove('selected'));
            
            // Add selected class to clicked slot
            this.classList.add('selected');
            
            // Update hidden input and display
            const scheduleId = this.dataset.scheduleId;
            const time = this.dataset.time;
            const date = this.dataset.date;
            
            selectedScheduleId.value = scheduleId;
            
            // Format date for display
            const dateObj = new Date(date);
            const formattedDate = dateObj.toLocaleDateString('en-US', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            
            selectedTimeDisplay.innerHTML = `
                <strong>${formattedDate}</strong> at <strong>${time}</strong>
            `;
            
            // Show booking section
            bookingSection.style.display = 'block';
            
            // Scroll to booking section
            bookingSection.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
        });
    });

    // Handle form submission
    bookingForm.addEventListener('submit', function(e) {
        if (!selectedScheduleId.value) {
            e.preventDefault();
            alert('Please select a time slot first.');
            return false;
        }
        
        // Add loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
        submitBtn.disabled = true;
        
        // Re-enable after 3 seconds (in case of slow response)
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 3000);
    });

    // Add keyboard navigation
    let currentSlotIndex = -1;
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
            e.preventDefault();
            currentSlotIndex = Math.min(currentSlotIndex + 1, timeSlots.length - 1);
            timeSlots[currentSlotIndex].click();
        } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
            e.preventDefault();
            currentSlotIndex = Math.max(currentSlotIndex - 1, 0);
            timeSlots[currentSlotIndex].click();
        }
    });
});
</script>
@endpush