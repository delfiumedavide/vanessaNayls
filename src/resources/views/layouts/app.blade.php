<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VanessaNayls') — Gestionale</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --vn-primary: #c2185b;
            --vn-primary-light: #f8bbd0;
            --vn-primary-dark: #880e4f;
            --vn-sidebar-bg: #2d1b2e;
            --vn-sidebar-text: #f3e5f5;
            --vn-sidebar-hover: rgba(194,24,91,0.25);
            --vn-sidebar-active: var(--vn-primary);
        }

        body {
            background: #f9f4f6;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar */
        #sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--vn-sidebar-bg);
            color: var(--vn-sidebar-text);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        #sidebar .brand {
            padding: 1.5rem 1.2rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        #sidebar .brand h5 {
            color: var(--vn-primary-light);
            margin: 0;
            font-weight: 700;
            font-size: 1.1rem;
        }

        #sidebar .brand small {
            color: rgba(255,255,255,0.5);
            font-size: 0.75rem;
        }

        #sidebar .nav-section {
            padding: 0.8rem 1rem 0.3rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.35);
        }

        #sidebar .nav-link {
            color: var(--vn-sidebar-text);
            padding: 0.55rem 1.2rem;
            border-radius: 8px;
            margin: 1px 8px;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            transition: background 0.15s;
        }

        #sidebar .nav-link:hover {
            background: var(--vn-sidebar-hover);
            color: #fff;
        }

        #sidebar .nav-link.active {
            background: var(--vn-primary);
            color: #fff;
        }

        #sidebar .nav-link i {
            font-size: 1rem;
            width: 20px;
            text-align: center;
        }

        /* Main content */
        #main {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #f0e4ea;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .page-content {
            padding: 1.5rem;
        }

        /* Cards */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.2rem 1.5rem;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            border-left: 4px solid var(--vn-primary);
        }

        .stat-card .value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--vn-primary-dark);
        }

        .stat-card .label {
            color: #888;
            font-size: 0.82rem;
        }

        /* Table */
        .table th {
            background: #fdf0f5;
            color: var(--vn-primary-dark);
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Badge stati */
        .badge-confermato { background: #fff3cd; color: #856404; }
        .badge-completato { background: #d1e7dd; color: #0f5132; }
        .badge-annullato  { background: #f8d7da; color: #842029; }

        /* Form cards */
        .form-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }

        .btn-primary {
            background: var(--vn-primary);
            border-color: var(--vn-primary);
        }

        .btn-primary:hover {
            background: var(--vn-primary-dark);
            border-color: var(--vn-primary-dark);
        }

        @media (max-width: 768px) {
            #sidebar { display: none; }
            #main { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav id="sidebar">
    <div class="brand">
        <h5><i class="bi bi-stars me-1"></i> VanessaNayls</h5>
        <small>Gestionale Onicotecnica</small>
    </div>

    <div class="mt-2">
        <div class="nav-section">Generale</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house"></i> Dashboard
        </a>

        <div class="nav-section">Clienti</div>
        <a href="{{ route('clienti.index') }}" class="nav-link {{ request()->routeIs('clienti.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Anagrafica
        </a>
        <a href="{{ route('appuntamenti.index') }}" class="nav-link {{ request()->routeIs('appuntamenti.*') ? 'active' : '' }}">
            <i class="bi bi-calendar3"></i> Appuntamenti
        </a>

        <div class="nav-section">Finanze</div>
        <a href="{{ route('finanze.incassi') }}" class="nav-link {{ request()->routeIs('finanze.incassi*') ? 'active' : '' }}">
            <i class="bi bi-arrow-down-circle"></i> Incassi
        </a>
        <a href="{{ route('finanze.uscite') }}" class="nav-link {{ request()->routeIs('finanze.uscite*') ? 'active' : '' }}">
            <i class="bi bi-arrow-up-circle"></i> Uscite
        </a>
        <a href="{{ route('finanze.utili') }}" class="nav-link {{ request()->routeIs('finanze.utili') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow"></i> Utili
        </a>
    </div>

    <div class="mt-auto p-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-left"></i> Esci
            </button>
        </form>
    </div>
</nav>

<!-- Main -->
<div id="main">
    <div class="topbar">
        <span class="text-muted fw-semibold">@yield('page-title')</span>
        <span class="text-muted" style="font-size:0.85rem;">
            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
        </span>
    </div>

    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
