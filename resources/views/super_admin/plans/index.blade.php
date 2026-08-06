@extends('super_admin.layouts.app')

@section('title', 'Plans d\'abonnement')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-1">Plans d’abonnement</h2>
        <p class="text-muted mb-0">Pilotez les offres disponibles et leur visibilité sur la plateforme.</p>
    </div>
    <a href="{{ route('super_admin.plans.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Nouveau plan
    </a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Plans actifs</div>
                        <div class="fs-3 fw-bold text-success">{{ $plans->where('actif', true)->count() }}</div>
                    </div>
                    <div class="metric-icon bg-success-subtle text-success"><i class="bi bi-rocket-takeoff"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Plans inactifs</div>
                        <div class="fs-3 fw-bold text-secondary">{{ $plans->where('actif', false)->count() }}</div>
                    </div>
                    <div class="metric-icon bg-secondary-subtle text-secondary"><i class="bi bi-slash-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-soft">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Nom</th><th>Prix</th><th>Durée</th><th>Statut</th><th>Actions</th></tr>
                </thead>
                <tbody>
                @foreach($plans as $plan)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $plan->nom }}</div>
                            <div class="small text-muted">Offre commerciale</div>
                        </td>
                        <td>{{ number_format($plan->prix, 2) }} FC</td>
                        <td>{{ $plan->duree_jours }} jours</td>
                        <td>
                            <span class="badge bg-{{ $plan->actif ? 'success' : 'secondary' }}">
                                {{ $plan->actif ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('super_admin.plans.edit', $plan) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                                <form action="{{ route('super_admin.plans.destroy', $plan) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer ce plan ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection