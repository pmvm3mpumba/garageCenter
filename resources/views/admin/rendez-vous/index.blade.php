@extends('layouts.admin.garage_admin_layout')

@section('title', 'Rendez-vous')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Rendez-vous</h1>
        <p class="text-muted mb-0">Gérez les demandes de rendez-vous clients.</p>
    </div>
    <a href="{{ route('admin.rendez-vous.create') }}" class="btn btn-primary">
        <i class="fe fe-plus-circle me-1"></i> Créer un rendez-vous
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date & Heure</th>
                        <th>Client</th>
                        <th>Véhicule</th>
                        <th>Problème signalé</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rendezVous as $rdv)
                    <tr>
                        <td>
                            <div class="fw-bold text-primary">{{ \Carbon\Carbon::parse($rdv->date_souhaitee)->format('d/m/Y') }}</div>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($rdv->date_souhaitee)->format('H:i') }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $rdv->client->nom ?? 'N/A' }} {{ $rdv->client->prenom ?? '' }}</div>
                            <small class="text-muted">{{ $rdv->client->telephone ?? '' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $rdv->vehicule->plaque_immatriculation ?? '—' }}</span>
                            <small class="d-block text-muted mt-1">{{ $rdv->vehicule->marque ?? '' }} {{ $rdv->vehicule->modele ?? '' }}</small>
                        </td>
                        <td>
                            <span class="text-truncate d-inline-block" style="max-width: 150px;">
                                {{ $rdv->probleme_signale ?? $rdv->service_souhaite ?? 'Aucun détail' }}
                            </span>
                        </td>
                        <td>
                            @if($rdv->statut === 'ACCEPTE')
                                <span class="badge bg-success-subtle text-success-emphasis">Accepté</span>
                            @elseif($rdv->statut === 'EN_ATTENTE')
                                <span class="badge bg-warning-subtle text-warning-emphasis">En attente</span>
                            @elseif($rdv->statut === 'REFUSE')
                                <span class="badge bg-danger-subtle text-danger-emphasis">Refusé</span>
                            @else
                                <span class="badge bg-secondary">{{ $rdv->statut }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($rdv->statut === 'EN_ATTENTE')
                                <form action="{{ route('admin.rendez-vous.updateStatut', $rdv) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut" value="ACCEPTE">
                                    <button type="submit" class="btn btn-sm btn-success" title="Accepter"><i class="fe fe-check"></i></button>
                                </form>
                                <form action="{{ route('admin.rendez-vous.updateStatut', $rdv) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut" value="REFUSE">
                                    <button type="submit" class="btn btn-sm btn-danger" title="Refuser"><i class="fe fe-x"></i></button>
                                </form>
                            @else
                                <button class="btn btn-sm btn-outline-secondary"><i class="fe fe-eye"></i></button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fe fe-calendar fs-1 d-block mb-2"></i>
                            Aucun rendez-vous programmé.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $rendezVous->links() }}
        </div>
    </div>
</div>
@endsection