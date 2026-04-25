@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span>Booking Confirmation</span>
                    <span class="fw-bold">#{{ $booking->id }}</span>
                </div>
                <div class="card-body">
                    <h4 class="mb-3">Thank you, {{ $booking->user->name }}!</h4>
                    <ul class="list-group mb-3">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Date</span>
                            <span>{{ $booking->schedule->date->format('l, d M Y') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Start Time</span>
                            <span>{{ $booking->schedule->start_time->format('H:i') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>End Time</span>
                            <span>{{ $booking->schedule->end_time->format('H:i') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Status</span>
                            <span class="badge bg-warning text-dark text-uppercase">{{ ucfirst($booking->status) }}</span>
                        </li>
                    </ul>
                    @if($booking->notes)
                        <div class="mb-3">
                            <strong>Notes:</strong>
                            <div class="border rounded p-2 bg-light">{{ $booking->notes }}</div>
                        </div>
                    @endif
                </div>
                <div class="card-footer d-flex justify-content-between bg-white">
                    <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Back to Schedules</a>
                    <button onclick="window.print()" class="btn btn-success"><i class="bi bi-printer"></i> Print</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
