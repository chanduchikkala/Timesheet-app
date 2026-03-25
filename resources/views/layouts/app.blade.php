<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Timesheet') — {{ config('app.name') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:      #4f46e5;
            --primary-dark: #3730a3;
            --primary-light:#eef2ff;
            --success:      #16a34a;
            --success-light:#dcfce7;
            --warning:      #d97706;
            --warning-light:#fef3c7;
            --danger:       #dc2626;
            --danger-light: #fee2e2;
            --info:         #0891b2;
            --info-light:   #cffafe;
            --gray-50:  #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --sidebar-w: 260px;
            --radius: 10px;
            --shadow: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.04);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,.1), 0 2px 4px -1px rgba(0,0,0,.06);
        }

        body { font-family: 'Inter', sans-serif; background: var(--gray-50); color: var(--gray-800); display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-w); background: var(--gray-900); color: #fff;
            display: flex; flex-direction: column; position: fixed; top: 0; left: 0;
            height: 100vh; z-index: 100; transition: transform .3s;
        }
        .sidebar-brand { padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,.08); }
        .sidebar-brand h1 { font-size: 1rem; font-weight: 700; color: #fff; }
        .sidebar-brand p  { font-size: .72rem; color: var(--gray-400); margin-top: 2px; }

        .sidebar-nav { flex: 1; padding: 12px 0; overflow-y: auto; }
        .nav-section-title { font-size: .65rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: .08em; color: var(--gray-500); padding: 16px 20px 6px; }
        .nav-item a {
            display: flex; align-items: center; gap: 10px; padding: 10px 20px;
            color: var(--gray-400); text-decoration: none; font-size: .875rem;
            font-weight: 500; border-radius: 0; transition: all .15s;
            border-left: 3px solid transparent;
        }
        .nav-item a:hover { background: rgba(255,255,255,.05); color: #fff; }
        .nav-item a.active { background: rgba(79,70,229,.2); color: #a5b4fc; border-left-color: #6366f1; }
        .nav-item a i { width: 18px; text-align: center; }

        .sidebar-user { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,.08); }
        .sidebar-user .user-info { display: flex; align-items: center; gap: 10px; }
        .sidebar-user img { width: 36px; height: 36px; border-radius: 50%; }
        .sidebar-user .user-name  { font-size: .85rem; font-weight: 600; color: #fff; }
        .sidebar-user .user-role  { font-size: .72rem; color: var(--gray-400); text-transform: capitalize; }
        .sidebar-user form { margin-top: 10px; }
        .btn-logout {
            width: 100%; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1);
            color: var(--gray-400); padding: 7px 12px; border-radius: 6px; font-size: .8rem;
            cursor: pointer; transition: all .15s; font-family: inherit;
        }
        .btn-logout:hover { background: rgba(220,38,38,.2); color: #fca5a5; border-color: rgba(220,38,38,.3); }

        /* Main content */
        .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar {
            background: #fff; border-bottom: 1px solid var(--gray-200); padding: 0 28px;
            height: 62px; display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-size: 1.1rem; font-weight: 600; color: var(--gray-900); }
        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .topbar-date { font-size: .82rem; color: var(--gray-500); }

        .content { padding: 28px; flex: 1; }

        /* Cards */
        .card {
            background: #fff; border-radius: var(--radius); box-shadow: var(--shadow);
            border: 1px solid var(--gray-200); overflow: hidden;
        }
        .card-header { padding: 18px 22px; border-bottom: 1px solid var(--gray-100); display: flex; align-items: center; justify-content: space-between; }
        .card-header h3 { font-size: .95rem; font-weight: 600; color: var(--gray-900); }
        .card-body { padding: 22px; }

        /* Stat cards */
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: #fff; border-radius: var(--radius); padding: 20px;
            box-shadow: var(--shadow); border: 1px solid var(--gray-200);
            display: flex; flex-direction: column; gap: 8px;
        }
        .stat-card .stat-label { font-size: .78rem; color: var(--gray-500); font-weight: 500; text-transform: uppercase; letter-spacing: .04em; }
        .stat-card .stat-value { font-size: 1.8rem; font-weight: 700; color: var(--gray-900); line-height: 1; }
        .stat-card .stat-icon { width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
        .stat-card .stat-meta  { font-size: .75rem; color: var(--gray-500); }
        .stat-top { display: flex; align-items: flex-start; justify-content: space-between; }
        .icon-primary   { background: var(--primary-light); color: var(--primary); }
        .icon-success   { background: var(--success-light); color: var(--success); }
        .icon-warning   { background: var(--warning-light); color: var(--warning); }
        .icon-danger    { background: var(--danger-light);  color: var(--danger); }
        .icon-info      { background: var(--info-light);    color: var(--info); }

        /* Buttons */
        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 9px 18px;
            border-radius: 7px; font-size: .875rem; font-weight: 500; cursor: pointer;
            border: none; text-decoration: none; transition: all .15s; font-family: inherit; }
        .btn-primary  { background: var(--primary);  color: #fff; }
        .btn-primary:hover  { background: var(--primary-dark); }
        .btn-success  { background: var(--success);  color: #fff; }
        .btn-success:hover  { background: #15803d; }
        .btn-danger   { background: var(--danger);   color: #fff; }
        .btn-danger:hover   { background: #b91c1c; }
        .btn-warning  { background: var(--warning);  color: #fff; }
        .btn-outline  { background: transparent; border: 1px solid var(--gray-300); color: var(--gray-700); }
        .btn-outline:hover  { background: var(--gray-50); }
        .btn-sm { padding: 6px 12px; font-size: .8rem; }
        .btn-lg { padding: 12px 24px; font-size: 1rem; }
        .btn:disabled { opacity: .5; cursor: not-allowed; }

        /* Badges */
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px;
            border-radius: 20px; font-size: .72rem; font-weight: 600; }
        .badge-success   { background: var(--success-light); color: var(--success); }
        .badge-warning   { background: var(--warning-light); color: var(--warning); }
        .badge-danger    { background: var(--danger-light);  color: var(--danger); }
        .badge-info      { background: var(--info-light);    color: var(--info); }
        .badge-secondary { background: var(--gray-100);      color: var(--gray-600); }
        .badge-primary   { background: var(--primary-light); color: var(--primary); }

        /* Table */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .875rem; }
        thead th { background: var(--gray-50); padding: 11px 16px; text-align: left;
            font-size: .75rem; font-weight: 600; color: var(--gray-500);
            text-transform: uppercase; letter-spacing: .04em;
            border-bottom: 1px solid var(--gray-200); }
        tbody td { padding: 13px 16px; border-bottom: 1px solid var(--gray-100); color: var(--gray-700); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: var(--gray-50); }

        /* Alerts */
        .alert { padding: 12px 16px; border-radius: 8px; font-size: .875rem; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 10px; }
        .alert-success { background: var(--success-light); color: var(--success); border: 1px solid #bbf7d0; }
        .alert-error   { background: var(--danger-light);  color: var(--danger);  border: 1px solid #fecaca; }
        .alert-warning { background: var(--warning-light); color: var(--warning); border: 1px solid #fde68a; }

        /* Forms */
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: .85rem; font-weight: 500; color: var(--gray-700); margin-bottom: 6px; }
        .form-control {
            width: 100%; padding: 9px 13px; border: 1px solid var(--gray-300); border-radius: 7px;
            font-size: .875rem; font-family: inherit; color: var(--gray-800);
            background: #fff; transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79,70,229,.12); }
        .form-error { font-size: .78rem; color: var(--danger); margin-top: 4px; }

        /* Check-in panel */
        .checkin-panel {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: var(--radius); padding: 24px; color: #fff;
            margin-bottom: 24px;
        }
        .checkin-panel .time-display { font-size: 2.5rem; font-weight: 700; letter-spacing: -.02em; }
        .checkin-panel .date-display { font-size: .9rem; opacity: .8; margin-bottom: 20px; }
        .checkin-actions { display: flex; gap: 10px; flex-wrap: wrap; }

        /* Pagination */
        .pagination { display: flex; gap: 4px; align-items: center; justify-content: center; padding: 16px 0; }
        .pagination a, .pagination span {
            padding: 7px 12px; border-radius: 6px; font-size: .85rem; text-decoration: none;
            border: 1px solid var(--gray-200); color: var(--gray-700);
        }
        .pagination a:hover { background: var(--gray-100); }
        .pagination .active { background: var(--primary); color: #fff; border-color: var(--primary); }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .stat-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <h1><i class="fa-solid fa-clock"></i> TimesheetPro</h1>
        <p>Attendance & Time Tracking</p>
    </div>

    <nav class="sidebar-nav">
        @if(auth()->user()->isAdmin())
            <div class="nav-section-title">Admin</div>
            <div class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.employees.index') }}" class="{{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i> Employees
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.timesheets.index') }}" class="{{ request()->routeIs('admin.timesheets.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-table-list"></i> All Timesheets
                </a>
            </div>
        @else
            <div class="nav-section-title">Menu</div>
            <div class="nav-item">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('timesheets.index') }}" class="{{ request()->routeIs('timesheets.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-days"></i> My Timesheets
                </a>
            </div>
        @endif
    </nav>

    <div class="sidebar-user">
        <div class="user-info">
            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role }} • {{ auth()->user()->employee_id }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout"><i class="fa-solid fa-arrow-right-from-bracket"></i> Sign out</button>
        </form>
    </div>
</aside>

<!-- Main content -->
<div class="main">
    <header class="topbar">
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-right">
            <span class="topbar-date"><i class="fa-regular fa-calendar"></i> {{ now()->format('l, F j, Y') }}</span>
        </div>
    </header>

    <div class="content">
        @if(session('success'))
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>

@stack('scripts')
</body>
</html>
