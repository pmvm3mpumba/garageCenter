<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Inscrire mon garage | GarageCenter</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  :root{ --bs-primary: #C2410C; --bs-primary-rgb: 194,65,12; --spacer-6: 4rem; }
  .text-primary{ color: var(--bs-primary) !important; }
  .link-primary{ color: var(--bs-primary) !important; }
  .bg-primary{ background-color: var(--bs-primary) !important; }
  .bg-primary-subtle{ background-color: #FBE7DA !important; }
  .btn-primary{
    --bs-btn-bg: var(--bs-primary);
    --bs-btn-border-color: var(--bs-primary);
    --bs-btn-hover-bg: #9A3412;
    --bs-btn-hover-border-color: #9A3412;
    --bs-btn-active-bg: #7C2D12;
    --bs-btn-active-border-color: #7C2D12;
    --bs-btn-focus-shadow-rgb: 194,65,12;
  }
  .form-control:focus{ border-color: var(--bs-primary); box-shadow: 0 0 0 .25rem rgba(194,65,12,.15); }
  .py-6{ padding-top:var(--spacer-6) !important; padding-bottom:var(--spacer-6) !important; }
  .svc-icon-lg{ width:56px; height:56px; border-radius:1rem; display:flex; align-items:center; justify-content:center; font-size:1.4rem; }
  .step-dot{ width:8px; height:8px; border-radius:50%; background:#E7E5E0; }
  .step-dot.active{ background: var(--bs-primary); }
  .cover-drop{
    border:2px dashed #D6D3CD; border-radius:.75rem; background:#FAFAF8;
    min-height:160px; display:flex; flex-direction:column; align-items:center; justify-content:center;
    text-align:center; cursor:pointer;
  }
  
  /* Style pour les cards de plans d'abonnement */
  .plan-card {
    cursor: pointer;
    border: 2px solid #E7E5E0;
    transition: all 0.2s ease;
  }
  .plan-card:hover {
    border-color: var(--bs-primary);
  }
  .plan-card.selected {
    border-color: var(--bs-primary);
    background-color: #FBE7DA;
    box-shadow: 0 0 0 .25rem rgba(194,65,12,.15);
  }
  .plan-radio {
    position: absolute;
    opacity: 0;
  }
</style>
</head>
<body class="bg-white">

<nav class="navbar bg-white py-3 border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="{{ route('garage.index') }}">Garage<span class="text-primary">Center</span></a>
    <a href="{{ route('garage.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour au site</a>
  </div>
</nav>

<div class="container py-6">
  <div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">

      <div class="d-flex align-items-center gap-2 mb-4">
        <span class="step-dot active"></span>
        <span class="step-dot active"></span>
        <span class="small text-muted ms-2">Étape 2 sur 2 — Votre garage & Abonnement</span>
      </div>

      <div class="d-flex align-items-center gap-3 mb-2">
        <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-shop"></i></div>
        <div>
          <h1 class="h3 fw-bold mb-0">Inscrire mon garage</h1>
          <p class="text-muted mb-0">Ces informations seront visibles sur votre fiche publique.</p>
        </div>
      </div>

      <div class="alert alert-light border d-flex gap-2 my-4">
        <i class="bi bi-info-circle text-primary flex-shrink-0"></i>
        <span class="small text-muted">Votre garage sera créé avec le statut <strong>« En attente »</strong>. L'activation définitive se fera après paiement de l'abonnement choisi. Vous serez automatiquement défini comme administrateur du garage.</span>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger py-2 small">
          <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('garage.create.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        
        <!-- INFOS DU GARAGE -->
        <div class="row g-3">

          <div class="col-12">
            <label class="form-label small fw-medium">Image de couverture</label>
            <label class="cover-drop w-100 p-4" for="cover-input">
              <i class="bi bi-cloud-arrow-up fs-3 text-muted mb-2"></i>
              <span class="small text-muted" id="cover-filename">Glissez une image ici, ou cliquez pour parcourir</span>
              <span class="small text-muted">JPG, PNG, WEBP — 5 Mo max</span>
              <input type="file" name="image_couverture" id="cover-input" accept="image/*" class="d-none">
            </label>
            @error('image_couverture') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
          </div>

          <div class="col-12">
            <label class="form-label small fw-medium">Nom du garage</label>
            <input type="text" name="nom" value="{{ old('nom') }}"
                   class="form-control @error('nom') is-invalid @enderror"
                   placeholder="Ex : AutoPro Bujumbura" required>
            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-12">
            <label class="form-label small fw-medium">Adresse</label>
            <div class="input-group has-validation">
              <span class="input-group-text bg-white"><i class="bi bi-geo-alt"></i></span>
              <input type="text" name="adresse" value="{{ old('adresse') }}"
                     class="form-control @error('adresse') is-invalid @enderror"
                     placeholder="Avenue, quartier, ville">
              @error('adresse') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-medium">Téléphone du garage</label>
            <div class="input-group has-validation">
              <span class="input-group-text bg-white"><i class="bi bi-telephone"></i></span>
              <input type="tel" name="telephone" value="{{ old('telephone') }}"
                     class="form-control @error('telephone') is-invalid @enderror"
                     placeholder="+257 79 000 000">
              @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-medium">Email du garage</label>
            <div class="input-group has-validation">
              <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
              <input type="email" name="email" value="{{ old('email') }}"
                     class="form-control @error('email') is-invalid @enderror"
                     placeholder="contact@monatelier.bi" required>
              @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="col-12">
            <label class="form-label small fw-medium">Responsable</label>
            <input type="text" name="responsable" value="{{ old('responsable', auth()->user()->nomComplet()) }}"
                   class="form-control @error('responsable') is-invalid @enderror"
                   placeholder="Nom du responsable de l'atelier">
            @error('responsable') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Pré-rempli avec votre nom, modifiable si besoin.</div>
          </div>

          <div class="col-12">
            <label class="form-label small fw-medium">Informations complémentaires <span class="text-muted fw-normal">(optionnel)</span></label>
            <textarea name="informations_complementaires" rows="4"
                      class="form-control @error('informations_complementaires') is-invalid @enderror"
                      placeholder="Décrivez votre garage : spécialités, équipements, horaires particuliers...">{{ old('informations_complementaires') }}</textarea>
            @error('informations_complementaires') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

        </div>

        <!-- CHOIX DE L'ABONNEMENT -->
        <div class="mt-5">
          <h2 class="h5 fw-bold mb-3">Choisissez votre formule d'abonnement</h2>
          <p class="text-muted small mb-4">Le paiement sera effectué via votre portefeuille interne une fois le garage créé.</p>
          
          <div class="row g-3">
            @foreach($plans as $plan)
              <div class="col-md-4">
                <label class="card plan-card h-100 p-3 @if(old('plan_id') == $plan->id) selected @endif" for="plan_{{ $plan->id }}">
                  <div class="card-body d-flex flex-column text-center">
                    <input type="radio" name="plan_id" id="plan_{{ $plan->id }}" value="{{ $plan->id }}" class="plan-radio" {{ old('plan_id') == $plan->id ? 'checked' : '' }}>
                    <h3 class="h6 fw-bold mb-1">{{ $plan->nom }}</h3>
                    <span class="badge bg-secondary-subtle text-secondary-emphasis mb-3 text-capitalize">{{ $plan->type_periode }}</span>
                    <div class="fs-4 fw-bold text-primary mb-3">
                      {{ number_format($plan->prix, 0, ',', ' ') }} BIF
                    </div>
                    <ul class="list-unstyled small text-muted text-start flex-grow-1">
                      @if($plan->max_services)<li><i class="bi bi-check2 text-primary me-1"></i> {{ $plan->max_services }} services max</li>@endif
                      @if($plan->max_pieces)<li><i class="bi bi-check2 text-primary me-1"></i> {{ $plan->max_pieces }} pièces en stock</li>@endif
                      @if($plan->max_fournisseur)<li><i class="bi bi-check2 text-primary me-1"></i> {{ $plan->max_fournisseur }} fournisseurs</li>@endif
                      @if(!$plan->max_services && !$plan->max_pieces && !$plan->max_fournisseur)
                        <li><i class="bi bi-check2 text-primary me-1"></i> Illimité</li>
                      @endif
                    </ul>
                  </div>
                </label>
              </div>
            @endforeach
          </div>
          @error('plan_id') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2 mt-4">
          <a href="{{ route('garage.bienvenue') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour</a>
          <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-check2-circle me-1"></i>Enregistrer et continuer</button>
        </div>
      </form>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Gestion de l'upload de l'image
  document.getElementById('cover-input').addEventListener('change', function(){
    if (this.files && this.files[0]) {
      document.getElementById('cover-filename').textContent = this.files[0].name;
    }
  });

  // Gestion visuelle de la sélection du plan (Cards radio)
  const planCards = document.querySelectorAll('.plan-card');
  planCards.forEach(card => {
    card.addEventListener('click', function() {
      // Retirer la classe 'selected' de toutes les cartes
      planCards.forEach(c => c.classList.remove('selected'));
      // Ajouter la classe 'selected' à la carte cliquée
      this.classList.add('selected');
      // Cocher le bouton radio caché
      const radio = this.querySelector('.plan-radio');
      radio.checked = true;
    });
  });
</script>
</body>
</html>