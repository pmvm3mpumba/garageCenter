@extends('layouts.admin.garage_admin_layout')

@section('title', 'Fournisseurs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Fournisseurs</h1>
        <p class="text-muted mb-0">Gérez les coordonnées de vos fournisseurs de pièces.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFournisseurModal">
        <i class="fe fe-plus-circle me-1"></i> Nouveau fournisseur
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nom du fournisseur</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Adresse</th>
                        <th>Pièces fournies</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fournisseurs as $fournisseur)
                    <tr>
                        <td class="fw-bold">{{ $fournisseur->nom_complet }}</td>
                        <td>{{ $fournisseur->telephone ?? '—' }}</td>
                        <td>{{ $fournisseur->email ?? '—' }}</td>
                        <td>{{ $fournisseur->adresse ?? '—' }}</td>
                        <td><span class="badge bg-info-subtle text-info-emphasis">{{ $fournisseur->pieces_count }} pièce(s)</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-secondary"><i class="fe fe-edit-2"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fe fe-briefcase fs-1 d-block mb-2"></i>
                            Aucun fournisseur enregistré.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $fournisseurs->links() }}
        </div>
    </div>
</div>

<!-- MODAL D'AJOUT RAPIDE FOURNISSEUR -->
<div class="modal fade" id="addFournisseurModal" tabindex="-1" aria-labelledby="addFournisseurLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="addFournisseurLabel">Ajouter un fournisseur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('admin.fournisseurs.store') }}" method="POST">
          @csrf
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label fw-medium">Nom / Raison sociale</label>
                  <input type="text" name="nom_complet" class="form-control" required>
              </div>
              <div class="row g-3">
                  <div class="col-md-6">
                      <label class="form-label fw-medium">Téléphone</label>
                      <input type="text" name="telephone" class="form-control">
                  </div>
                  <div class="col-md-6">
                      <label class="form-label fw-medium">Email</label>
                      <input type="email" name="email" class="form-control">
                  </div>
              </div>
              <div class="mt-3">
                  <label class="form-label fw-medium">Adresse</label>
                  <textarea name="adresse" rows="2" class="form-control"></textarea>
              </div>
          </div>
          <div class="modal-footer border-0">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
              <button type="submit" class="btn btn-primary">Enregistrer</button>
          </div>
      </form>
    </div>
  </div>
</div>
@endsection