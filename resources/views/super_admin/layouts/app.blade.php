<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            min-height: 100vh;
            background-color: #1e293b;
        }
        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 10px 16px;
            display: block;
            border-radius: 6px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #334155;
            color: #fff;
        }
        .sidebar .brand {
            color: #fff;
            font-weight: bold;
            padding: 16px;
            font-size: 1.2rem;
            border-bottom: 1px solid #334155;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <nav class="sidebar p-3" style="width: 240px;">
        <div class="brand mb-3">🚗 GarageCenter</div>
        <a href="{{ route('super_admin.dashboard') }}" class="{{ request()->routeIs('super_admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('super_admin.garages.index') }}" class="{{ request()->routeIs('super_admin.garages.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Garages
        </a>
        <a href="{{ route('super_admin.plans.index') }}" class="{{ request()->routeIs('super_admin.plans.*') ? 'active' : '' }}">
            <i class="bi bi-card-checklist"></i> Plans d'abonnement
        </a>
        <a href="{{ route('super_admin.deposits.index') }}" class="{{ request()->routeIs('super_admin.deposits.*') ? 'active' : '' }}">
            <i class="bi bi-cash-coin"></i> Demandes de dépôt
        </a>
    </nav>

    <main class="flex-grow-1 p-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>