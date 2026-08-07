@extends('layouts.admin.garage_admin_layout')

@section('title', 'Parc Véhicules')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Parc Véhicules</h1>
        <p class="text-muted mb-0">Tous les véhicules appartenant aux clients de votre garage.</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Véhicule</th>
                        <th>Plaque</th>
                        <th>Propriétaire (Client)</th>
                        <th>Kilométrage</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicules as $vehicule)
                    <tr>
                        <td class="fw-bold">{{ $vehicule->marque }} {{ $vehicule->modele }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $vehicule->plaque_immatriculation }}</span></td>
                        <td>{{ $vehicule->client->nom ?? 'N/A' }} {{ $vehicule->client->prenom ?? '' }}</td>
                        <td>{{ number_format($vehicule->kilometrage, 0, ',', ' ') }} km</td>
                        <td class="text-end">
                            <a href="{{ route('admin.clients.show', $vehicule->client_id) }}" class="btn btn-sm btn-outline-secondary">Voir fiche client</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fe fe-truck fs-1 d-block mb-2"></i>
                            Aucun véhicule enregistré pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $vehicules->links() }}
        </div>
    </div>
</div>
@endsection