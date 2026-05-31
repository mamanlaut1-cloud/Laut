<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediTrack - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .sidebar {
            width: 250px; min-height: 100vh; background: linear-gradient(180deg, #1a237e 0%, #283593 100%);
            position: fixed; top: 0; left: 0; z-index: 100; transition: all .3s;
        }
        .sidebar .brand { padding: 20px; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar .brand h5 { color: #fff; font-weight: 700; margin: 0; }
        .sidebar .brand small { color: rgba(255,255,255,.6); font-size: 11px; }
        .sidebar .nav-link { color: rgba(255,255,255,.75); padding: 10px 20px; border-radius: 8px; margin: 2px 10px; transition: all .2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,.15); color: #fff; }
        .sidebar .nav-link i { width: 20px; }
        .main-content { margin-left: 250px; padding: 20px; }
        .topbar { background: #fff; border-radius: 12px; padding: 12px 20px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .stat-card { border-radius: 12px; border: none; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; }
        @media(max-width:768px){
            .sidebar { width: 0; overflow: hidden; }
            .sidebar.show { width: 250px; }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar" id="sidebar">
    <div class="brand d-flex align-items-center gap-2">
        <i class="bi bi-capsule fs-4 text-warning"></i>
        <div>
            <h5>MediTrack</h5>
            <small>Medicine Management</small>
        </div>
    </div>
    <nav class="nav flex-column mt-3">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        <a href="{{ route('medicines.index') }}" class="nav-link {{ request()->routeIs('medicines.*') ? 'active' : '' }}">
            <i class="bi bi-capsule me-2"></i> Medicines
        </a>
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i> Users
        </a>
        <a href="{{ route('profile.show') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle me-2"></i> Profile
        </a>
        <hr style="border-color:rgba(255,255,255,.2); margin: 10px 20px;">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link btn btn-link text-start w-100" style="color:rgba(255,255,255,.75);">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </button>
        </form>
    </nav>
</div>

<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>
            <h6 class="mb-0 fw-semibold text-muted">@yield('title', 'Dashboard')</h6>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if(Auth::user()->profile_picture_base64)
                <img src="{{ Auth::user()->profile_picture_base64 }}" class="rounded-circle" width="36" height="36" style="object-fit:cover;">
            @else
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold" style="width:36px;height:36px;font-size:14px;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <div class="fw-semibold" style="font-size:13px;">{{ Auth::user()->name }}</div>
                <div class="text-muted" style="font-size:11px;">{{ ucfirst(Auth::user()->role) }}</div>
            </div>
        </div>
    </div>

    @yield('content')
</div>

{{-- Toast Notifications --}}
<div class="toast-container">
    @if(session('toast_success'))
    <div class="toast align-items-center text-bg-success border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-check-circle me-2"></i>{{ session('toast_success') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
    @if(session('toast_error'))
    <div class="toast align-items-center text-bg-danger border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-x-circle me-2"></i>{{ session('toast_error') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.toast').forEach(t => {
        setTimeout(() => { new bootstrap.Toast(t, {delay:4000}).show(); }, 100);
    });
</script>
@stack('scripts')
</body>
</html>
