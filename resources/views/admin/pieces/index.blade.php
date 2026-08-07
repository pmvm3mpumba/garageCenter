@extends('layouts.admin.garage_admin_layout')

@section('title', 'Catalogue Pièces')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Catalogue Pièces</h1>
        <p class="text-muted mb-0">Stock disponible et alertes de rupture.</p>
    </div>
    <a href="{{ route('admin.pieces.create') }}" class="btn btn-primary">
        <i class="fe fe-plus-circle me-1"></i> Ajouter une pièce
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Référence</th>
                        <th>Nom de la pièce</th>
                        <th>Prix Unitaire</th>
                        <th>Stock Actuel</th>
                        <th>Seuil Alerte</th>
                        <th>Garantie</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pieces as $piece)
                    <tr>
                        <td class="fw-bold">{{ $piece->reference ?? '—' }}</td>
                        <td>{{ $piece->nom }}</td>
                        <td>{{ number_format($piece->prix_unitaire, 0, ',', ' ') }} BIF</td>
                        <td>
                            <span class="fw-bold fs-6 {{ ($piece->quantite_stock <= $piece->seuil_minimal) ? 'text-danger' : 'text-dark' }}">
                                {{ $piece->quantite_stock }} {{ $piece->unite }}(s)
                            </span>
                        </td>
                        <td>{{ $piece->seuil_minimal }}</td>
                        <td>{{ $piece->duree_garantie_mois ? $piece->duree_garantie_mois . ' mois' : '—' }}</td>
                        <td>
                            @if($piece->quantite_stock == 0)
                                <span class="badge bg-danger-subtle text-danger-emphasis">Rupture</span>
                            @elseif($piece->quantite_stock <= $piece->seuil_minimal)
                                <span class="badge bg-warning-subtle text-warning-emphasis">Alerte</span>
                            @else
                                <span class="badge bg-success-subtle text-success-emphasis">En stock</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-secondary"><i class="fe fe-edit-2"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fe fe-package fs-1 d-block mb-2"></i>
                            Aucune pièce dans le catalogue.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $pieces->links() }}
        </div>
    </div>
</div>
@endsection