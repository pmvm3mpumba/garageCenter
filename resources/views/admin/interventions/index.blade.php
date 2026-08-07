@extends('layouts.admin.garage_admin_layout')

@section('title', 'Interventions en cours')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h1 class="h2 fw-bold mb-1">Atelier & Interventions</h1>
    <p class="text-muted mb-0">Suivi des véhicules actuellement pris en charge.</p>
  </div>
  <a href="{{ route('admin.interventions.create-directe') }}" class="btn btn-primary">
    <i class="fe fe-plus-circle me-1"></i> Intervention directe
  </a>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>N° Fiche</th>
            <th>Type</th>
            <th>Client / Véhicule</th>
            <th>Description travaux</th>
            <th>Statut</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($interventions as $intervention)
            <tr>
              <td class="fw-bold">#INT-{{ str_pad($intervention->id, 5, '0', STR_PAD_LEFT) }}</td>
              <td>
                @if($intervention->type_intervention == 'DIRECTE')
                  <span class="badge bg-info-subtle text-info-emphasis">Directe</span>
                @elseif($intervention->type_intervention == 'PLANIFIEE')
                  <span class="badge bg-primary-subtle text-primary-emphasis">Planifiée</span>
                @else
                  <span class="badge bg-warning-subtle text-warning-emphasis">Garantie</span>
                @endif
              </td>
              <td>
                <div class="fw-semibold">{{ $intervention->user->nom ?? 'Client non enregistré' }}</div>
                <small class="text-muted">{{ $intervention->vehicle->marque ?? '' }} {{ $intervention->vehicle->plaque_immatriculation ?? '' }}</small>
              </td>
              <td class="text-truncate" style="max-width: 250px;">{{ $intervention->travaux_effectues }}</td>
              <td>
                @if($intervention->statut == 'EN_COURS')
                  <span class="badge bg-success-subtle text-success-emphasis"><i class="fe fe-loader me-1"></i>En cours</span>
                @else
                  <span class="badge bg-secondary">Planifiée</span>
                @endif
              </td>
              <td class="text-end">
                {{-- On simule un bouton pour plus tard --}}
                <button class="btn btn-sm btn-outline-primary" disabled>Gérer la fiche</button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">
                <i class="fe fe-tool fs-1 d-block mb-2"></i>
                Aucune intervention active dans l'atelier.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection