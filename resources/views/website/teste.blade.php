<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>GarageCenter — La plateforme SaaS de gestion de garages</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  /* Uniquement ce que Bootstrap ne fournit pas nativement : dimensions des covers, hover cards. Aucune couleur custom. */
  .garage-cover{
    height:180px;
    background-size:cover;
    background-position:center;
    position:relative;
  }
  .hero-cover{
    height:100%;
    min-height:340px;
    background-size:cover;
    background-position:center;
    border-radius:.5rem;
  }
  .card-hover{ transition:transform .15s ease, box-shadow .15s ease; }
  .card-hover:hover{ transform:translateY(-4px); box-shadow:0 .75rem 1.5rem rgba(0,0,0,.1); }
  .svc-icon{
    width:52px; height:52px; border-radius:.75rem;
    display:flex; align-items:center; justify-content:center; font-size:1.35rem;
  }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top py-3">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="#">
      Garage<span class="text-primary">Center</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav1">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav1">
      <ul class="navbar-nav mx-auto gap-lg-4 mt-3 mt-lg-0">
        <li class="nav-item"><a class="nav-link" href="#">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="#garages">Garages</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#tarifs">Tarifs</a></li>
      </ul>
      <div class="d-flex gap-2 mt-3 mt-lg-0">
        <a href="#" class="btn btn-outline-primary btn-sm">Connexion</a>
        <a href="#" class="btn btn-primary btn-sm">Créer mon compte</a>
      </div>
    </div>
  </div>
</nav>

<!-- HERO -->
<header class="bg-dark text-white py-5">
  <div class="container py-4">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6">
        <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3 py-2 mb-3">
          <i class="bi bi-lightning-charge-fill"></i> Gestion de garage, tout-en-un
        </span>
        <h1 class="display-5 fw-bold mb-3">Trouvez un garage de confiance. Gérez le vôtre en toute simplicité.</h1>
        <p class="lead text-white-50">GarageCenter connecte automobilistes et garages abonnés : rendez-vous, suivi de véhicule et gestion complète de l'activité, réunis sur une seule plateforme.</p>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="#garages" class="btn btn-primary btn-lg">Trouver un garage</a>
          <a href="#tarifs" class="btn btn-outline-light btn-lg">Inscrire mon garage</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-cover" style="background-image:url('https://images.unsplash.com/photo-1615906655593-ad0386982a0f?q=80&w=1200&auto=format&fit=crop');"></div>
      </div>
    </div>
  </div>
</header>

<!-- TRUST BAR -->
<div class="bg-white border-bottom py-4">
  <div class="container">
    <div class="row text-center gy-3">
      <div class="col-6 col-md-3">
        <div class="fs-3 fw-bold text-primary">120+</div>
        <div class="text-muted small">Garages abonnés</div>
      </div>
      <div class="col-6 col-md-3">
        <div class="fs-3 fw-bold text-primary">14</div>
        <div class="text-muted small">Villes couvertes</div>
      </div>
      <div class="col-6 col-md-3">
        <div class="fs-3 fw-bold text-primary">9 500+</div>
        <div class="text-muted small">Clients inscrits</div>
      </div>
      <div class="col-6 col-md-3">
        <div class="fs-3 fw-bold text-primary">4.7/5</div>
        <div class="text-muted small">Satisfaction moyenne</div>
      </div>
    </div>
  </div>
</div>

<!-- SERVICES / CATEGORIES -->
<section id="services" class="py-5 py-md-6">
  <div class="container">
    <div class="row justify-content-between align-items-end mb-5">
      <div class="col-lg-7">
        <div class="text-uppercase text-primary fw-semibold small">Ce que proposent nos garages</div>
        <h2 class="fw-bold mt-2">Un service pour chaque besoin de votre véhicule</h2>
      </div>
      <div class="col-lg-4 text-lg-end">
        <p class="text-muted">Chaque garage abonné publie ses propres services et tarifs indicatifs.</p>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm card-hover">
          <div class="card-body p-4">
            <div class="svc-icon bg-primary-subtle text-primary mb-3"><i class="bi bi-tools"></i></div>
            <h5 class="card-title">Mécanique générale</h5>
            <p class="card-text text-muted mb-0">Entretien, réparation moteur, freins, suspensions.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm card-hover">
          <div class="card-body p-4">
            <div class="svc-icon bg-primary-subtle text-primary mb-3"><i class="bi bi-cpu"></i></div>
            <h5 class="card-title">Diagnostic électronique</h5>
            <p class="card-text text-muted mb-0">Lecture de codes défauts et diagnostic informatisé.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm card-hover">
          <div class="card-body p-4">
            <div class="svc-icon bg-primary-subtle text-primary mb-3"><i class="bi bi-magic"></i></div>
            <h5 class="card-title">Carrosserie & peinture</h5>
            <p class="card-text text-muted mb-0">Réparation de carrosserie et retouches peinture.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm card-hover">
          <div class="card-body p-4">
            <div class="svc-icon bg-primary-subtle text-primary mb-3"><i class="bi bi-droplet-half"></i></div>
            <h5 class="card-title">Vidange & entretien rapide</h5>
            <p class="card-text text-muted mb-0">Vidange, filtres, contrôles rapides sans rendez-vous.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm card-hover">
          <div class="card-body p-4">
            <div class="svc-icon bg-primary-subtle text-primary mb-3"><i class="bi bi-snow"></i></div>
            <h5 class="card-title">Climatisation</h5>
            <p class="card-text text-muted mb-0">Recharge et réparation des systèmes de climatisation.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm card-hover">
          <div class="card-body p-4">
            <div class="svc-icon bg-primary-subtle text-primary mb-3"><i class="bi bi-disc"></i></div>
            <h5 class="card-title">Pneumatiques</h5>
            <p class="card-text text-muted mb-0">Montage, équilibrage et vente de pneus.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- GARAGES EN VEDETTE -->
<section id="garages" class="bg-light border-top border-bottom py-5 py-md-6">
  <div class="container">
    <div class="row justify-content-between align-items-end mb-5">
      <div class="col-lg-7">
        <div class="text-uppercase text-primary fw-semibold small">Annuaire des garages</div>
        <h2 class="fw-bold mt-2">Garages abonnés près de chez vous</h2>
      </div>
      <a href="#" class="btn btn-outline-primary align-self-end">Voir tous les garages</a>
    </div>
    <div class="row g-4">

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm card-hover">
          <div class="garage-cover" style="background-image:url('https://images.unsplash.com/photo-1723099971299-3789db53604c?q=80&w=800&auto=format&fit=crop');">
            <span class="badge bg-success position-absolute top-0 start-0 m-2">Ouvert</span>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h5 class="card-title mb-1">AutoPro Bujumbura</h5>
              <span class="small text-warning"><i class="bi bi-star-fill"></i> 4.8</span>
            </div>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Rohero, Bujumbura</p>
            <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Mécanique</span>
            <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Diagnostic</span>
            <span class="badge bg-secondary-subtle text-secondary-emphasis">Climatisation</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm card-hover">
          <div class="garage-cover" style="background-image:url('https://images.unsplash.com/photo-1675034743372-672c3c3f8377?q=80&w=800&auto=format&fit=crop');">
            <span class="badge bg-success position-absolute top-0 start-0 m-2">Ouvert</span>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h5 class="card-title mb-1">SpeedFix Garage</h5>
              <span class="small text-warning"><i class="bi bi-star-fill"></i> 4.6</span>
            </div>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Kinindo, Bujumbura</p>
            <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Carrosserie</span>
            <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Peinture</span>
            <span class="badge bg-secondary-subtle text-secondary-emphasis">Pneus</span>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm card-hover">
          <div class="garage-cover" style="background-image:url('https://images.unsplash.com/photo-1596986952526-3be237187071?q=80&w=800&auto=format&fit=crop');">
            <span class="badge bg-success position-absolute top-0 start-0 m-2">Ouvert</span>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <h5 class="card-title mb-1">MotorPlus Services</h5>
              <span class="small text-warning"><i class="bi bi-star-fill"></i> 4.9</span>
            </div>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Gitega, Centre-ville</p>
            <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Vidange</span>
            <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Entretien rapide</span>
            <span class="badge bg-secondary-subtle text-secondary-emphasis">Freins</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- TARIFS -->
<section id="tarifs" class="py-5 py-md-6">
  <div class="container">
    <div class="text-center mb-5">
      <div class="text-uppercase text-primary fw-semibold small">Abonnement garage</div>
      <h2 class="fw-bold mt-2">Un tarif simple, mensuel</h2>
      <p class="text-muted mx-auto" style="max-width:560px;">Choisissez la formule adaptée à la taille de votre garage. Facturation mensuelle uniquement pour le moment.</p>
    </div>
    <div class="row g-4 justify-content-center">

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body p-4">
            <div class="text-uppercase text-muted fw-semibold small mb-2">Starter</div>
            <div class="fs-2 fw-bold">25 000 <span class="fs-6 fw-normal text-muted">BIF/mois</span></div>
            <ul class="list-unstyled mt-4">
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Jusqu'à 3 fournisseurs</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Jusqu'à 100 pièces en stock</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Jusqu'à 5 services affichés</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Fiche garage publique</li>
            </ul>
            <a href="#" class="btn btn-outline-primary w-100 mt-3">Choisir Starter</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-primary border-2 shadow position-relative">
          <span class="badge bg-primary position-absolute top-0 start-50 translate-middle">Le plus choisi</span>
          <div class="card-body p-4">
            <div class="text-uppercase text-muted fw-semibold small mb-2">Pro</div>
            <div class="fs-2 fw-bold">55 000 <span class="fs-6 fw-normal text-muted">BIF/mois</span></div>
            <ul class="list-unstyled mt-4">
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Fournisseurs illimités</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Jusqu'à 1000 pièces en stock</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Jusqu'à 20 services affichés</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Alertes de rupture de stock</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Statistiques du garage</li>
            </ul>
            <a href="#" class="btn btn-primary w-100 mt-3">Choisir Pro</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body p-4">
            <div class="text-uppercase text-muted fw-semibold small mb-2">Premium</div>
            <div class="fs-2 fw-bold">95 000 <span class="fs-6 fw-normal text-muted">BIF/mois</span></div>
            <ul class="list-unstyled mt-4">
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Tout illimité</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Multi-utilisateurs avancé</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Mise en avant dans l'annuaire</li>
              <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Support prioritaire</li>
            </ul>
            <a href="#" class="btn btn-outline-primary w-100 mt-3">Choisir Premium</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-5">
  <div class="container">
    <div class="bg-primary text-white rounded-4 text-center p-5">
      <h2 class="fw-bold mb-3">Prêt à digitaliser la gestion de votre garage ?</h2>
      <p class="mb-4 text-white-50">Créez votre compte, ajoutez votre garage et commencez dès aujourd'hui.</p>
      <a href="#" class="btn btn-light btn-lg fw-semibold">Créer mon compte gratuitement</a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white-50 pt-5 pb-3">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4">
        <div class="fw-bold fs-5 text-white mb-3">Garage<span class="text-primary">Center</span></div>
        <p class="small">La plateforme SaaS qui connecte automobilistes et garages, et digitalise la gestion quotidienne d'un garage automobile.</p>
      </div>
      <div class="col-lg-2 col-6">
        <h6 class="text-white mb-3">Plateforme</h6>
        <ul class="list-unstyled small d-flex flex-column gap-2">
          <li><a href="#garages" class="link-light link-opacity-75 text-decoration-none">Garages</a></li>
          <li><a href="#services" class="link-light link-opacity-75 text-decoration-none">Services</a></li>
          <li><a href="#tarifs" class="link-light link-opacity-75 text-decoration-none">Tarifs</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-6">
        <h6 class="text-white mb-3">Compte</h6>
        <ul class="list-unstyled small d-flex flex-column gap-2">
          <li><a href="#" class="link-light link-opacity-75 text-decoration-none">Connexion</a></li>
          <li><a href="#" class="link-light link-opacity-75 text-decoration-none">Créer un compte</a></li>
          <li><a href="#" class="link-light link-opacity-75 text-decoration-none">Inscrire un garage</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h6 class="text-white mb-3">Contact</h6>
        <p class="small mb-1"><i class="bi bi-envelope me-2"></i>contact@garagecenter.bi</p>
        <p class="small"><i class="bi bi-geo-alt me-2"></i>Bujumbura, Burundi</p>
      </div>
    </div>
    <hr class="border-secondary my-4">
    <div class="d-flex flex-column flex-md-row justify-content-between small">
      <span>© 2026 GarageCenter. Tous droits réservés.</span>
      <span>Conditions d'utilisation · Confidentialité</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>