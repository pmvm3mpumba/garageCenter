<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
            color: #0f172a;
        }
        .sidebar {
            min-height: 100vh;
            width: 280px;
            background: linear-gradient(180deg, #0f172a 0%, #111827 100%);
            border-right: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 10px;
            margin-bottom: 6px;
            transition: all 0.2s ease;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }
        .sidebar .brand {
            color: #fff;
            font-weight: 700;
            padding: 18px 12px;
            font-size: 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 18px;
        }
        .topbar {
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(15,23,42,0.06);
        }
        .card-soft {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }
        .metric-icon {
            width: 48px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <nav class="sidebar p-3">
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

    <div class="flex-grow-1 d-flex flex-column">
        <header class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1">@yield('title', 'Dashboard')</h4>
                <p class="text-muted mb-0">Gestion centralisée et supervision de la plateforme</p>
            </div>
            <div class="badge bg-success-subtle text-success px-3 py-2">
                <i class="bi bi-circle-fill me-2"></i> Système opérationnel
            </div>
        </header>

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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>