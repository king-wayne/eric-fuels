<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Eric Fuels ERP')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mini.css/3.0.1/mini-default.min.css" integrity="sha512-iSGzGf5D7pgWLPB6NSVw7N2qH9eQQOa1L/6z9l3n3/HfiYO7c52hyUzSP99vEesTfwK6mHnfEVjJVGNPyVoN5g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            background: #f3f7fb;
            min-height: 100vh;
            color: #111827;
        }
        header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.25rem;
            background: #0f172a;
            color: #f8fafc;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        header .brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: #38bdf8;
            text-decoration: none;
        }
        header nav {
            display: none;
        }
        main.container {
            max-width: 100%;
            width: 100%;
            padding: 0;
            margin: 0;
        }
        /* App shell: fixed full-height sidebar and main content */
        .app-shell {
            position: relative;
            width: 100%;
            box-sizing: border-box;
        }
        .app-sidebar {
            position: fixed;
            top: 64px; /* below header */
            left: 0;
            bottom: 0;
            width: 260px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            background: linear-gradient(180deg,#071028 0%,#081428 60%);
            box-shadow: 6px 0 24px rgba(2,6,23,.35);
            z-index: 30;
            box-sizing: border-box;
            color: #dbeafe;
            overflow-y: auto;
        }
        .app-main {
            margin-left: 280px; /* leave space for sidebar */
            padding: 1.5rem;
            transition: all .32s ease;
            box-sizing: border-box;
        }
        .sidebar-panel {
            background: rgba(255,255,255,.02);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,.03);
            border-radius: 1rem;
            padding: 0.5rem;
        }
        .sidebar-title {
            margin: 0 0 .5rem;
            color: #94a3b8;
            font-size: .85rem;
            font-weight: 700;
            padding-left: .6rem;
        }
        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: .35rem;
        }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: .8rem;
            padding: .9rem 1rem;
            color: #e6f6ff;
            border-radius: .85rem;
            text-decoration: none;
            transition: transform .18s ease, background .22s ease, color .18s ease;
            font-size: .95rem;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }
        .sidebar-nav a .icon { width: 18px; height: 18px; display:inline-flex; align-items:center; justify-content:center; opacity:.96; line-height: 0; }
        .sidebar-nav a .icon svg,
        .quick-action .qa-icon svg { width: 18px; height: 18px; max-width: 18px; max-height: 18px; display: block; stroke: currentColor; }
        .sidebar-nav a:focus-visible { outline: 3px solid rgba(56,189,248,.14); outline-offset: 3px; border-radius: .85rem; }
        .sidebar-nav a .label { display: inline-block; }
        .sidebar-nav a::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: rgba(255,255,255,.06);
            display: inline-block;
            margin-left: 4px;
            transform: translateX(-6px);
            transition: transform .22s ease, background .22s ease;
        }
        .sidebar-nav a:hover {
            transform: translateX(6px);
            color: #ffffff;
            background: linear-gradient(90deg, rgba(14,165,233,.09), rgba(2,132,199,.06));
        }
        .sidebar-nav a:hover::before {
            transform: translateX(0);
            background: #38bdf8;
        }
        .sidebar-nav a.active {
            background: linear-gradient(90deg, rgba(56,189,248,.14), rgba(2,132,199,.12));
            color: #ffffff;
            box-shadow: inset 4px 0 0 0 #06b6d4;
        }
        @media (max-width: 960px) {
            .app-shell {
                grid-template-columns: 1fr;
                padding: 1rem;
            }
            .app-sidebar {
                position: relative;
                top: auto;
                width: 100%;
                max-height: none;
                overflow: visible;
                margin-bottom: 1rem;
            }
            .app-main {
                margin-left: 0;
            }
        }
        .page-title {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 1rem;
            align-items: flex-start;
            margin-bottom: 1.25rem;
        }
        .page-title h1 {
            margin: 0;
            font-size: 1.95rem;
        }
        .action-bar {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            margin-bottom: 1.5rem;
        }
        .action-bar a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .75rem 1.1rem;
            border-radius: .85rem;
            background: linear-gradient(90deg,#06b6d4,#0284c7);
            color: #06283d;
            text-decoration: none;
            transition: transform .15s ease, background .15s ease;
            font-weight: 600;
        }
        .action-bar a:hover {
            transform: translateY(-1px);
            background: linear-gradient(90deg,#38bdf8,#0284c7);
        }
        .page-title .muted {
            margin-top: .35rem;
            color: #6b7280;
            font-size: .95rem;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .dashboard-shell {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 1.5rem;
        }
        .dashboard-sidebar {
            display: grid;
            gap: 1rem;
        }
        .dashboard-main {
            display: grid;
            gap: 1.5rem;
        }
        .sidebar-card {
            padding: 1rem;
        }
        .chart-card {
            padding-bottom: 1rem;
        }
        .bar-chart {
            display: grid;
            gap: .75rem;
            margin-top: 1rem;
        }
        .bar-row {
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: .75rem;
            align-items: center;
        }
        .bar-label {
            min-width: 50px;
            color: #475569;
            font-size: .9rem;
        }
        .bar-track {
            background: #e2e8f0;
            border-radius: 999px;
            height: 1rem;
            overflow: hidden;
        }
        .bar-fill {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, #0ea5e9 0%, #0284c7 100%);
        }
        .bar-value {
            min-width: 70px;
            text-align: right;
            color: #334155;
            font-size: .9rem;
            font-weight: 700;
        }
        @media (max-width: 960px) {
            .dashboard-shell {
                grid-template-columns: 1fr;
            }
        }
        .card {
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 18px 45px rgba(15,23,42,.06);
            padding: 1.35rem;
        }
        .card.full-width {
            grid-column: 1 / -1;
        }
        .metric {
            margin: .5rem 0 0;
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
        }
        .card h3,
        .card h4 {
            margin-top: 0;
            margin-bottom: .75rem;
            color: #0f172a;
        }
        .table-wrapper {
            overflow-x: auto;
            background: #ffffff;
            border-radius: 1rem;
            padding: 1rem;
            box-shadow: 0 18px 45px rgba(15,23,42,.05);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }
        table th,
        table td {
            padding: 1rem .9rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }
        table th {
            color: #334155;
            font-weight: 700;
            font-size: .95rem;
        }
        table tbody tr:hover {
            background: rgba(56,189,248,.05);
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .35rem .75rem;
            border-radius: 999px;
            font-size: .85rem;
            font-weight: 700;
            color: #ffffff;
        }
        .status-active { background: #16a34a; }
        .status-inactive { background: #6b7280; }
        .form-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        }
        .form-grid .full-width {
            grid-column: 1 / -1;
        }
        .form-grid label {
            font-weight: 600;
            margin-bottom: .35rem;
        }
        .form-grid input,
        .form-grid select,
        .form-grid textarea {
            width: 100%;
            border-radius: .75rem;
            border: 1px solid #d1d5db;
            padding: .9rem 1rem;
            box-sizing: border-box;
            background: #f8fafc;
        }
        .form-grid textarea {
            min-height: 120px;
            resize: vertical;
        }
        button.primary,
        a.secondary {
            border: none;
            background: #0284c7;
            color: #ffffff;
            padding: .85rem 1.25rem;
            border-radius: .85rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform .15s ease, background .15s ease;
        }
        a.secondary {
            background: #e2e8f0;
            color: #0f172a;
        }
        button.primary:hover,
        a.secondary:hover {
            transform: translateY(-1px);
        }
        .notice {
            border-radius: 1rem;
            padding: 1rem 1.1rem;
            margin-bottom: 1rem;
        }
        .notice.success {
            background: #dcfce7;
            color: #166534;
        }
        .notice.error {
            background: #fee2e2;
            color: #991b1b;
        }
        .link-button {
            border: none;
            background: transparent;
            color: #0284c7;
            cursor: pointer;
            font: inherit;
            padding: 0;
        }
        .report-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: .6rem;
            margin-top: .5rem;
        }
        .quick-action {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            width: 100%;
            padding: .8rem 1rem;
            border-radius: .75rem;
            background: linear-gradient(90deg,#0ea5e9 0%,#0369a1 100%);
            color: #042c3b;
            text-decoration: none;
            font-weight: 700;
            box-shadow: 0 8px 22px rgba(3,105,161,.12);
            transform: translateY(0);
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease, background .18s ease;
        }
        .quick-action:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 34px rgba(3,105,161,.18);
            filter: saturate(1.08);
            background: linear-gradient(90deg,#38bdf8 0%,#0284c7 100%);
        }
        .quick-action .qa-icon { width: 18px; height: 18px; display:inline-flex; align-items:center; justify-content:center; color: rgba(255,255,255,.95); }
        .quick-action .qa-icon svg { width: 18px; height: 18px; }
        .quick-action.pulse {
            animation: pulse 2.6s infinite ease-in-out 0.6s;
        }
        @keyframes pulse {
            0% { box-shadow: 0 6px 18px rgba(14,165,233,.08); }
            50% { box-shadow: 0 24px 40px rgba(14,165,233,.12); transform: translateY(-2px); }
            100% { box-shadow: 0 6px 18px rgba(14,165,233,.08); transform: translateY(0); }
        }
        .report-list li {
            padding: .45rem 0;
            border-bottom: 1px solid #e2e8f0;
            color: #cbd5e1;
        }
        .report-list li:last-child {
            border-bottom: none;
        }
        /* simple page transition helpers */
        body.preload .app-main { opacity: 0; transform: translateY(6px); }
        .page-exit { opacity: 0 !important; transform: translateY(6px) !important; transition: opacity .28s ease, transform .28s ease; }
    </style>
    <script>
        // Page transition: add preload class then remove to animate on load
        document.documentElement.classList.add('preload');
        window.addEventListener('DOMContentLoaded', function () {
            setTimeout(()=> document.documentElement.classList.remove('preload'), 10);
        });

        // Intercept sidebar nav clicks for a quick exit animation and support keyboard activation
        function handleNavActivation(href) {
            if (!href) return;
            document.querySelector('.app-main').classList.add('page-exit');
            setTimeout(function () { window.location.href = href; }, 260);
        }

        document.addEventListener('click', function (e) {
            const a = e.target.closest && e.target.closest('.sidebar-nav a');
            if (!a) return;
            const href = a.getAttribute('href');
            if (!href || href.startsWith('#') || a.classList.contains('active')) return;
            e.preventDefault();
            handleNavActivation(href);
        });

        // Allow Enter/Space to activate links when focused for accessibility
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            const active = document.activeElement;
            if (!active) return;
            if (active.matches && active.matches('.sidebar-nav a')) {
                const href = active.getAttribute('href');
                if (!href || href.startsWith('#') || active.classList.contains('active')) return;
                e.preventDefault();
                handleNavActivation(href);
            }
        });
    </script>
</head>
<body>
<header>
    <a class="brand" href="{{ route('dashboard') }}">Eric Fuels ERP</a>
</header>
<div class="app-shell">
    <aside class="app-sidebar">
        <div class="sidebar-panel">
            <p class="sidebar-title">Navigation</p>
            <nav class="sidebar-nav" role="navigation" aria-label="Main navigation">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : '' }}">
                    <span class="icon"><!-- home -->
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 10.5L12 4l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10.5z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="label">Dashboard</span>
                </a>
                <a href="{{ route('stations.index') }}" class="{{ request()->routeIs('stations.*') ? 'active' : '' }}">
                    <span class="icon"><!-- map-pin -->
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 21s8-5.5 8-11a8 8 0 1 0-16 0c0 5.5 8 11 8 11z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="label">Stations</span>
                </a>
                <a href="{{ route('fuels.index') }}" class="{{ request()->routeIs('fuels.*') ? 'active' : '' }}">
                    <span class="icon"><!-- droplet -->
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2.69s5 4.5 5 8.5a5 5 0 1 1-10 0c0-4 5-8.5 5-8.5z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="label">Fuel</span>
                </a>
                <a href="{{ route('sales.index') }}" class="{{ request()->routeIs('sales.*') ? 'active' : '' }}">
                    <span class="icon"><!-- sale -->
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 7v10a2 2 0 0 0 2 2h14" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="label">Sales</span>
                </a>
                <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">
                    <span class="icon"><!-- users -->
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17 21v-2a4 4 0 0 0-4-4H11a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M23 21v-2a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="label">Employees</span>
                </a>
                <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
                    <span class="icon"><!-- customer -->
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="8" r="3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="label">Customers</span>
                </a>
                <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                    <span class="icon"><!-- truck -->
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="1" y="3" width="15" height="13" rx="2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 8h5v6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="7.5" cy="18.5" r="1.5" stroke="currentColor" stroke-width="1.4"/><circle cx="18.5" cy="18.5" r="1.5" stroke="currentColor" stroke-width="1.4"/></svg>
                    </span>
                    <span class="label">Suppliers</span>
                </a>
                <a href="{{ route('purchases.index') }}" class="{{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                    <span class="icon"><!-- purchase -->
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 12h8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="label">Purchases</span>
                </a>
                <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <span class="icon"><!-- report -->
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 15V8a2 2 0 0 0-2-2H7L3 8v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 6v6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="label">Reports</span>
                </a>
            </nav>
        </div>
    </aside>

    <main class="app-main">
        <div class="container">
            @if(session('success'))
        <div class="notice success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="notice error">
            <strong>There are some issues:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
        </div>
    </main>
</div>
</body>
</html>
