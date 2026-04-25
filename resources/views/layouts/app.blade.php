<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Appointment Booking System')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    @guest
        <!-- Guest Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="fas fa-calendar-check me-2"></i>
                    Appointment Booking
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i> Register
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    @else
        <!-- Authenticated User Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="fas fa-calendar-check me-2"></i>
                    Appointment Booking
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        @if(auth()->user()->email && str_contains(auth()->user()->email, 'admin'))
                            <!-- Admin Navigation -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-cog me-1"></i> Admin
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                                    </a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.bookings.index') }}">
                                        <i class="fas fa-calendar me-2"></i> Manage Bookings
                                    </a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.schedules.index') }}">
                                        <i class="fas fa-clock me-2"></i> Manage Schedules
                                    </a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">
                                        <i class="fas fa-users me-2"></i> Manage Users
                                    </a></li>
                                    <li><a class="dropdown-item" href="{{ route('notifications.index') }}">
                                        {{ __('messages.forms.view_all') }}
                                    </a></li>
                                </ul>
                            </li>
                        @else
                            <!-- Regular User Navigation -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('schedules.index') }}">
                                    <i class="fas fa-calendar me-1"></i> Schedules
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('my.bookings') }}">
                                    <i class="fas fa-list me-1"></i> My Bookings
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle position-relative" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-bell me-1"></i> Notifications
                                    @if(auth()->user()->unreadNotifications->count() > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ auth()->user()->unreadNotifications->count() }}
                                            <span class="visually-hidden">unread notifications</span>
                                        </span>
                                    @endif
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 350px; max-height: 400px; overflow-y: auto;">
                                    <li class="dropdown-header d-flex justify-content-between align-items-center">
                                        <span>Notifications</span>
                                        @if(auth()->user()->unreadNotifications->count() > 0)
                                            <form action="{{ route('notifications.mark-all-read') }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Mark all read</button>
                                            </form>
                                        @endif
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    @if(auth()->user()->notifications->count() > 0)
                                        @foreach(auth()->user()->notifications()->take(5)->get() as $notification)
                                            <li class="notification-dropdown-item {{ $notification->read() ? 'read' : 'unread' }}">
                                                <div class="dropdown-item">
                                                    <div class="d-flex align-items-start">
                                                        <div class="me-2">
                                                            @if($notification->type === 'App\Notifications\BookingStatusNotification')
                                                                <i class="fas {{ $notification->data['status'] === 'confirmed' ? 'fa-check-circle text-success' : 'fa-times-circle text-danger' }}"></i>
                                                            @else
                                                                <i class="fas fa-bell text-info"></i>
                                                            @endif
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <div class="{{ $notification->read() ? 'text-muted' : 'fw-bold' }} small">
                                                                {{ $notification->data['message'] ?? 'New notification' }}
                                                            </div>
                                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                                {{ $notification->created_at->diffForHumans() }}
                                                            </div>
                                                        </div>
                                                        @if(!$notification->read())
                                                            <div class="ms-2">
                                                                <span class="badge bg-primary rounded-circle" style="width: 8px; height: 8px; display: inline-block;"></span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </li>
                                            @if(!$loop->last)
                                                <li><hr class="dropdown-divider"></li>
                                            @endif
                                        @endforeach
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <div class="dropdown-item text-center">
                                                <a class="dropdown-item" href="{{ route('notifications.index') }}">
                                                    <small>{{ __('messages.forms.view_all') }}</small>
                                                </a>
                                            </div>
                                        </li>
                                    @else
                                        <li>
                                            <div class="dropdown-item text-center text-muted py-3">
                                                <i class="fas fa-bell-slash fa-2x mb-2"></i>
                                                <div>No notifications</div>
                                            </div>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                    </ul>
                    
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{route('profile.edit')}}">
                                    <i class="fas fa-user-edit me-2"></i> Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                                </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    @endguest

    <!-- Main Content -->
    <main class="py-4">
        @if(session('success'))
            <div class="container">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-light text-center py-3 mt-auto">
        <div class="container">
            <span class="text-muted">
                &copy; {{ date('Y') }} Appointment Booking System. All rights reserved.
            </span>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
<script>
function handleNotificationClick(markReadUrl, bookingId) {
    event.preventDefault();
    
    // Mark as read via AJAX
    fetch(markReadUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        // Redirect to booking details if booking ID exists
        if (bookingId) {
            window.location.href = '/my-bookings/' + bookingId;
        } else {
            // Reload page to update notification count
            window.location.reload();
        }
    })
    .catch(error => {
        console.error('Error marking notification as read:', error);
        // Fallback: redirect anyway
        if (bookingId) {
            window.location.href = '/my-bookings/' + bookingId;
        }
    });
}

// Auto-refresh notification count every 30 seconds
setInterval(() => {
    if (document.querySelector('#notificationDropdown')) {
        fetch('/api/notifications/unread-count')
            .then(response => response.json())
            .then(data => {
                const badge = document.querySelector('#notificationDropdown .badge');
                if (badge) {
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.style.display = 'inline-block';
                    } else {
                        badge.style.display = 'none';
                    }
                }
            });
    }
}, 30000);
</script>

</body>
</html>
