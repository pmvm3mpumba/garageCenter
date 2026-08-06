<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Créer un compte | GarageCenter</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  :root{
    --bs-primary: #C2410C;
    --bs-primary-rgb: 194,65,12;
    --spacer-6: 4rem;
  }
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
  .form-control:focus{
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 .25rem rgba(194,65,12,.15);
  }
  .form-control.is-invalid:focus{ box-shadow: 0 0 0 .25rem rgba(220,53,69,.15); }
  .py-6{ padding-top:var(--spacer-6) !important; padding-bottom:var(--spacer-6) !important; }
  .auth-side{ background: linear-gradient(180deg, #FBE7DA 0%, #FFFFFF 100%); min-height: 100%; }
  .step-dot{ width:8px; height:8px; border-radius:50%; background:#E7E5E0; }
  .step-dot.active{ background: var(--bs-primary); }
  .svc-icon-lg{ width:56px; height:56px; border-radius:1rem; display:flex; align-items:center; justify-content:center; font-size:1.4rem; }
</style>
</head>
<body class="bg-white">

<nav class="navbar bg-white py-3 border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="{{ route('garage.index') }}">Garage<span class="text-primary">Center</span></a>
    <a href="{{ route('garage.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour au site</a>
  </div>
</nav>

<div class="container-fluid px-0">
  <div class="row g-0 min-vh-100">

    <div class="col-lg-5 d-none d-lg-flex auth-side align-items-center justify-content-center p-5">
      <div style="max-width:380px;">
        <span class="fw-semibold text-primary">Bienvenue sur GarageCenter</span>
        <h1 class="h2 fw-bold my-3">Un compte, deux façons de l'utiliser</h1>
        <p class="text-muted mb-4">Créez votre compte pour prendre rendez-vous dans un garage abonné, ou pour inscrire et gérer votre propre garage sur la plateforme.</p>

        <div class="d-flex gap-3 mb-4">
          <div class="svc-icon-lg bg-white text-primary shadow-sm flex-shrink-0"><i class="bi bi-person-check"></i></div>
          <div>
            <h3 class="h6 mb-1">En tant que client</h3>
            <p class="text-muted small mb-0">Trouvez un garage, comparez les services et prenez rendez-vous en ligne.</p>
          </div>
        </div>
        <div class="d-flex gap-3">
          <div class="svc-icon-lg bg-white text-primary shadow-sm flex-shrink-0"><i class="bi bi-shop"></i></div>
          <div>
            <h3 class="h6 mb-1">En tant que garagiste</h3>
            <p class="text-muted small mb-0">Ajoutez votre garage après votre inscription, en quelques minutes.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-7 d-flex align-items-center">
      <div class="container py-6">
        <div class="row justify-content-center">
          <div class="col-lg-8 col-xl-7">

            <div class="d-flex align-items-center gap-2 mb-4">
              <span class="step-dot active"></span>
              <span class="step-dot"></span>
              <span class="small text-muted ms-2">Étape 1 sur 2 — Votre compte</span>
            </div>

            <h2 class="h3 fw-bold mb-1">Créer votre compte</h2>
            <p class="text-muted mb-4">
              @if($intent === 'garage')
                Créez d'abord votre compte : vous pourrez ensuite inscrire votre garage à l'étape suivante.
              @else
                Ce compte vous permet de réserver des services, et pourra être associé à un garage si vous en gérez un.
              @endif
            </p>

            @if ($errors->any())
              <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form method="POST" action="{{ route('garage.inscription.store') }}" novalidate>
              @csrf
              <input type="hidden" name="intent" value="{{ $intent }}">

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small fw-medium">Prénom</label>
                  <input type="text" name="prenom" value="{{ old('prenom') }}"
                         class="form-control @error('prenom') is-invalid @enderror"
                         placeholder="Jean-Claude" required>
                  @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-medium">Nom</label>
                  <input type="text" name="nom" value="{{ old('nom') }}"
                         class="form-control @error('nom') is-invalid @enderror"
                         placeholder="Ndayishimiye" required>
                  @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                  <label class="form-label small fw-medium">Adresse email</label>
                  <div class="input-group has-validation">
                    <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="vous@exemple.com" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                  </div>
                </div>
                <div class="col-12">
                  <label class="form-label small fw-medium">Téléphone <span class="text-muted fw-normal">(optionnel)</span></label>
                  <div class="input-group has-validation">
                    <span class="input-group-text bg-white"><i class="bi bi-telephone"></i></span>
                    <input type="tel" name="telephone" value="{{ old('telephone') }}"
                           class="form-control @error('telephone') is-invalid @enderror"
                           placeholder="+257 79 000 000">
                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-medium">Mot de passe</label>
                  <input type="password" name="password"
                         class="form-control @error('password') is-invalid @enderror"
                         placeholder="8 caractères minimum" required>
                  @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-medium">Confirmer le mot de passe</label>
                  <input type="password" name="password_confirmation"
                         class="form-control" placeholder="Répétez le mot de passe" required>
                </div>
                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input @error('cgu') is-invalid @enderror"
                           type="checkbox" name="cgu" id="cgu" value="1" required>
                    <label class="form-check-label small text-muted" for="cgu">
                      J'accepte les <a href="#" class="link-primary">conditions d'utilisation</a> et la <a href="#" class="link-primary">politique de confidentialité</a>.
                    </label>
                    @error('cgu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                  </div>
                </div>
              </div>

              <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">Créer mon compte</button>

              <p class="text-center text-muted small mt-4 mb-0">
                Déjà inscrit ? <a href="{{ route('garage.login') }}" class="link-primary fw-medium text-decoration-none">Se connecter</a>
              </p>
            </form>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>