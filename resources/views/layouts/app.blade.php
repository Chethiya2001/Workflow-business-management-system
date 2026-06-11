<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'WorkflowApp') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; --primary: #1e3a5f; --accent: #3b82f6; }
        body { background: #f4f6f9; font-family: 'Segoe UI', system-ui, sans-serif; }
        .sidebar {
            width: var(--sidebar-width); min-height: 100vh; background: var(--primary);
            position: fixed; top: 0; left: 0; z-index: 1000;
        }
        .sidebar .nav-link { color: rgba(255,255,255,.75); padding: .65rem 1.25rem; border-radius: .375rem; margin: .15rem .75rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.1); }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid #e5e7eb; padding: .75rem 1.5rem; }
        .stat-card { border: none; border-radius: .75rem; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .stat-card .stat-icon { width: 48px; height: 48px; border-radius: .5rem; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
        .card { border: none; border-radius: .75rem; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .badge-status { font-weight: 500; padding: .35em .65em; }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="sidebar d-flex flex-column" id="sidebar">
        <div class="p-3 border-bottom border-secondary border-opacity-25">
            <h5 class="text-white mb-0"><i class="bi bi-diagram-3-fill me-2"></i>WorkflowApp</h5>
            <small class="text-white-50">{{ auth()->user()->company?->name }}</small>
        </div>
        <ul class="nav flex-column py-3 flex-grow-1">
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('records.*') ? 'active' : '' }}" href="{{ route('records.index') }}"><i class="bi bi-folder2-open me-2"></i>Business Records</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}" href="{{ route('tasks.index') }}"><i class="bi bi-check2-square me-2"></i>Tasks</a></li>
            @if(auth()->user()->hasPermission('manage-workflows') || auth()->user()->isAdmin())
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('workflows.*') ? 'active' : '' }}" href="{{ route('workflows.index') }}"><i class="bi bi-bezier2 me-2"></i>Workflows</a></li>
            @endif
            @if(auth()->user()->hasPermission('manage-users') || auth()->user()->isAdmin())
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-people me-2"></i>Users</a></li>
            @endif
            @if(auth()->user()->hasPermission('view-audit-logs') || auth()->user()->isAdmin())
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}" href="{{ route('audit-logs.index') }}"><i class="bi bi-journal-text me-2"></i>Audit Logs</a></li>
            @endif
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}"><i class="bi bi-bell me-2"></i>Notifications @if(auth()->user()->unreadNotifications->count())<span class="badge bg-danger">{{ auth()->user()->unreadNotifications->count() }}</span>@endif</a></li>
        </ul>
        <div class="p-3 border-top border-secondary border-opacity-25">
            <div class="text-white-50 small">{{ auth()->user()->name }}</div>
            <div class="text-white-50 small">{{ auth()->user()->role?->name }}</div>
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
            </form>
        </div>
    </nav>

    <div class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn btn-link d-lg-none me-2" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list fs-4"></i></button>
                <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
            </div>
            <div>@yield('page-actions')</div>
        </div>

        <div class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>
</html>
