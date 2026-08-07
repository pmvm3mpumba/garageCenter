@extends('layouts.admin.garage_admin_layout')

@section('title', 'Nouvelle Intervention Directe')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-10 col-12">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 fw-bold mb-0">Intervention Directe</h1>
      <a href="{{ route('admin.interventions.index') }}" class="btn btn-light btn-sm">
        <i class="fe fe-arrow-left me-1"></i> Retour à l'atelier
      </a>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="alert alert-info">
          <small><i class="fe fe-info me-1"></i> Sélectionnez un client existant sur la plateforme. S'il n'est pas encore client de votre garage, le système l'enregistrera automatiquement à la validation.</small>
        </div>

        <form action="{{ route('admin.interventions.store-directe') }}" method="POST">
          @csrf
          
          <div class="row g-3">
            <!-- Sélection du Client (Tous les utilisateurs) -->
            <div class="col-md-6">
              <label for="user_id" class="form-label fw-bold">Client (Utilisateur plateforme)</label>
              <select class="form-select" id="user_id" name="user_id">
                <option value="">-- Client de passage (Non requis) --</option>
                @foreach($clients as $client)
                  <option value="{{ $client->id }}" data-nom="{{ $client->nom }}">
                    {{ $client->nom }} {{ $client->prenom }} ({{ $client->email }})
                  </option>
                @endforeach
              </select>
            </div>

            <!-- Sélection du Véhicule (Filtré par JS) -->
            <div class="col-md-6">
              <label for="vehicle_id" class="form-label fw-bold">Véhicule concerné</label>
              <select class="form-select" id="vehicle_id" name="vehicle_id" disabled>
                <option value="">-- Sélectionnez un client d'abord --</option>
              </select>
              <small class="text-muted" id="vehicle-help">Le client gère ses propres véhicules.</small>
            </div>

            <!-- Description des travaux -->
            <div class="col-12 mt-4">
              <label for="travaux_effectues" class="form-label fw-bold">Travaux effectués / Description <span class="text-danger">*</span></label>
              <textarea class="form-control" id="travaux_effectues" name="travaux_effectues" rows="3" required>{{ old('travaux_effectues') }}</textarea>
            </div>

            <!-- Observations Techniques -->
            <div class="col-12">
              <label for="observations_techniques" class="form-label fw-bold">Observations techniques</label>
              <textarea class="form-control" id="observations_techniques" name="observations_techniques" rows="2">{{ old('observations_techniques') }}</textarea>
            </div>

            <!-- Durée estimée -->
            <div class="col-md-4">
              <label for="duree_estimee_minutes" class="form-label fw-bold">Durée passée (Minutes)</label>
              <input type="number" class="form-control" id="duree_estimee_minutes" name="duree_estimee_minutes" value="{{ old('duree_estimee_minutes', 0) }}" min="0">
            </div>
          </div>

          <div class="mt-4 d-flex justify-content-end gap-2">
            <a href="{{ route('admin.interventions.index') }}" class="btn btn-light">Annuler</a>
            <button type="submit" class="btn btn-primary">
              <i class="fe fe-save me-1"></i> Démarrer l'intervention
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  // On stocke tous les véhicules en JSON pour les filtrer côté client
  const allVehicles = @json($vehicles);
  const vehicleSelect = document.getElementById('vehicle_id');
  const vehicleHelp = document.getElementById('vehicle-help');

  document.getElementById('user_id').addEventListener('change', function() {
    const selectedUserId = this.value;
    
    // Vider la liste actuelle
    vehicleSelect.innerHTML = '<option value="">-- Aucun véhicule --</option>';

    if (selectedUserId) {
      // Filtrer les véhicules appartenant à ce client
      const clientVehicles = allVehicles.filter(v => v.user_id == selectedUserId);
      
      if (clientVehicles.length > 0) {
        clientVehicles.forEach(v => {
          const option = document.createElement('option');
          option.value = v.id;
          option.text = `${v.marque} ${v.modele} (${v.plaque_immatriculation})`;
          vehicleSelect.appendChild(option);
        });
        vehicleSelect.disabled = false;
        vehicleHelp.textContent = `${clientVehicles.length} véhicule(s) trouvé(s) pour ce client.`;
      } else {
        vehicleSelect.disabled = true;
        vehicleHelp.textContent = 'Ce client n\'a aucun véhicule enregistré sur la plateforme.';
      }
    } else {
      vehicleSelect.disabled = true;
      vehicleHelp.textContent = 'Le client gère ses propres véhicules.';
    }
  });
</script>
@endpush
@endsection