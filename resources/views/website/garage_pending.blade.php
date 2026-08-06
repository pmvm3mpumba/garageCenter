<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Garage enregistré | GarageCenter</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  :root{ --bs-primary: #C2410C; --bs-primary-rgb: 194,65,12; --spacer-6: 4rem; }
  .text-primary{ color: var(--bs-primary) !important; }
  .bg-primary{ background-color: var(--bs-primary) !important; }
  .bg-primary-subtle{ background-color: #FBE7DA !important; }
  .btn-primary{
    --bs-btn-bg: var(--bs-primary);
    --bs-btn-border-color: var(--bs-primary);
    --bs-btn-hover-bg: #9A3412;
    --bs-btn-hover-border-color: #9A3412;
  }
  .py-6{ padding-top:var(--spacer-6) !important; padding-bottom:var(--spacer-6) !important; }
  .svc-icon-lg{ width:56px; height:56px; border-radius:1rem; display:flex; align-items:center; justify-content:center; font-size:1.4rem; }
</style>
</head>
<body class="bg-white">

<nav class="navbar bg-white py-3 border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="{{ route('garage.index') }}">Garage<span class="text-primary">Center</span></a>
  </div>
</nav>

<div class="container py-6">
  <div class="row justify-content-center text-center">
    <div class="col-lg-7">

      <div class="svc-icon-lg bg-success-subtle text-success-emphasis mx-auto mb-4" style="width:72px;height:72px;font-size:1.8rem;">
        <i class="bi bi-check-lg"></i>
      </div>
      <h1 class="h3 fw-bold mb-2">Garage enregistré</h1>
      <p class="text-muted mx-auto mb-4" style="max-width:460px;">
        <strong>{{ $garage->nom }}</strong> a bien été créé avec le statut
        <span class="badge bg-warning-subtle text-warning-emphasis">{{ $garage->statut }}</span>.
        Notre équipe va vérifier vos informations avant de le rendre visible dans l'annuaire.
      </p>

      <div class="card bg-light border-0 text-start mx-auto mb-4" style="max-width:460px;">
        <div class="card-body">
          <h2 class="h6 mb-3">Prochaines étapes</h2>
          <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small text-muted">
            <li><i class="bi bi-check2 text-primary me-2"></i>Ajoutez les services proposés par votre garage</li>
            <li><i class="bi bi-check2 text-primary me-2"></i>Renseignez vos pièces et votre stock</li>
            <li><i class="bi bi-check2 text-primary me-2"></i>Recevez un email dès l'activation de votre garage</li>
          </ul>
        </div>
      </div>

      <!-- <div class="d-flex justify-content-center gap-2">
        <a href="/" class="btn btn-outline-secondary">Retour à l'accueil</a>
        <a href="admin" class="btn btn-primary">Accéder à mon espace garage</a>
      </div> -->

      <div class="d-flex justify-content-center gap-2">
          <a href="{{ route('garage.index') }}" class="btn btn-outline-secondary">Retour à l'accueil</a>
          <a href="{{ route('garage.login') }}" class="btn btn-primary">Accéder à mon espace garage</a>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>