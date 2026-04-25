@extends('layouts.app')

@section('title', 'Manage Schedules')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manage Schedules</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('admin.schedules.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i>Create Schedule
                </a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Filter Schedules</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.schedules.index') }}">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" class="form-select" id="statusFilter">
                                    <option value="">All Status</option>
                                    @foreach($validStatuses as $validStatus)
                                        <option value="{{ $validStatus }}" 
                                                {{ $status === $validStatus ? 'selected' : '' }}>
                                            {{ ucfirst($validStatus) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" name="date" id="dateFilter" class="form-control" 
                                       value="{{ $date ?? '' }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">Clear</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedules Table -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        All Schedules
                        @if($status || $date)
                            (Filtered)
                        @endif
                    </h6>
                    <span class="text-muted">Total: {{ $schedules->total() }}</span>
                </div>
                <div class="card-body">
                    @if($schedules->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Date</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th>Booking</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($schedules as $schedule)
                                        <tr>
                                            <td>{{ $schedule->id }}</td>
                                            <td>{{ $schedule->date->format('M d, Y') }}</td>
                                            <td>{{ $schedule->start_time->format('h:i A') }}</td>
                                            <td>{{ $schedule->end_time->format('h:i A') }}</td>
                                            <td>{{ $schedule->start_time->diffInMinutes($schedule->end_time) }} min</td>
                                            <td>
                                                <span class="badge bg-{{ app(\App\Services\ScheduleService::class)->getStatusBadgeColor($schedule->status) }}">
                                                    {{ app(\App\Services\ScheduleService::class)->formatStatusText($schedule->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($schedule->booking)
                                                    <a href="{{ route('admin.bookings.show', $schedule->booking->id) }}" 
                                                       class="text-decoration-none">
                                                        #{{ $schedule->booking->id }} - {{ $schedule->booking->user->name }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">No booking</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.schedules.show', $schedule->id) }}" 
                                                       class="btn btn-sm btn-info" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    
                                                    <a href="{{ route('admin.schedules.edit', $schedule->id) }}" 
                                                       class="btn btn-sm btn-warning" 
                                                       title="Edit Schedule"
                                                       @if($schedule->status === 'booked') disabled @endif>
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <form action="{{ route('admin.schedules.destroy', $schedule->id) }}" 
                                                          method="POST" style="display: inline;"
                                                          @if($schedule->status === 'booked') onsubmit="return false;" @endif>
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-danger" 
                                                                title="Delete Schedule"
                                                                @if($schedule->status === 'booked') disabled @endif
                                                                onclick="return confirm('Are you sure you want to delete this schedule?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                Showing {{ $schedules->firstItem() }} to {{ $schedules->lastItem() }} of {{ $schedules->total() }} entries
                            </div>
                            <div>
                                {{ $schedules->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No schedules found</h5>
                            <p class="text-muted">
                                @if($status || $date)
                                    No schedules found with the current filters.
                                @else
                                    No schedules have been created yet.
                                @endif
                            </p>
                            @if($status || $date)
                                <a href="{{ route('admin.schedules.index') }}" class="btn btn-primary">Show All Schedules</a>
                            @else
                                <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>Create First Schedule
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-submit form on status change
    document.getElementById('statusFilter')?.addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endsection
