<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Connexion | GarageCenter</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  :root{
    --bs-primary: #C2410C;
    --bs-primary-rgb: 194,65,12;
  }
  .text-primary{ color: var(--bs-primary) !important; }
  .link-primary{ color: var(--bs-primary) !important; }
  .border-primary{ border-color: var(--bs-primary) !important; }
  .bg-primary{ background-color: var(--bs-primary) !important; }
  .bg-primary-subtle{ background-color: #FBE7DA !important; }
  .text-primary-emphasis{ color: #7C2D12 !important; }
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
  .form-check-input:checked{
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
  }
  .auth-side{
    background: linear-gradient(180deg, #FBE7DA 0%, #FFFFFF 100%);
    min-height: 100%;
  }
  .svc-icon-lg{ width:56px; height:56px; border-radius:1rem; display:flex; align-items:center; justify-content:center; font-size:1.4rem; }
  #alert-error{ display:none; }
</style>
</head>
<body class="bg-white">

<!-- NAVBAR MINIMAL -->
<nav class="navbar bg-white py-3 border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="/">Garage<span class="text-primary">Center</span></a>
    <a href="/" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour au site</a>
  </div>
</nav>

<div class="container-fluid px-0">
  <div class="row g-0 min-vh-100">

    <!-- COLONNE VISUELLE -->
    <div class="col-lg-5 d-none d-lg-flex auth-side align-items-center justify-content-center p-5">
      <div style="max-width:380px;">
        <span class="fw-semibold text-primary">Content de vous revoir</span>
        <h1 class="h2 fw-bold my-3">Connectez-vous à votre compte</h1>
        <p class="text-muted mb-4">Retrouvez vos rendez-vous, suivez vos véhicules, ou accédez à l'espace de gestion de votre garage si vous en administrez un.</p>

        <div class="d-flex gap-3 mb-4">
          <div class="svc-icon-lg bg-white text-primary shadow-sm flex-shrink-0"><i class="bi bi-calendar-check"></i></div>
          <div>
            <h3 class="h6 mb-1">Vos rendez-vous</h3>
            <p class="text-muted small mb-0">Consultez et gérez vos réservations en cours.</p>
          </div>
        </div>
        <div class="d-flex gap-3">
          <div class="svc-icon-lg bg-white text-primary shadow-sm flex-shrink-0"><i class="bi bi-speedometer2"></i></div>
          <div>
            <h3 class="h6 mb-1">Espace garage</h3>
            <p class="text-muted small mb-0">Gérez vos services, vos pièces et votre stock.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- COLONNE FORMULAIRE -->
    <div class="col-lg-7 d-flex align-items-center">
      <div class="container py-6">
        <div class="row justify-content-center">
          <div class="col-lg-7 col-xl-6">

            <h2 class="h3 fw-bold mb-1">Se connecter</h2>
            <p class="text-muted mb-4">Accédez à votre compte GarageCenter.</p>

        

            <!-- <form id="login-form" novalidate>
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label small fw-medium">Adresse email</label>
                  <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" placeholder="vous@exemple.com" required>
                  </div>
                </div>
                <div class="col-12">
                  <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label small fw-medium mb-0">Mot de passe</label>
                    <a href="#" class="small link-primary text-decoration-none">Mot de passe oublié ?</a>
                  </div>
                  <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                    <input type="password" id="password-input" class="form-control" placeholder="Votre mot de passe" required>
                    <button class="btn btn-outline-secondary" type="button" id="toggle-password" tabindex="-1">
                      <i class="bi bi-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Se souvenir de moi</label>
                  </div>
                </div>
              </div>

              <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">Se connecter</button>

              <div class="d-flex align-items-center gap-3 my-4">
                <hr class="flex-grow-1 my-0">
                <span class="text-muted small">ou</span>
                <hr class="flex-grow-1 my-0">
              </div>

              <p class="text-center text-muted small mb-0">
                Pas encore de compte ? <a href="/inscription" class="link-primary fw-medium text-decoration-none">Créer un compte</a>
              </p>
              <p class="text-center text-muted small mt-2 mb-0">
                Vous voulez inscrire votre garage ? <a href="/inscription?intent=garage" class="link-primary fw-medium text-decoration-none">Commencer ici</a>
              </p>
            </form> -->
            <form id="login-form" action="{{ route('garage.login') }}" method="POST">
              @csrf

              <!-- Affichage global des erreurs d'authentification -->
              @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-center gap-2 py-2 small mb-3">
                  <i class="bi bi-exclamation-circle flex-shrink-0"></i>
                  <div>
                    @foreach ($errors->all() as $error)
                      <div>{{ $error }}</div>
                    @endforeach
                  </div>
                </div>
              @endif

              <div class="row g-3">
                <!-- EMAIL -->
                <div class="col-12">
                  <label for="email" class="form-label small fw-medium">Adresse email</label>
                  <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                    <input 
                      type="email" 
                      id="email"
                      name="email" 
                      class="form-control @error('email') is-invalid @enderror" 
                      placeholder="vous@exemple.com" 
                      value="{{ old('email') }}"
                      required 
                      autofocus>
                  </div>
                </div>

                <!-- MOT DE PASSE -->
                <div class="col-12">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password-input" class="form-label small fw-medium mb-0">Mot de passe</label>
                    <a href="#" class="small link-primary text-decoration-none">Mot de passe oublié ?</a>
                  </div>
                  <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                    <input 
                      type="password" 
                      id="password-input" 
                      name="password"
                      class="form-control @error('password') is-invalid @enderror" 
                      placeholder="Votre mot de passe" 
                      required>
                    <button class="btn btn-outline-secondary" type="button" id="toggle-password" tabindex="-1">
                      <i class="bi bi-eye"></i>
                    </button>
                  </div>
                </div>

                <!-- SE SOUVENIR DE MOI -->
                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small text-muted" for="remember">Se souvenir de moi</label>
                  </div>
                </div>
              </div>

              <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">Se connecter</button>

              <div class="d-flex align-items-center gap-3 my-4">
                <hr class="flex-grow-1 my-0">
                <span class="text-muted small">ou</span>
                <hr class="flex-grow-1 my-0">
              </div>

              <p class="text-center text-muted small mb-0">
                Pas encore de compte ? <a href="{{ route('garage.inscription') }}" class="link-primary fw-medium text-decoration-none">Créer un compte</a>
              </p>
              <p class="text-center text-muted small mt-2 mb-0">
                Vous voulez inscrire votre garage ? <a href="{{ route('garage.inscription', ['intent' => 'garage']) }}" class="link-primary fw-medium text-decoration-none">Commencer ici</a>
              </p>
            </form>



          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

 
  // Afficher/masquer le mot de passe
  document.getElementById('toggle-password').addEventListener('click', function(){
    var input = document.getElementById('password-input');
    var icon = this.querySelector('i');
    var isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
  }); 
</script>
</body>
</html>