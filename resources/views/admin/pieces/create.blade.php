@extends('layouts.admin.garage_admin_layout')

@section('title', 'Ajouter une Pièce')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Enregistrer une nouvelle pièce</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.pieces.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Nom de la pièce *</label>
                            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" required value="{{ old('nom') }}">
                            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Référence interne</label>
                            <input type="text" name="reference" class="form-control" value="{{ old('reference') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Prix unitaire (BIF) *</label>
                            <input type="number" name="prix_unitaire" class="form-control" required min="0" value="{{ old('prix_unitaire', 0) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Unité *</label>
                            <select name="unite" class="form-select">
                                <option value="unite">Unité</option>
                                <option value="litre">Litre</option>
                                <option value="metre">Mètre</option>
                                <option value="boite">Boîte</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Durée garantie (mois)</label>
                            <input type="number" name="duree_garantie_mois" class="form-control" min="0" value="{{ old('duree_garantie_mois') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Quantité en stock *</label>
                            <input type="number" name="quantite_stock" class="form-control" required min="0" value="{{ old('quantite_stock', 0) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Seuil d'alerte minimal *</label>
                            <input type="number" name="seuil_minimal" class="form-control" required min="0" value="{{ old('seuil_minimal', 5) }}">
                            <small class="text-muted">Une alerte sera générée si le stock descend à ce niveau.</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.pieces.index') }}" class="btn btn-outline-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary"><i class="fe fe-save me-1"></i> Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection