@extends('super_admin.layouts.app')

@section('title', 'Détail garage')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <a href="{{ route('super_admin.garages.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Retour à la liste
    </a>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-{{ $garage->statut === 'ACTIF' ? 'success' : ($garage->statut === 'SUSPENDU' ? 'danger' : 'warning') }} px-3 py-2">
            {{ $garage->statut ?? 'EN_ATTENTE' }}
        </span>
        <span class="badge bg-light text-dark">Garage #{{ $garage->id }}</span>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="card card-soft h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                    <div>
                        <h3 class="mb-1">{{ $garage->nom }}</h3>
                        <p class="text-muted mb-0">Fiche détaillée du garage</p>
                    </div>
                    <div class="metric-icon bg-primary-subtle text-primary"><i class="bi bi-building"></i></div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <div class="small text-muted">Email</div>
                            <div class="fw-semibold">{{ $garage->email }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <div class="small text-muted">Téléphone</div>
                            <div class="fw-semibold">{{ $garage->telephone ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <div class="small text-muted">Adresse</div>
                            <div class="fw-semibold">{{ $garage->adresse ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <div class="small text-muted">Responsable</div>
                            <div class="fw-semibold">{{ $garage->responsable ?? '—' }}</div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 border rounded p-3">
                    <div class="small text-muted mb-1">Informations complémentaires</div>
                    <div>{{ $garage->informations_complementaires ?? 'Aucune information supplémentaire renseignée.' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-soft h-100">
            <div class="card-body p-4">
                <h5 class="mb-3">Portefeuille</h5>
                @if($garage->wallet)
                    <div class="fs-2 fw-bold text-primary mb-2">{{ number_format($garage->wallet->balance, 2) }} FC</div>
                    <p class="text-muted mb-0">Solde actuel du garage</p>
                @else
                    <p class="text-muted mb-0">Aucun portefeuille associé</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="card card-soft h-100">
            <div class="card-body p-4">
                <h5 class="mb-3">Abonnements</h5>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr><th>Plan</th><th>Début</th><th>Fin</th><th>Statut</th></tr>
                        </thead>
                        <tbody>
                        @forelse($garage->subscriptions as $sub)
                            <tr>
                                <td>{{ $sub->plan->nom ?? '—' }}</td>
                                <td>{{ $sub->date_debut ?? '—' }}</td>
                                <td>{{ $sub->date_fin ?? '—' }}</td>
                                <td><span class="badge bg-info">{{ $sub->statut ?? '—' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted py-3">Aucun abonnement</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card card-soft h-100">
            <div class="card-body p-4">
                <h5 class="mb-3">Résumé opérationnel</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0 py-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Statut</span>
                            <strong>{{ $garage->statut ?? 'EN_ATTENTE' }}</strong>
                        </div>
                    </li>
                    <li class="list-group-item px-0 py-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Dernière activité</span>
                            <strong>{{ $garage->updated_at ? $garage->updated_at->format('d/m/Y') : '—' }}</strong>
                        </div>
                    </li>
                    <li class="list-group-item px-0 py-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Date d’inscription</span>
                            <strong>{{ $garage->created_at ? $garage->created_at->format('d/m/Y') : '—' }}</strong>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection