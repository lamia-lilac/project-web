<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Project & Task Management System">
    <title>@yield('title', 'TaskFlow') — TaskFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #f0fdf4;
            --bg2:       #ffffff;
            --bg3:       #ecfdf5;
            --border:    #a7f3d0;
            --accent:    #059669;
            --accent2:   #2563eb;
            --success:   #16a34a;
            --warning:   #d97706;
            --danger:    #dc2626;
            --text:      #1e293b;
            --muted:     #64748b;
            --radius:    12px;
            --shadow:    0 4px 24px rgba(5,150,105,.15);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: var(--bg2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding: 24px 0;
            flex-shrink: 0;
        }
        .sidebar-brand {
            padding: 0 20px 24px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 16px;
        }
        .sidebar-brand h1 {
            font-size: 1.3rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .sidebar-brand small {
            font-size: .7rem;
            color: var(--muted);
            letter-spacing: .05em;
            text-transform: uppercase;
        }
        .sidebar nav { flex: 1; }
        .nav-section {
            font-size: .65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--muted);
            padding: 8px 20px 4px;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: var(--muted);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all .2s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--accent);
            background: rgba(5,150,105,.08);
            border-left-color: var(--accent);
        }
        .nav-link .icon { font-size: 1rem; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border);
        }
        .user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }
        .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .85rem; flex-shrink: 0;
        }
        .user-info strong { display: block; font-size: .8rem; }
        .user-info span {
            font-size: .7rem; color: var(--muted);
            text-transform: capitalize;
        }
        .btn-logout {
            width: 100%; padding: 8px; border-radius: 8px;
            background: rgba(220,38,38,.1); color: #dc2626;
            border: 1px solid rgba(220,38,38,.25);
            cursor: pointer; font-size: .8rem; font-weight: 500;
            transition: all .2s;
        }
        .btn-logout:hover { background: rgba(220,38,38,.2); }

        /* ── Main ── */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar {
            padding: 16px 28px;
            border-bottom: 1px solid var(--border);
            background: var(--bg2);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar h2 { font-size: 1.1rem; font-weight: 600; }
        .page-content { flex: 1; padding: 28px; overflow-y: auto; }

        /* ── Alerts ── */
        .alert {
            padding: 12px 16px; border-radius: var(--radius);
            margin-bottom: 20px; font-size: .875rem; font-weight: 500;
        }
        .alert-success { background: rgba(22,163,74,.1); border: 1px solid rgba(22,163,74,.3); color: #15803d; }
        .alert-error   { background: rgba(220,38,38,.1);  border: 1px solid rgba(220,38,38,.3);  color: #b91c1c; }
        .alert-warning { background: rgba(217,119,6,.1);  border: 1px solid rgba(217,119,6,.3);  color: #92400e; }

        /* ── Cards ── */
        .card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
        }
        .card-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px;
        }
        .card-header h3 { font-size: 1rem; font-weight: 600; }

        /* ── Stat Cards ── */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px,1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            transition: transform .2s, border-color .2s;
        }
        .stat-card:hover { transform: translateY(-2px); border-color: var(--accent); }
        .stat-card .stat-icon { font-size: 1.6rem; margin-bottom: 10px; }
        .stat-card .stat-value { font-size: 2rem; font-weight: 700; }
        .stat-card .stat-label { font-size: .8rem; color: var(--muted); margin-top: 4px; }

        /* ── Buttons ── */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 18px; border-radius: 8px;
            font-size: .875rem; font-weight: 500;
            cursor: pointer; text-decoration: none; border: none;
            transition: all .2s;
        }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: #047857; }
        .btn-secondary { background: var(--bg3); color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover { border-color: var(--accent2); color: var(--accent2); }
        .btn-danger { background: rgba(220,38,38,.1); color: #dc2626; border: 1px solid rgba(220,38,38,.3); }
        .btn-danger:hover { background: rgba(220,38,38,.2); }
        .btn-sm { padding: 5px 12px; font-size: .78rem; }

        /* ── Table ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 11px 14px;
            text-align: left; font-size: .75rem;
            font-weight: 600; text-transform: uppercase;
            letter-spacing: .05em; color: var(--muted);
            border-bottom: 1px solid var(--border);
        }
        tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
        tbody tr:hover { background: rgba(5,150,105,.05); }
        tbody td { padding: 13px 14px; font-size: .875rem; }
        tbody tr:last-child { border-bottom: none; }

        /* ── Badges ── */
        .badge {
            display: inline-block;
            padding: 3px 10px; border-radius: 20px;
            font-size: .72rem; font-weight: 600; letter-spacing: .03em;
        }
        .badge-active   { background: rgba(22,163,74,.12);  color: #15803d; border: 1px solid rgba(22,163,74,.25); }
        .badge-completed{ background: rgba(37,99,235,.12); color: var(--accent2); border: 1px solid rgba(37,99,235,.25); }
        .badge-pending  { background: rgba(217,119,6,.12); color: #b45309; border: 1px solid rgba(217,119,6,.25); }
        .badge-in_progress  { background: rgba(37,99,235,.12); color: var(--accent2); border: 1px solid rgba(37,99,235,.25); }
        .badge-low   { background: rgba(22,163,74,.12);  color: #15803d; border: 1px solid rgba(22,163,74,.25); }
        .badge-medium{ background: rgba(217,119,6,.12); color: #b45309; border: 1px solid rgba(217,119,6,.25); }
        .badge-high  { background: rgba(220,38,38,.12);  color: #b91c1c; border: 1px solid rgba(220,38,38,.25); }
        .badge-overdue{ background: rgba(220,38,38,.12); color: #b91c1c; border: 1px solid rgba(220,38,38,.25); }

        /* ── Progress bar ── */
        .progress-wrap { display: flex; align-items: center; gap: 8px; }
        .progress-bar {
            flex: 1; height: 6px; background: var(--bg3);
            border-radius: 20px; overflow: hidden;
        }
        .progress-fill {
            height: 100%; border-radius: 20px;
            background: linear-gradient(90deg, #059669, #2563eb);
            transition: width .4s;
        }
        .progress-label { font-size: .75rem; color: var(--muted); min-width: 32px; text-align: right; }

        /* ── Forms ── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: .8rem; font-weight: 500; color: var(--muted); }
        input, select, textarea {
            background: var(--bg3); border: 1px solid var(--border);
            border-radius: 8px; color: var(--text);
            padding: 9px 12px; font-size: .875rem; font-family: inherit;
            transition: border-color .2s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none; border-color: var(--accent);
        }
        textarea { min-height: 90px; resize: vertical; }
        .form-error { font-size: .76rem; color: #fca5a5; }

        /* ── Filters bar ── */
        .filters {
            display: flex; flex-wrap: wrap; gap: 10px;
            margin-bottom: 20px; align-items: flex-end;
        }
        .filters .form-group { min-width: 140px; }
        .filters input, .filters select { padding: 7px 10px; font-size: .82rem; }

        /* ── Pagination ── */
        .pagination { display: flex; gap: 6px; justify-content: center; margin-top: 20px; }
        .pagination a, .pagination span {
            padding: 6px 13px; border-radius: 7px; font-size: .82rem;
            border: 1px solid var(--border); color: var(--muted);
            text-decoration: none; transition: all .2s;
        }
        .pagination a:hover { border-color: var(--accent); color: var(--accent); background: rgba(5,150,105,.08); }
        .pagination .active span {
            background: var(--accent); border-color: var(--accent); color: #fff;
        }

        /* ── Overdue indicator ── */
        .overdue-row td:first-child { border-left: 3px solid var(--danger); }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
@auth
<aside class="sidebar">
    <div class="sidebar-brand">
        <h1>⚡ TaskFlow</h1>
        <small>Management System</small>
    </div>
    <nav>
        <div class="nav-section">Menu</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="icon">🏠</span> Dashboard
        </a>
        <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
            <span class="icon">📁</span> Projects
        </a>
        <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
            <span class="icon">✅</span> Tasks
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="user-chip">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ auth()->user()->role }}</span>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">🚪 Sign Out</button>
        </form>
    </div>
</aside>
<div class="main">
    <div class="topbar">
        <h2>@yield('page-title', 'Dashboard')</h2>
        <div>@yield('topbar-actions')</div>
    </div>
    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">❌ {{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</div>
@else
    @yield('content')
@endauth
</body>
</html>
