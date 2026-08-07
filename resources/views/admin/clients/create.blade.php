@extends('layouts.admin.garage_admin_layout')

@section('title', 'Nouveau Client')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Enregistrer un nouveau client</h5>
                <small class="text-muted">Un compte sera automatiquement créé pour ce client.</small>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.clients.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Nom *</label>
                            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" required value="{{ old('nom') }}">
                            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Prénom *</label>
                            <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" required value="{{ old('prenom') }}">
                            @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Téléphone</label>
                            <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Email *</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required value="{{ old('email') }}">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary"><i class="fe fe-save me-1"></i> Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection