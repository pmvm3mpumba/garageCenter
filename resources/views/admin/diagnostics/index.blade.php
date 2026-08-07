@extends('layouts.admin.garage_admin_layout')

@section('title', 'Diagnostics')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Diagnostics</h1>
        <p class="text-muted mb-0">Bilans techniques réalisés dans l'atelier.</p>
    </div>
    <a href="{{ route('admin.diagnostics.create') }}" class="btn btn-primary"><i class="fe fe-plus-circle me-1"></i> Nouveau diagnostic</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>N° Diag</th>
                        <th>Véhicule</th>
                        <th>Client</th>
                        <th>Constat</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($diagnostics as $diag)
                    <tr>
                        <td class="fw-bold">#D-{{ str_pad($diag->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $diag->vehicule->plaque_immatriculation ?? '—' }}</span>
                            <small class="d-block text-muted mt-1">{{ $diag->vehicule->marque ?? '' }} {{ $diag->vehicule->modele ?? '' }}</small>
                        </td>
                        <td>{{ $diag->vehicule->client->nom ?? 'N/A' }} {{ $diag->vehicule->client->prenom ?? '' }}</td>
                        <td>
                            <span class="text-truncate d-inline-block" style="max-width: 200px;">{{ $diag->constat }}</span>
                        </td>
                        <td>{{ $diag->created_at->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <a href="#" class="btn btn-sm btn-outline-secondary"><i class="fe fe-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fe fe-clipboard fs-1 d-block mb-2"></i>
                            Aucun diagnostic enregistré.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $diagnostics->links() }}
        </div>
    </div>
</div>
@endsection