<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Employee')) — Employee</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&family=Playfair+Display:wght@500&display=swap" rel="stylesheet">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-width: 210px;
            --topbar-height: 56px;
            --bg-page:    #f5f5f2;
            --bg-surface: #ffffff;
            --bg-hover:   #f0efe9;
            --border:     rgba(0,0,0,0.09);
            --border-md:  rgba(0,0,0,0.14);
            --text-primary:   #1a1a18;
            --text-secondary: #888780;
            --text-muted:     #b4b2a9;
            --accent:         #185FA5;
            --accent-light:   #E6F1FB;
            --accent-hover:   #0C447C;
            --danger:         #A32D2D;
            --danger-light:   #FCEBEB;
        }

        html, body { height: 100%; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg-page);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
        }

        /* ── Layout shell ── */
        .app-shell { display: flex; min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--bg-surface);
            border-right: 0.5px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            flex-shrink: 0;
        }

        .sidebar-logo {
            padding: 20px 20px 18px;
            border-bottom: 0.5px solid var(--border);
        }
        .sidebar-logo-mark {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }
        .sidebar-logo-sub {
            font-size: 10px;
            color: var(--text-muted);
            letter-spacing: 0.09em;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .sidebar-nav { flex: 1; padding: 14px 10px; display: flex; flex-direction: column; gap: 2px; overflow-y: auto; }

        .nav-section-label {
            font-size: 10px;
            color: var(--text-muted);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 10px 10px 6px;
            margin-top: 6px;
        }
        .nav-section-label:first-child { margin-top: 0; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 13px;
            color: var(--text-secondary);
            text-decoration: none;
            transition: background 0.12s, color 0.12s;
            cursor: pointer;
        }
        .nav-item:hover { background: var(--bg-hover); color: var(--text-primary); text-decoration: none; }
        .nav-item.active { background: var(--accent-light); color: var(--accent); font-weight: 500; }

        .nav-icon {
            width: 16px; height: 16px;
            flex-shrink: 0;
            opacity: 0.6;
        }
        .nav-item.active .nav-icon,
        .nav-item:hover .nav-icon { opacity: 1; }

        /* ── Sidebar footer (user) ── */
        .sidebar-footer {
            padding: 14px 10px;
            border-top: 0.5px solid var(--border);
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 10px;
            border-radius: 8px;
            transition: background 0.12s;
        }
        .sidebar-user:hover { background: var(--bg-hover); }
        .user-avatar {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: var(--accent-light);
            color: var(--accent);
            font-size: 10px;
            font-weight: 500;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .user-name  { font-size: 12px; font-weight: 500; color: var(--text-primary); line-height: 1.3; }
        .user-role  { font-size: 10px; color: var(--text-muted); }

        .sidebar-logout {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 12px;
            color: var(--text-muted);
            text-decoration: none;
            cursor: pointer;
            background: none;
            border: none;
            width: 100%;
            font-family: 'DM Sans', sans-serif;
            transition: background 0.12s, color 0.12s;
            margin-top: 2px;
        }
        .sidebar-logout:hover { background: var(--danger-light); color: var(--danger); text-decoration: none; }
        .sidebar-logout svg { width: 13px; height: 13px; flex-shrink: 0; }

        /* ── Mobile topbar ── */
        .mobile-topbar {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0;
            height: var(--topbar-height);
            background: var(--bg-surface);
            border-bottom: 0.5px solid var(--border);
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            z-index: 200;
        }
        .mobile-logo { font-family: 'Playfair Display', serif; font-size: 17px; color: var(--text-primary); }
        .mobile-menu-btn {
            width: 34px; height: 34px;
            border-radius: 8px;
            border: 0.5px solid var(--border-md);
            background: transparent;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
        }
        .mobile-menu-btn svg { width: 16px; height: 16px; color: var(--text-secondary); }

        /* ── Main content ── */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            min-width: 0;
        }

        /* ── Flash messages ── */
        .flash-success {
            margin: 16px 24px 0;
            background: #E1F5EE;
            border-left: 3px solid #1D9E75;
            border-radius: 0 8px 8px 0;
            padding: 11px 16px;
            font-size: 13px;
            color: #0F6E56;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .flash-error {
            margin: 16px 24px 0;
            background: var(--danger-light);
            border-left: 3px solid #E24B4A;
            border-radius: 0 8px 8px 0;
            padding: 11px 16px;
            font-size: 13px;
            color: var(--danger);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .flash-icon { width: 14px; height: 14px; flex-shrink: 0; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.22s ease; }
            .sidebar.open { transform: translateX(0); box-shadow: 4px 0 24px rgba(0,0,0,0.08); }
            .mobile-topbar { display: flex; }
            .main-content { margin-left: 0; padding-top: var(--topbar-height); }
            .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.25); z-index: 99; }
            .sidebar-overlay.open { display: block; }
        }
    </style>
</head>
<body>

<div class="app-shell">

    {{-- ── Sidebar ── --}}
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-logo">
            <div class="sidebar-logo-mark">Employee</div>
            <div class="sidebar-logo-sub">HR Management</div>
        </div>

        <nav class="sidebar-nav">

            <div class="nav-section-label">Workspace</div>

            <a href="{{ route('employees.index') }}"
               class="nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m6-4.13a4 4 0 11-8 0 4 4 0 018 0zm6-4a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Employees
            </a>

            {{-- Add more nav items here as your app grows --}}
            <a href="#" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3M9 7h1m-1 4h1m4-4h1m-1 4h1M9 15h6"/>
                </svg>
                Departments
            </a>

            <a href="#" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Attendance
            </a>

            <a href="#" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Payroll
            </a>

            <div class="nav-section-label">Admin</div>

            <a href="#" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Reports
            </a>

            <a href="#" class="nav-item">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Settings
            </a>

        </nav>

        {{-- User footer --}}
        <div class="sidebar-footer">
            @auth
                <div class="sidebar-user">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">{{ ucfirst(auth()->user()->role ?? 'Staff') }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-logout">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Sign out
                    </button>
                </form>
            @endauth
        </div>

    </aside>

    {{-- ── Mobile overlay ── --}}
    <div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>

    {{-- ── Mobile topbar ── --}}
    <div class="mobile-topbar">
        <span class="mobile-logo">Emplo</span>
        <button class="mobile-menu-btn" onclick="toggleSidebar()">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    {{-- ── Main content ── --}}
    <div class="main-content">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="flash-success">
                <svg class="flash-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flash-error">
                <svg class="flash-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </div>

</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebar-overlay').classList.toggle('open');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebar-overlay').classList.remove('open');
    }
</script>

</body>
</html>