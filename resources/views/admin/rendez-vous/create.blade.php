@extends('layouts.admin.garage_admin_layout')

@section('title', 'Créer un Rendez-vous')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Nouveau Rendez-vous</h5>
                <small class="text-muted">Si le client n'est pas encore dans votre garage, il y sera automatiquement ajouté.</small>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.rendez-vous.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Client (Utilisateur) *</label>
                        <select name="user_id" id="user_select" class="form-select @error('user_id') is-invalid @enderror" required>
                            <option value="">-- Sélectionner un utilisateur --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->nom }} {{ $user->prenom }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Véhicule *</label>
                        <select name="vehicle_id" id="vehicle_select" class="form-select @error('vehicle_id') is-invalid @enderror" required disabled>
                            <option value="">-- Sélectionnez d'abord un client --</option>
                        </select>
                        @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Date & Heure souhaitées *</label>
                            <input type="datetime-local" name="date_souhaitee" class="form-control @error('date_souhaitee') is-invalid @enderror" required value="{{ old('date_souhaitee') }}">
                            @error('date_souhaitee') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Service souhaité</label>
                            <input type="text" name="service_souhaite" class="form-control" placeholder="Ex: Vidange, Diagnostic..." value="{{ old('service_souhaite') }}">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-medium">Problème signalé / Notes</label>
                        <textarea name="probleme_signale" rows="3" class="form-control" placeholder="Décrire le problème rencontré par le client...">{{ old('probleme_signale') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.rendez-vous.index') }}" class="btn btn-outline-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary"><i class="fe fe-calendar me-1"></i> Valider le RDV</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    
    // On stocke tous les véhicules avec l'ID de leur propriétaire
    const allVehicules = @json($vehicules);

    document.getElementById('user_select').addEventListener('change', function() {
        const userId = this.value;
        const vehicleSelect = document.getElementById('vehicle_select');
        
        // Vider la liste actuelle
        vehicleSelect.innerHTML = '<option value="">-- Sélectionner un véhicule --</option>';

        if (userId) {
            vehicleSelect.removeAttribute('disabled');
            
            // Filtrer et ajouter les véhicules de ce client
            allVehicules.forEach(function(v) {
                if (v.user_id == userId) {
                    let option = document.createElement('option');
                    option.value = v.id;
                    option.text = v.marque + ' ' + v.modele + ' (' + v.plaque_immatriculation + ')';
                    vehicleSelect.appendChild(option);
                }
            });
            
            if (vehicleSelect.options.length === 1) {
                vehicleSelect.innerHTML = '<option value="">Aucun véhicule pour ce client</option>';
            }
        } else {
            vehicleSelect.setAttribute('disabled', 'disabled');
            vehicleSelect.innerHTML = '<option value="">-- Sélectionnez d'abord un client --</option>';
        }
    });
</script>
@endsection