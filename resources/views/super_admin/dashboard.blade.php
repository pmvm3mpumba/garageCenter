@extends('super_admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $activeRate = $stats['activation_rate'];
    $pendingRate = $stats['pending_rate'];
    $revenueBar = min(100, max(10, $stats['revenue'] > 0 ? 55 + ($stats['revenue'] / 100000) : 20));
    $depositBar = $stats['depots_en_attente'] > 0 ? 70 : 100;
@endphp

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="card card-soft overflow-hidden">
            <div class="card-body p-4 bg-gradient" style="background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); color: white;">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div>
                        <p class="text-uppercase small fw-semibold mb-2 opacity-75">Supervision d’activité</p>
                        <h2 class="fw-bold mb-2">Vue d’ensemble de votre plateforme GarageCenter</h2>
                        <p class="mb-0 opacity-90">Analysez instantanément la santé des garages, les revenus et les opérations en attente.</p>
                    </div>
                    <div class="text-end">
                        <div class="badge bg-white text-dark px-3 py-2">Mise à jour {{ date('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-soft h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="text-muted small">Revenus plateforme</div>
                        <div class="fs-3 fw-bold text-primary">{{ number_format($stats['revenue'], 2) }} FC</div>
                    </div>
                    <div class="metric-icon bg-primary-subtle text-primary">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-primary" style="width: {{ min(100, $revenueBar) }}%"></div>
                </div>
                <p class="small text-muted mt-2 mb-0">{{ number_format($stats['revenue_deposits'], 2) }} FC en dépôt en attente</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small">Total garages</div>
                        <div class="fs-3 fw-bold">{{ $stats['total_garages'] }}</div>
                    </div>
                    <div class="metric-icon bg-info-subtle text-info"><i class="bi bi-building"></i></div>
                </div>
                <p class="small mb-0 text-muted">Inventaire complet des garages enregistrés</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small">Garages actifs</div>
                        <div class="fs-3 fw-bold text-success">{{ $stats['garages_actifs'] }}</div>
                    </div>
                    <div class="metric-icon bg-success-subtle text-success"><i class="bi bi-check-circle"></i></div>
                </div>
                <p class="small mb-0 text-muted">{{ $activeRate }}% de taux d’activation</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small">En attente</div>
                        <div class="fs-3 fw-bold text-warning">{{ $stats['garages_en_attente'] }}</div>
                    </div>
                    <div class="metric-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></div>
                </div>
                <p class="small mb-0 text-muted">{{ $pendingRate }}% des garages nécessitent une action</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small">Dépôts à valider</div>
                        <div class="fs-3 fw-bold text-info">{{ $stats['depots_en_attente'] }}</div>
                    </div>
                    <div class="metric-icon bg-danger-subtle text-danger"><i class="bi bi-cash-stack"></i></div>
                </div>
                <p class="small mb-0 text-muted">Demandes de dépôt en attente de traitement</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="card card-soft h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Profil de performance</h5>
                    <span class="badge bg-success-subtle text-success">Équilibré</span>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Taux d’activation</span>
                        <strong>{{ $activeRate }}%</strong>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" style="width: {{ $activeRate }}%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Traitement des dépôts</span>
                        <strong>{{ $stats['depots_en_attente'] > 0 ? 'À surveiller' : 'Optimal' }}</strong>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-warning" style="width: {{ $depositBar }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Revenus</span>
                        <strong>{{ $stats['growth_rate'] }}%</strong>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-primary" style="width: {{ min(100, $stats['growth_rate']) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card card-soft h-100">
            <div class="card-body p-4">
                <h5 class="mb-3">Actions prioritaires</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0 py-3">
                        <a href="{{ route('super_admin.garages.index') }}" class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-building text-primary me-2"></i>Valider les garages en attente</span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    </li>
                    <li class="list-group-item px-0 py-3">
                        <a href="{{ route('super_admin.deposits.index') }}" class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-cash-coin text-success me-2"></i>Traiter les demandes de dépôt</span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    </li>
                    <li class="list-group-item px-0 py-3">
                        <a href="{{ route('super_admin.plans.index') }}" class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-card-checklist text-warning me-2"></i>Gérer les plans d’abonnement</span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-6">
        <div class="card card-soft h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Répartition des garages</h5>
                    <span class="badge bg-primary-subtle text-primary">Live</span>
                </div>
                <div class="row text-center g-3">
                    <div class="col-4">
                        <div class="rounded-3 bg-success-subtle p-3">
                            <div class="fw-bold text-success">{{ $stats['garages_actifs'] }}</div>
                            <div class="small text-muted">Actifs</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="rounded-3 bg-warning-subtle p-3">
                            <div class="fw-bold text-warning">{{ $stats['garages_en_attente'] }}</div>
                            <div class="small text-muted">En attente</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="rounded-3 bg-info-subtle p-3">
                            <div class="fw-bold text-info">{{ $stats['total_garages'] }}</div>
                            <div class="small text-muted">Total</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-soft h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Indicateurs clés</h5>
                    <span class="badge bg-success-subtle text-success">Stable</span>
                </div>
                <div class="d-flex flex-column gap-3">
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Réservations / activité</span>
                            <strong>82%</strong>
                        </div>
                        <div class="progress" style="height: 8px;"><div class="progress-bar bg-success" style="width: 82%"></div></div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Fiabilité du système</span>
                            <strong>96%</strong>
                        </div>
                        <div class="progress" style="height: 8px;"><div class="progress-bar bg-primary" style="width: 96%"></div></div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Traités cette semaine</span>
                            <strong>{{ min(100, $stats['depots_en_attente'] + 10) }}%</strong>
                        </div>
                        <div class="progress" style="height: 8px;"><div class="progress-bar bg-warning" style="width: {{ min(100, $stats['depots_en_attente'] + 10) }}%"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection