@extends('layouts.admin.garage_admin_layout')

@section('title', 'Fiche Client')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('admin.clients.index') }}" class="btn btn-sm btn-outline-secondary mb-2"><i class="fe fe-arrow-left me-1"></i> Retour</a>
        <h1 class="h2 fw-bold mb-0">{{ $client->nom }} {{ $client->prenom }}</h1>
        <p class="text-muted mb-0">{{ $client->email }} | {{ $client->telephone ?? 'N/A' }}</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Véhicules enregistrés par ce client</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Véhicule</th>
                    <th>Plaque</th>
                    <th>Année</th>
                    <th>Kilométrage</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicules as $vehicule)
                <tr>
                    <td class="fw-bold">{{ $vehicule->marque }} {{ $vehicule->modele }}</td>
                    <td><span class="badge bg-light text-dark border">{{ $vehicule->plaque_immatriculation }}</span></td>
                    <td>{{ $vehicule->annee ?? '—' }}</td>
                    <td>{{ number_format($vehicule->kilometrage, 0, ',', ' ') }} km</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">
                        Ce client n'a pas encore enregistré de véhicule dans son espace.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection