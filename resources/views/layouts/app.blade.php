<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Waste Management System</title>
    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --c-darkest: #051F20;
            --c-darker: #0B2B26;
            --c-dark: #163832;
            --c-medium: #235347;
            --c-light: #8EB69B;
            --c-lightest: #DAF1DE;
        }

        body { 
            background-color: var(--c-lightest); 
            color: var(--c-darkest);
            font-family: 'Inter', sans-serif;
        }
        
        .navbar-custom {
            background-color: var(--c-dark) !important;
        }
        .navbar-brand { 
            font-weight: 800; 
            color: var(--c-lightest) !important;
        }
        .text-c-lightest { color: var(--c-lightest) !important; }
        .text-c-dark { color: var(--c-dark) !important; }
        .bg-c-light { background-color: var(--c-light) !important; }
        
        .btn-custom-outline {
            color: var(--c-lightest);
            border: 1px solid var(--c-lightest);
        }
        .btn-custom-outline:hover {
            background-color: var(--c-lightest);
            color: var(--c-dark);
        }

        .bg-c-darkest { background-color: var(--c-darkest) !important; color: white; }
        .bg-c-darker { background-color: var(--c-darker) !important; color: white; }
        .bg-c-dark { background-color: var(--c-dark) !important; color: white; }
        .bg-c-medium { background-color: var(--c-medium) !important; color: white; }
        .bg-c-light { background-color: var(--c-light) !important; color: var(--c-darkest); }
        .bg-c-lightest { background-color: var(--c-lightest) !important; color: var(--c-darkest); }

        .btn-theme {
            background-color: var(--c-medium);
            color: var(--c-lightest);
            border: none;
        }
        .btn-theme:hover {
            background-color: var(--c-dark);
            color: white;
        }
        
        .btn-theme-danger {
            background-color: #8E3B46; /* Keeping a thematic red just in case for delete */
            color: white;
            border: none;
        }
        .btn-theme-danger:hover { background-color: #632830; color: white; }

        .btn-custom {
            background-color: var(--c-lightest);
            color: var(--c-darkest);
            font-weight: bold;
            border: none;
        }
        .btn-custom:hover {
            background-color: var(--c-light);
            color: var(--c-darkest);
        }

        /* Profile Dropdown Enhancements */
        .profile-avatar-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2) !important;
        }

        body.dark-mode {
            background-color: #121212 !important;
            color: #ffffff !important;
        }
        body.dark-mode .text-c-darkest, body.dark-mode .text-dark {
            color: #ffffff !important;
        }
        body.dark-mode [style*="color: var(--c-darkest)"],
        body.dark-mode [style*="color: var(--c-dark)"],
        body.dark-mode [style*="color:var(--c-dark)"] {
            color: #ffffff !important;
        }
        body.dark-mode .text-muted {
            color: #aaaaaa !important;
        }
        body.dark-mode .card, body.dark-mode .list-group-item.bg-light {
            background-color: #1e1e1e !important;
            border-color: #333333 !important;
        }
        body.dark-mode .card-header, body.dark-mode .card-footer {
            background-color: #2a2a2a !important;
            border-bottom: 1px solid #333333 !important;
        }
        body.dark-mode .table, body.dark-mode .table-hover>tbody>tr:hover>* {
            color: #ffffff !important;
        }
        body.dark-mode .table thead, body.dark-mode .table th, body.dark-mode .table thead.bg-light {
            background-color: #2a2a2a !important;
            color: #ffffff !important;
            border-bottom: 1px solid #333333 !important;
        }
        body.dark-mode .table tbody tr td, body.dark-mode .list-group-item {
            background-color: #1e1e1e !important;
            color: #ffffff !important;
            border-bottom: 1px solid #333333 !important;
        }
        body.dark-mode .bg-white {
            background-color: #1e1e1e !important;
        }
        body.dark-mode .bg-light {
            background-color: #2a2a2a !important;
        }
        body.dark-mode .bg-c-lightest {
            background-color: #2a2a2a !important;
        }
        body.dark-mode .form-control, body.dark-mode .form-select {
            background-color: #2a2a2a !important;
            color: #ffffff !important;
            border-color: #444444 !important;
        }
        body.dark-mode .dropdown-menu {
            background-color: #2a2a2a !important;
            color: #ffffff !important;
            border: 1px solid #444444 !important;
        }
        body.dark-mode .dropdown-menu .dropdown-item {
            color: #ffffff !important;
        }
        body.dark-mode .dropdown-name-text {
            color: #ffffff !important;
        }
        body.dark-mode .dropdown-menu .dropdown-item:hover {
            background-color: #3a3a3a !important;
        }
        body.dark-mode .dropdown-divider {
            border-top-color: #444444 !important;
        }
        body.dark-mode .search-target, body.dark-mode td b {
            color: #ffffff !important;
        }

    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-tree-fill me-2" style="color: var(--c-light)"></i> Smart Waste Management</a>
        <div class="d-flex align-items-center">
            @if(\Illuminate\Support\Facades\Auth::check())
                @php
                    $email = \Illuminate\Support\Facades\Auth::user()->email;
                    $name = \Illuminate\Support\Facades\Auth::user()->name;
                    $initial = strtoupper(substr($name, 0, 1));
                    $role = \Illuminate\Support\Facades\Auth::user()->role;
                @endphp
                <!-- Dark Mode Toggle -->
                <div class="form-check form-switch me-3 d-flex align-items-center" title="Toggle Dark Mode">
                    <input class="form-check-input" type="checkbox" role="switch" id="darkModeToggle" style="cursor: pointer; width: 2.5rem; height: 1.25rem;">
                    <label class="form-check-label ms-2 text-c-lightest" for="darkModeToggle">
                        <i class="bi bi-moon-stars-fill"></i>
                    </label>
                </div>

                <!-- Custom Navbar Icons Stack -->
                @stack('navbar-icons')

                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle rounded-circle profile-avatar-btn shadow-sm" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="width: 40px; height: 40px; background-color: var(--c-light); color: var(--c-darkest); justify-content: center; font-weight: bold; font-size: 1.2rem; transition: transform 0.2s, box-shadow 0.2s;">
                        {{ $initial }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" aria-labelledby="profileDropdown" style="border-radius: 12px; min-width: 220px;">
                        <li class="px-3 py-3 text-center border-bottom">
                            <div class="fw-bold fs-5 dropdown-name-text" style="color: var(--c-dark);">{{ ucfirst($name) }}</div>
                            <div class="text-muted small mt-1">{{ $email }}</div>
                            <div class="mt-2">
                                <span class="badge bg-c-medium text-white text-uppercase px-3 py-2" style="border-radius: 20px;">{{ $role }}</span>
                            </div>
                        </li>
                        <li><hr class="dropdown-divider mb-1"></li>
                        <li>
                            <a class="dropdown-item py-2 text-danger fw-bold d-flex align-items-center" href="{{ route('logout') }}">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('staff.login') }}" class="btn btn-custom btn-sm shadow-sm">Admin / Worker Login</a>
            @endif
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Dark Mode Logic -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const toggleSwitch = document.getElementById('darkModeToggle');
        
        // Always apply theme early if possible
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-mode');
            if (toggleSwitch) toggleSwitch.checked = true;
        }

        if (toggleSwitch) {
            toggleSwitch.addEventListener('change', function(e) {
                if (e.target.checked) {
                    document.body.classList.add('dark-mode');
                    localStorage.setItem('theme', 'dark');
                } else {
                    document.body.classList.remove('dark-mode');
                    localStorage.setItem('theme', 'light');
                }
            });
        }
    });
</script>
</body>
</html>
