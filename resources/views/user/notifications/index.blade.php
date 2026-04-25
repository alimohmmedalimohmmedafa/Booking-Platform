@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Notifications</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                @if($unreadCount > 0)
                    <form action="{{ route('notifications.mark-all-read') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-check-double me-1"></i>Mark All as Read
                        </button>
                    </form>
                @endif
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
            </div>
        </div>
    </div>

    <!-- Notification Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Notifications
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $notifications->total() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bell fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Unread Notifications
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $unreadCount }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-envelope fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Read Notifications
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $notifications->total() - $unreadCount }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-envelope-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        All Notifications
                        @if($unreadCount > 0)
                            <span class="badge bg-danger ms-2">{{ $unreadCount }} unread</span>
                        @endif
                    </h6>
                </div>
                <div class="card-body">
                    @if($notifications->count() > 0)
                        <div class="notification-list">
                            @foreach($notifications as $notification)
                                <div class="notification-item {{ $notification->read() ? 'read' : 'unread' }}">
                                    <div class="d-flex align-items-start">
                                        <!-- Icon -->
                                        <div class="notification-icon me-3">
                                            @if($notification->type === 'App\Notifications\BookingStatusNotification')
                                                <div class="icon-wrapper bg-{{ $notification->data['status'] === 'confirmed' ? 'success' : 'danger' }}">
                                                    <i class="fas {{ $notification->data['status'] === 'confirmed' ? 'fa-check-circle' : 'fa-times-circle' }} text-white"></i>
                                                </div>
                                            @else
                                                <div class="icon-wrapper bg-info">
                                                    <i class="fas fa-bell text-white"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Content -->
                                        <div class="notification-content flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1 {{ $notification->read() ? 'text-muted' : 'fw-bold' }}">
                                                        {{ $notification->data['message'] ?? 'New notification' }}
                                                    </h6>
                                                    
                                                    @if($notification->type === 'App\Notifications\BookingStatusNotification')
                                                        <div class="notification-meta mb-2">
                                                            <span class="badge bg-{{ $notification->data['status'] === 'confirmed' ? 'success' : 'danger' }} me-2">
                                                                {{ ucfirst($notification->data['status'] ?? '') }}
                                                            </span>
                                                            <small class="text-muted">
                                                                Booking #{{ $notification->data['booking_id'] ?? '' }}
                                                            </small>
                                                        </div>
                                                    @endif
                                                    
                                                    <p class="text-muted mb-2">
                                                        {{ $notification->created_at->format('M d, Y h:i A') }}
                                                        <span class="mx-2">•</span>
                                                        {{ $notification->created_at->diffForHumans() }}
                                                    </p>
                                                </div>

                                                <!-- Actions -->
                                                <div class="notification-actions">
                                                    <div class="btn-group" role="group">
                                                        @if($notification->type === 'App\Notifications\BookingStatusNotification' && isset($notification->data['booking_id']))
                                                            <a href="{{ route('my.bookings.show', $notification->data['booking_id']) }}" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye me-1"></i>View Booking
                                                            </a>
                                                        @endif
                                                        
                                                        @if(!$notification->read())
                                                            <form action="{{ route('notifications.mark-read', $notification->id) }}" method="POST" style="display: inline;">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Mark as read">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                        
                                                        <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                                    title="Delete notification"
                                                                    onclick="return confirm('Are you sure you want to delete this notification?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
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
                                Showing {{ $notifications->firstItem() }} to {{ $notifications->lastItem() }} of {{ $notifications->total() }} notifications
                            </div>
                            <div>
                                {{ $notifications->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No notifications</h5>
                            <p class="text-muted">You don't have any notifications yet.</p>
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                <i class="fas fa-tachometer-alt me-1"></i>Go to Dashboard
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.notification-item {
    padding: 1rem;
    border-bottom: 1px solid #e3e6f0;
    transition: background-color 0.2s ease;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item.unread {
    background-color: #f8f9fc;
    border-left: 4px solid #4e73df;
}

.notification-item.read {
    background-color: #fff;
}

.notification-item:hover {
    background-color: #f1f3f9;
}

.icon-wrapper {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.notification-meta {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.notification-actions .btn-group {
    flex-wrap: nowrap;
}

.notification-actions .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

@media (max-width: 768px) {
    .notification-actions .btn-group {
        flex-direction: column;
    }
    
    .notification-actions .btn {
        margin-bottom: 0.25rem;
    }
}
</style>
@endsection
