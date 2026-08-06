<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Bienvenue | GarageCenter</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  :root{ --bs-primary: #C2410C; --bs-primary-rgb: 194,65,12; --spacer-6: 4rem; }
  .text-primary{ color: var(--bs-primary) !important; }
  .bg-primary-subtle{ background-color: #FBE7DA !important; }
  .py-6{ padding-top:var(--spacer-6) !important; padding-bottom:var(--spacer-6) !important; }
  .svc-icon-lg{ width:56px; height:56px; border-radius:1rem; display:flex; align-items:center; justify-content:center; font-size:1.4rem; }
  .choice-card{ cursor:pointer; transition:border-color .15s ease, box-shadow .15s ease; }
  .choice-card:hover{ border-color: var(--bs-primary) !important; box-shadow:0 0 0 .2rem rgba(194,65,12,.12); }
</style>
</head>
<body class="bg-white">

<nav class="navbar bg-white py-3 border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="{{ route('garage.index') }}">Garage<span class="text-primary">Center</span></a>
  </div>
</nav>

<div class="container py-6">
  <div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">

      <div class="d-flex align-items-center gap-2 mb-3">
        <div class="svc-icon-lg bg-success-subtle text-success-emphasis"><i class="bi bi-check-lg"></i></div>
        <div>
          <h1 class="h3 fw-bold mb-0">Compte créé avec succès</h1>
          <p class="text-muted mb-0">Bienvenue, {{ auth()->user()->prenom }} !</p>
        </div>
      </div>
      <p class="text-muted mb-4">Vous ne possédez pas encore de garage sur GarageCenter. Que souhaitez-vous faire maintenant ?</p>

      <div class="row g-3">
        <div class="col-md-6">
          <a href="{{ route('client.dashboard') }}#garages" class="text-decoration-none text-body">
            <div class="card h-100 choice-card border-2">
              <div class="card-body p-4">
                <div class="svc-icon-lg bg-primary-subtle text-primary mb-3"><i class="bi bi-search"></i></div>
                <h2 class="h6 mb-1">Trouver un garage depuis mon espace</h2>
                <p class="text-muted small mb-0">Parcourir l'annuaire edepuis votre espace et prendre rendez-vous comme client.</p>
              </div>
            </div>
          </a>
        </div>
        <div class="col-md-6">
          <a href="{{ route('garage.create') }}" class="text-decoration-none text-body">
            <div class="card h-100 choice-card border-2 border-primary">
              <div class="card-body p-4">
                <div class="svc-icon-lg bg-primary-subtle text-primary mb-3"><i class="bi bi-shop"></i></div>
                <h2 class="h6 mb-1">Inscrire mon garage</h2>
                <p class="text-muted small mb-0">Ajouter votre atelier et le rendre visible sur la plateforme.</p>
              </div>
            </div>
          </a>
        </div>
      </div>

      <p class="text-center text-muted small mt-4 mb-0">
        Vous pourrez toujours inscrire votre garage plus tard depuis votre compte.
      </p>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>