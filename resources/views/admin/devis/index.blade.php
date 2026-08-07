@extends('layouts.admin.garage_admin_layout')

@section('title', 'Devis Clients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Devis</h1>
        <p class="text-muted mb-0">Devis établis pour les réparations et interventions.</p>
    </div>
    <a href="{{ route('admin.devis.create') }}" class="btn btn-primary"><i class="fe fe-file-plus me-1"></i> Nouveau devis</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>N° Devis</th>
                        <th>Client</th>
                        <th>Véhicule</th>
                        <th>Montant Total</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($devis as $d)
                    <tr>
                        <td class="fw-bold">#DEV-{{ str_pad($d->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $d->client->nom ?? 'N/A' }} {{ $d->client->prenom ?? '' }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $d->vehicule->plaque_immatriculation ?? '—' }}</span>
                        </td>
                        <td class="fw-bold">{{ number_format($d->montant_total_estime, 0, ',', ' ') }} BIF</td>
                        <td>
                            @if($d->statut === 'ACCEPTE')
                                <span class="badge bg-success-subtle text-success-emphasis">Accepté</span>
                            @elseif($d->statut === 'EN_ATTENTE')
                                <span class="badge bg-warning-subtle text-warning-emphasis">En attente</span>
                            @elseif($d->statut === 'REFUSE')
                                <span class="badge bg-danger-subtle text-danger-emphasis">Refusé</span>
                            @elseif($d->statut === 'MODIFICATION_DEMANDEE')
                                <span class="badge bg-info-subtle text-info-emphasis">Modification demandée</span>
                            @endif
                        </td>
                        <td>{{ $d->created_at->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <a href="#" class="btn btn-sm btn-outline-primary">Voir détail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fe fe-file-text fs-1 d-block mb-2"></i>
                            Aucun devis généré pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $devis->links() }}
        </div>
    </div>
</div>
@endsection