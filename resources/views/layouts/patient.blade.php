<!DOCTYPE html>
<html lang="{{ $lang ?? 'en' }}" dir="{{ $direction ?? 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('patient.nav.dashboard')) - Patient Portal</title>
    
    <!-- Bootstrap 5 CSS -->
    @if($direction === 'rtl')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 0.5rem;
            margin: 0.25rem 0;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-link i {
            width: 20px;
        }
        
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        
        .stat-card {
            border: none;
            border-radius: 1rem;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .navbar-brand {
            font-weight: bold;
            color: white !important;
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .appointment-card {
            border-left: 4px solid #007bff;
            transition: all 0.3s;
        }
        
        .appointment-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .appointment-card.confirmed {
            border-left-color: #28a745;
        }
        
        .appointment-card.pending {
            border-left-color: #ffc107;
        }
        
        .appointment-card.cancelled {
            border-left-color: #dc3545;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -250px;
                width: 250px;
                height: 100vh;
                z-index: 1000;
                transition: left 0.3s;
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar col-md-3 col-lg-2 d-md-block bg-dark text-white p-3">
            <div class="position-sticky pt-3">
                <!-- Logo -->
                <div class="text-center mb-4">
                    <h4 class="navbar-brand">
                        <i class="fas fa-heartbeat me-2"></i>
                        {{ __('patient.nav.dashboard') }}
                    </h4>
                </div>
                
                <!-- Navigation -->
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}" 
                           href="{{ route('patient.dashboard') }}">
                            <i class="fas fa-home me-2"></i>
                            {{ __('patient.nav.dashboard') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patient.appointments*') ? 'active' : '' }}" 
                           href="{{ route('patient.appointments.index') }}">
                            <i class="fas fa-calendar-alt me-2"></i>
                            {{ __('patient.nav.appointments') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patient.profile*') ? 'active' : '' }}" 
                           href="{{ route('patient.profile.index') }}">
                            <i class="fas fa-user me-2"></i>
                            {{ __('patient.nav.profile') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patient.notifications*') ? 'active' : '' }}" 
                           href="{{ route('patient.notifications.index') }}">
                            <i class="fas fa-bell me-2"></i>
                            {{ __('patient.nav.notifications') }}
                            @if($unreadNotificationsCount > 0)
                                <span class="notification-badge">{{ $unreadNotificationsCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patient.settings*') ? 'active' : '' }}" 
                           href="{{ route('patient.settings.index') }}">
                            <i class="fas fa-cog me-2"></i>
                            {{ __('patient.nav.settings') }}
                        </a>
                    </li>
                </ul>
                
                <!-- Logout -->
                <div class="mt-auto pt-4 border-top border-secondary">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm w-100">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            {{ __('patient.nav.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="main-content flex-fill">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                <div class="container-fluid">
                    <!-- Mobile Menu Toggle -->
                    <button class="btn btn-outline-secondary d-md-none me-2" type="button" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <!-- Language Switcher -->
                    <div class="navbar-nav {{ $direction === 'rtl' ? 'ms-auto' : 'me-auto' }}">
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="langDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-globe me-1"></i>
                                {{ strtoupper($currentLocale ?? 'EN') }}
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item {{ $currentLocale === 'en' ? 'active' : '' }}" 
                                       href="{{ route('language.switch', 'en') }}">
                                        <i class="fas fa-flag-usa me-2"></i>English
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ $currentLocale === 'ar' ? 'active' : '' }}" 
                                       href="{{ route('language.switch', 'ar') }}">
                                        <i class="fas fa-flag me-2"></i>العربية
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- User Menu -->
                    <div class="navbar-nav {{ $direction === 'rtl' ? 'me-auto' : 'ms-auto' }}">
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                @if(auth()->user()->profile_picture)
                                    <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                                         alt="Profile" 
                                         class="user-avatar me-2">
                                @else
                                    <div class="user-avatar bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <span>{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-{{ $direction === 'rtl' ? 'start' : 'end' }}">
                                <li>
                                    <a class="dropdown-item" href="{{ route('patient.profile.index') }}">
                                        <i class="fas fa-user me-2"></i>{{ __('patient.nav.profile') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('patient.settings.index') }}">
                                        <i class="fas fa-cog me-2"></i>{{ __('patient.nav.settings') }}
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>{{ __('patient.nav.logout') }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Mobile sidebar toggle
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const toggle = document.getElementById('sidebarToggle');
            
            if (window.innerWidth < 768 && 
                !sidebar.contains(event.target) && 
                !toggle.contains(event.target) &&
                sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });
        
        // Direction-aware helper functions
        function isRTL() {
            return document.documentElement.dir === 'rtl';
        }
        
        function getTextAlign() {
            return isRTL() ? 'text-end' : 'text-start';
        }
        
        function getMarginStart() {
            return isRTL() ? 'ms-auto' : 'me-auto';
        }
        
        function getMarginEnd() {
            return isRTL() ? 'me-auto' : 'ms-auto';
        }
        
        // Auto-refresh notifications
        function refreshNotifications() {
            fetch('{{ route("patient.notifications.unread-count") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.querySelector('.notification-badge');
                    if (badge) {
                        if (data.count > 0) {
                            badge.textContent = data.count;
                            badge.style.display = 'flex';
                        } else {
                            badge.style.display = 'none';
                        }
                    }
                });
        }
        
        // Refresh notifications every 30 seconds
        setInterval(refreshNotifications, 30000);
        
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
    
    @stack('scripts')
</body>
</html>
