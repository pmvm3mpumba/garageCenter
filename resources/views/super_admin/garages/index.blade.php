@extends('super_admin.layouts.app')

@section('title', 'Garages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-1">Gestion des garages</h2>
        <p class="text-muted mb-0">Consultez l’état des garages, leurs informations clés et leur niveau d’activation.</p>
    </div>
    <div class="badge bg-primary-subtle text-primary px-3 py-2">{{ $garages->count() }} garages référencés</div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-4">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Garages actifs</div>
                        <div class="fs-3 fw-bold text-success">{{ $garages->where('statut', 'ACTIF')->count() }}</div>
                    </div>
                    <div class="metric-icon bg-success-subtle text-success"><i class="bi bi-check2-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">En attente</div>
                        <div class="fs-3 fw-bold text-warning">{{ $garages->where('statut', 'EN_ATTENTE')->count() }}</div>
                    </div>
                    <div class="metric-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Suspendus</div>
                        <div class="fs-3 fw-bold text-danger">{{ $garages->where('statut', 'SUSPENDU')->count() }}</div>
                    </div>
                    <div class="metric-icon bg-danger-subtle text-danger"><i class="bi bi-slash-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-soft">
    <div class="card-body">
        @if($garages->isEmpty())
            <div class="alert alert-info mb-0">Aucun garage pour le moment.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Garage</th>
                            <th>Contact</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($garages as $garage)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $garage->nom }}</div>
                                    <div class="small text-muted">{{ $garage->adresse ?? 'Adresse non renseignée' }}</div>
                                </td>
                                <td>
                                    <div>{{ $garage->email }}</div>
                                    <div class="small text-muted">{{ $garage->telephone ?? 'Téléphone non renseigné' }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $garage->statut === 'ACTIF' ? 'success' : ($garage->statut === 'SUSPENDU' ? 'danger' : 'warning') }}">
                                        {{ $garage->statut ?? 'EN_ATTENTE' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('super_admin.garages.show', $garage) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Voir
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
