<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - KIK')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #F8FAFC;
        }

        .admin-content {
            flex: 1;
            margin-left: 280px;
            margin-top: 70px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: #F8FAFC;
            min-height: calc(100vh - 70px);
            position: relative;
        }

        .admin-content.expanded {
            margin-left: 80px;
        }

        .admin-topbar {
            height: 70px;
            position: fixed;
            top: 0;
            right: 0;
            left: 280px;
            background: #fff;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
            z-index: 1000;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            padding: 0;
            border-bottom: 2px solid #1B365D;
        }

        .admin-topbar.expanded {
            left: 80px;
        }

        .admin-topbar .topbar-inner {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2.5rem;
            height: 70px;
        }

        .topbar-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1B365D !important;
            letter-spacing: 0.8px;
            display: flex;
            align-items: center;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .topbar-title i {
            color: #667eea;
            margin-right: 0.8rem;
            font-size: 1.6rem;
            text-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .topbar-user .dropdown-toggle {
            background: linear-gradient(135deg, #1B365D 0%, #FFD700 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.6rem 1.2rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .topbar-user .dropdown-toggle:focus,
        .topbar-user .dropdown-toggle:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
            background: linear-gradient(135deg, #FFD700 0%, #1B365D 100%);
            color: #1B365D;
        }

        .topbar-user .fa-user-circle {
            font-size: 1.8rem;
            color: white;
            margin-right: 0.6rem;
        }

        .topbar-user .dropdown-menu {
            min-width: 200px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            backdrop-filter: blur(10px);
            background: #fff;
            color: #1B365D;
        }

        .topbar-user .dropdown-item {
            padding: 0.8rem 1.2rem;
            border-radius: 10px;
            margin: 0.2rem 0.5rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .topbar-user .dropdown-item:hover {
            background: #FFD700;
            color: #1B365D;
            transform: translateX(5px);
        }

        .topbar-user .dropdown-divider {
            margin: 0.5rem 0;
            border-color: rgba(102, 126, 234, 0.2);
        }

        .container-fluid {
            padding: 2rem;
            padding-top: 1rem;
        }

        @media (max-width: 768px) {
            .admin-content {
                margin-left: 0;
                margin-top: 70px;
            }
            .admin-topbar {
                left: 0;
            }
            .admin-topbar .topbar-inner {
                padding: 0 1.5rem;
            }
            .topbar-title {
                font-size: 1.2rem;
            }
            .container-fluid {
                padding: 1rem;
            }
        }

        /* Animation for page load */
        .admin-content {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-primary {
            background: #1B365D;
            border-color: #1B365D;
        }
        .btn-primary:hover, .btn-primary:focus {
            background: #FFD700;
            border-color: #FFD700;
            color: #1B365D;
        }
        .btn-success {
            background: #059669;
            border-color: #059669;
        }
        .btn-warning {
            background: #F59E0B;
            border-color: #F59E0B;
            color: #fff;
        }
        .btn-danger {
            background: #DC2626;
            border-color: #DC2626;
        }
        .btn-secondary {
            background: #6B7280;
            border-color: #6B7280;
        }
        .dropdown-menu {
            background: #fff;
            color: #1B365D;
        }
        .dropdown-item:hover {
            background: #FFD700;
            color: #1B365D;
        }
        .badge.bg-danger {
            background: #DC2626 !important;
        }
        .form-control:focus {
            border-color: #1B365D;
            box-shadow: 0 0 0 0.2rem rgba(27,54,93,.25);
        }
        /* Dark mode override */
        body.dark-mode {
            background: #18181b !important;
            color: #F8FAFC !important;
        }
        body.dark-mode .admin-content {
            background: #23272f !important;
        }
        body.dark-mode .admin-topbar, body.dark-mode .sidebar {
            background: #1B365D !important;
            color: #FFD700 !important;
        }
        body.dark-mode .dropdown-menu {
            background: #23272f !important;
            color: #FFD700 !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    @include('admin.layouts.sidebar')

    <!-- Topbar -->
    <div class="admin-topbar">
        <div class="topbar-inner d-flex align-items-center justify-content-between w-100">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('storage/pic/logo kemenhum.png') }}" alt="Logo Kemenkumham" style="height:40px;width:auto;">
                <span class="fw-bold fs-5 text-black" style="font-family:'Roboto',sans-serif; letter-spacing:1px; white-space:nowrap;">SISTEM INFORMASI JELAJAH KI SULSEL</span>
            </div>
                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <button class="btn dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle fa-lg me-2"></i>
                        <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2">
                            <div class="fw-bold">{{ Auth::user()->name }}</div>
                            <div class="small text-muted">{{ Auth::user()->role ?? 'Admin' }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                        @if(Auth::user()->is_admin == 1)
                        <li><a class="dropdown-item" href="{{ route('admin.approval.index') }}"><i class="fas fa-user-check me-2"></i>Approval Admin</a></li>
                        @endif
                        <li><form action="{{ route('logout') }}" method="POST" class="m-0">@csrf<button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Logout</button></form></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const content = document.querySelector('.admin-content');
        const topbar = document.querySelector('.admin-topbar');

        // Function to update layout based on sidebar state
        function updateLayout() {
            const isToggled = sidebar.classList.contains('toggled');
            content.classList.toggle('expanded', isToggled);
            topbar.classList.toggle('expanded', isToggled);
        }

        // Initial layout update
        updateLayout();

        // Listen for sidebar toggle events
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            updateLayout();
        });

        // Restore sidebar state on page load
        const isToggled = localStorage.getItem('sidebarToggled') === 'true';
        if (isToggled) {
            sidebar.classList.add('toggled');
            updateLayout();
        }
    });
    </script>
    <script>
    document.getElementById('darkModeToggle').addEventListener('click', function() {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
    });
    if(localStorage.getItem('darkMode') === 'true') document.body.classList.add('dark-mode');
    </script>
    @stack('scripts')
</body>
</html> 