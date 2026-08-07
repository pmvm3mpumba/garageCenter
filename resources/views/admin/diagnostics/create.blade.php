@extends('layouts.admin.garage_admin_layout')

@section('title', 'Nouveau Diagnostic')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Créer une fiche de diagnostic</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.diagnostics.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Rendez-vous associé (Optionnel)</label>
                        <select name="rendez_vous_id" id="rdv_select" class="form-select @error('rendez_vous_id') is-invalid @enderror">
                            <option value="">-- Diagnostics direct (Sans RDV) --</option>
                            @foreach($rendezVous as $rdv)
                                <option value="{{ $rdv->id }}" data-vehicle="{{ $rdv->vehicle_id }}">
                                    RDV #{{ $rdv->id }} - {{ $rdv->client->nom ?? 'N/A' }} ({{ $rdv->vehicule->plaque_immatriculation ?? 'N/A' }}) - {{ \Carbon\Carbon::parse($rdv->date_souhaitee)->format('d/m/Y H:i') }}
                                </option>
                            @endforeach
                        </select>
                        @error('rendez_vous_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Véhicule concerné</label>
                        <select name="vehicle_id" id="vehicule_select" class="form-select @error('vehicle_id') is-invalid @enderror" required>
                            <option value="">-- Sélectionner un véhicule --</option>
                            @foreach($vehicules as $vehicule)
                                <option value="{{ $vehicule->id }}" {{ old('vehicle_id') == $vehicule->id ? 'selected' : '' }}>
                                    {{ $vehicule->marque }} {{ $vehicule->modele }} ({{ $vehicule->plaque_immatriculation }}) - {{ $vehicule->client->nom ?? '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Constat technique</label>
                        <textarea name="constat" rows="6" class="form-control @error('constat') is-invalid @enderror" placeholder="Décrire les pannes, observations, tests effectués..." required>{{ old('constat') }}</textarea>
                        @error('constat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.diagnostics.index') }}" class="btn btn-outline-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary"><i class="fe fe-save me-1"></i> Enregistrer le diagnostic</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Remplir automatiquement le véhicule quand on choisit un rendez-vous
    document.getElementById('rdv_select').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const vehicleId = selectedOption.getAttribute('data-vehicle');
        
        if (vehicleId) {
            const vehiculeSelect = document.getElementById('vehicule_select');
            vehiculeSelect.value = vehicleId;
            // Optionnel : on peut bloquer le champ pour éviter de le changer si un RDV est sélectionné
            vehiculeSelect.setAttribute('disabled', 'disabled');
        } else {
            document.getElementById('vehicule_select').removeAttribute('disabled');
        }
    });
</script>
@endsection