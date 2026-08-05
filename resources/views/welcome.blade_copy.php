<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>GarageCenter — La plateforme SaaS de gestion de garages</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  /* ===== Recoloration : tout passe par la variable --bs-primary de Bootstrap (plus de bleu par défaut) ===== */
  :root{
    --bs-primary: #C2410C;
    --bs-primary-rgb: 194,65,12;
    --spacer-6: 4rem;
    --spacer-7: 5.5rem;
    --spacer-8: 7rem;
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
    --bs-btn-disabled-bg: var(--bs-primary);
    --bs-btn-disabled-border-color: var(--bs-primary);
    --bs-btn-focus-shadow-rgb: 194,65,12;
  }
  .btn-outline-primary{
    --bs-btn-color: var(--bs-primary);
    --bs-btn-border-color: var(--bs-primary);
    --bs-btn-hover-bg: var(--bs-primary);
    --bs-btn-hover-border-color: var(--bs-primary);
    --bs-btn-active-bg: var(--bs-primary);
    --bs-btn-active-border-color: var(--bs-primary);
    --bs-btn-focus-shadow-rgb: 194,65,12;
  }
  .icon-link.link-primary:hover{ color:#9A3412 !important; }

  /* ===== Pagination recolorée ===== */
  .page-link{ color: var(--bs-primary); }
  .page-item.active .page-link{ background-color: var(--bs-primary); border-color: var(--bs-primary); }
  .page-link:hover{ color:#9A3412; }

  /* ===== Échelle d'espacement 6/7/8 (absente de Bootstrap standard, d'où les sections trop rapprochées) ===== */
  .py-6{ padding-top:var(--spacer-6) !important; padding-bottom:var(--spacer-6) !important; }
  .py-7{ padding-top:var(--spacer-7) !important; padding-bottom:var(--spacer-7) !important; }
  .py-8{ padding-top:var(--spacer-8) !important; padding-bottom:var(--spacer-8) !important; }
  .mb-6{ margin-bottom:var(--spacer-6) !important; }
  .mb-7{ margin-bottom:var(--spacer-7) !important; }
  .mt-n6{ margin-top:calc(var(--spacer-6) * -1) !important; }
  .mt-n7{ margin-top:calc(var(--spacer-7) * -1) !important; }
  .mt-n8{ margin-top:calc(var(--spacer-8) * -1) !important; }
  .gy-6{ --bs-gutter-y: var(--spacer-6); }
  @media (min-width: 992px){
    .py-lg-6{ padding-top:var(--spacer-6) !important; padding-bottom:var(--spacer-6) !important; }
    .py-lg-7{ padding-top:var(--spacer-7) !important; padding-bottom:var(--spacer-7) !important; }
    .py-lg-8{ padding-top:var(--spacer-8) !important; padding-bottom:var(--spacer-8) !important; }
    .mt-lg-n6{ margin-top:calc(var(--spacer-6) * -1) !important; }
    .mt-lg-n8{ margin-top:calc(var(--spacer-8) * -1) !important; }
  }

  /* Ajustements structurels (tailles, positions) */
  .cover-sm{ height:150px; object-fit:cover; }
  .cover-lg{ height:220px; object-fit:cover; }
  .hero-photo{
    width:340px; height:340px; object-fit:cover; border-radius:50%;
    border:8px solid #fff;
  }
  .hero-visual{ position:relative; min-height:380px; }
  .float-pill{
    position:absolute;
    box-shadow:0 .5rem 1.5rem rgba(0,0,0,.1);
  }
  .garage-cover{ height:190px; background-size:cover; background-position:center; position:relative; }
  .card-hover{ transition:transform .15s ease, box-shadow .15s ease; }
  .card-hover:hover{ transform:translateY(-4px); box-shadow:0 .75rem 1.5rem rgba(0,0,0,.1); }
  .svc-icon-lg{ width:64px; height:64px; border-radius:1rem; display:flex; align-items:center; justify-content:center; font-size:1.6rem; }
  .avatar-sm{ width:44px; height:44px; object-fit:cover; }
  .avatar-lg{ width:56px; height:56px; object-fit:cover; }
  .testimonial-box{ min-height:340px; position:relative; }
  .play-btn{
    width:64px; height:64px; border-radius:50%;
    display:flex; align-items:center; justify-content:center; font-size:1.4rem;
  }
  .garage-desc{ min-height:40px; }
  @media (max-width: 991px){ .hero-photo{ width:240px; height:240px; } .hero-visual{ min-height:280px; } }
</style>
</head>
<body class="bg-white">

<!-- UTILITY TOP BAR -->
<div class="container border-bottom py-2">
  <div class="row align-items-center">
    <div class="col">
      <div class="d-flex align-items-center gap-4">
        <div class="d-none d-md-flex align-items-center gap-2">
          <i class="bi bi-clock-history text-muted"></i>
          <span class="small fw-medium">Lun–Sam : 8h00–18h00</span>
        </div>
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-telephone text-muted"></i>
          <span class="small fw-medium">+257 79 000 000</span>
        </div>
      </div>
    </div>
    <div class="col-auto">
      <div class="d-flex align-items-center gap-4">
        <a href="/garage/inscription" class="d-flex align-items-center gap-2 text-decoration-none text-body">
          <i class="bi bi-person"></i>
          <span class="small fw-medium">Créer un compte</span>
        </a>
        <a href="/garage/login" class="d-flex align-items-center gap-2 text-decoration-none text-body">
          <i class="bi bi-box-arrow-in-right"></i>
          <span class="small fw-medium">Connexion</span>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white py-3">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="#">Garage<span class="text-primary">Center</span></a>
    <div class="ms-auto d-flex align-items-center order-lg-3">
      <a href="/garage/inscription?intent=garage" class="btn btn-primary">Inscrire mon garage</a>
    </div>
    <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#nav1">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav1">
      <ul class="navbar-nav mt-3 mt-lg-0 mx-lg-auto">
        <li class="nav-item"><a class="nav-link" href="#garages">Garages</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#tarifs">Tarifs</a></li>
        <li class="nav-item"><a class="nav-link" href="#guides">Guides</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="bg-light">
  <div class="container">
    <div class="row py-6 py-lg-8 align-items-center gy-6">
      <div class="col-lg-6">
        <span class="text-primary fw-semibold">Bienvenue sur GarageCenter</span>
        <h1 class="display-4 fw-bold my-3">Votre garage de confiance, à portée de clic</h1>
        <p class="fs-5 text-muted mb-4">Trouvez un garage abonné près de chez vous, comparez leurs services, et prenez rendez-vous en ligne. Vous êtes garagiste ? Gérez tout votre atelier depuis une seule plateforme.</p>
        <div class="d-flex flex-wrap gap-3 mb-5">
          <a href="#garages" class="btn btn-primary btn-lg">Trouver un garage</a>
          <a href="inscription.html?intent=garage" class="btn btn-outline-secondary btn-lg">Inscrire mon garage</a>
        </div>
        <div class="d-flex align-items-center gap-3">
          <div class="d-flex">
            <img src="https://i.pravatar.cc/100?img=12" class="avatar-sm rounded-circle border border-2 border-white me-n2" alt="client">
            <img src="https://i.pravatar.cc/100?img=32" class="avatar-sm rounded-circle border border-2 border-white me-n2" alt="client">
            <img src="https://i.pravatar.cc/100?img=47" class="avatar-sm rounded-circle border border-2 border-white me-n2" alt="client">
            <img src="https://i.pravatar.cc/100?img=5" class="avatar-sm rounded-circle border border-2 border-white" alt="client">
          </div>
          <div>
            <div class="d-flex align-items-center gap-2">
              <span class="fw-bold">4.8</span>
              <span class="text-warning">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
              </span>
            </div>
            <span class="small text-muted">Clients satisfaits</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-visual d-flex justify-content-center">
          <img src="https://images.unsplash.com/photo-1615906655593-ad0386982a0f?q=80&w=900&auto=format&fit=crop" class="hero-photo shadow" alt="mécanicien au travail">

          <div class="float-pill bg-white rounded-pill px-3 py-2 d-none d-md-flex align-items-center gap-2" style="top:5%; left:0;">
            <i class="bi bi-shop text-primary"></i>
            <span class="small fw-semibold">120+ garages abonnés</span>
          </div>
          <div class="float-pill bg-white rounded-pill px-3 py-2 d-none d-md-flex align-items-center gap-2" style="top:45%; right:0;">
            <i class="bi bi-calendar-check text-primary"></i>
            <span class="small fw-semibold">RDV en ligne</span>
          </div>
          <div class="float-pill bg-white rounded-pill px-3 py-2 d-none d-md-flex align-items-center gap-2" style="bottom:5%; left:8%;">
            <i class="bi bi-shield-check text-primary"></i>
            <span class="small fw-semibold">Paiement sécurisé</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS OVERLAP CARD -->
<div class="container">
  <div class="row justify-content-center">
    <div class="col-xl-10">
      <div class="bg-white shadow rounded-3 mt-n6 mt-lg-n8 border position-relative">
        <div class="row justify-content-around py-5 gy-4 gy-lg-0 text-center">
          <div class="col-6 col-lg-3 px-4">
            <div class="h2 mb-0 fw-bold text-primary">120+</div>
            <span class="text-muted">Garages abonnés</span>
          </div>
          <div class="col-6 col-lg-3 px-4">
            <div class="h2 mb-0 fw-bold text-primary">14</div>
            <span class="text-muted">Villes couvertes</span>
          </div>
          <div class="col-6 col-lg-3 px-4">
            <div class="h2 mb-0 fw-bold text-primary">9 500+</div>
            <span class="text-muted">Clients inscrits</span>
          </div>
          <div class="col-6 col-lg-3 px-4">
            <div class="h2 mb-0 fw-bold text-primary">4.8/5</div>
            <span class="text-muted">Satisfaction moyenne</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- A PROPOS / VALEURS -->
<section class="py-6 py-lg-8">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-5">
        <div class="row align-items-end g-3 mb-3">
          <div class="col-6">
            <img src="https://images.unsplash.com/photo-1723099971299-3789db53604c?q=80&w=500&auto=format&fit=crop" class="img-fluid rounded-3 w-100 cover-sm" alt="véhicule sur pont">
          </div>
          <div class="col-6">
            <img src="https://images.unsplash.com/photo-1675034743372-672c3c3f8377?q=80&w=500&auto=format&fit=crop" class="img-fluid rounded-3 w-100 cover-sm" alt="atelier pneus">
          </div>
        </div>
        <img src="https://images.unsplash.com/photo-1596986952526-3be237187071?q=80&w=900&auto=format&fit=crop" class="img-fluid rounded-3 w-100 cover-lg" alt="véhicule en garage">
      </div>
      <div class="col-lg-6 offset-lg-1">
        <span class="fw-semibold text-primary">Pourquoi GarageCenter</span>
        <h2 class="h1 my-3">La gestion de garage, simplifiée pour tous</h2>
        <p class="text-muted mb-4">GarageCenter connecte les automobilistes aux garages de confiance, et donne aux garagistes les outils pour gérer clients, stock et rendez-vous depuis un seul endroit.</p>

        <div class="d-flex gap-3 mb-4">
          <div class="svc-icon-lg bg-primary-subtle text-primary flex-shrink-0"><i class="bi bi-bullseye"></i></div>
          <div>
            <h3 class="h5 mb-1">Notre mission</h3>
            <p class="text-muted mb-0">Rendre l'entretien automobile transparent : trouver un bon garage ne devrait jamais reposer sur le hasard.</p>
          </div>
        </div>
        <div class="d-flex gap-3">
          <div class="svc-icon-lg bg-primary-subtle text-primary flex-shrink-0"><i class="bi bi-heart"></i></div>
          <div>
            <h3 class="h5 mb-1">Notre engagement</h3>
            <p class="text-muted mb-0">Chaque garage abonné est vérifié et à jour dans son abonnement, pour une expérience fiable à chaque visite.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- GARAGES (liste complète, paginée) -->
<section id="garages" class="py-6 py-lg-8 bg-light">
  <div class="container">
    <div class="row mb-6">
      <div class="col-lg-7">
        <span class="fw-semibold text-primary">Annuaire des garages</span>
        <h2 class="h1 mt-3 mb-0">Garages abonnés près de chez vous</h2>
        <p class="text-muted mb-0">Tous vérifiés, à jour dans leur abonnement, et prêts à vous recevoir.</p>
      </div>
    </div>

    <div class="row g-4">

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm">
          <div class="garage-cover" style="background-image:url('https://images.unsplash.com/photo-1723099971299-3789db53604c?q=80&w=800&auto=format&fit=crop');">
            <span class="badge bg-success position-absolute top-0 start-0 m-2"><i class="bi bi-check-circle-fill me-1"></i>Ouvert</span>
            <span class="badge bg-white text-dark position-absolute top-0 end-0 m-2 shadow-sm"><i class="bi bi-patch-check-fill text-primary me-1"></i>Vérifié</span>
          </div>
          <div class="card-body">
            <h5 class="card-title mb-1">AutoPro Bujumbura</h5>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Rohero, Bujumbura · 2.4 km</p>
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="text-warning"><i class="bi bi-star-fill"></i></span>
              <span class="fw-semibold">4.8</span>
              <span class="text-muted small">(132 avis)</span>
            </div>
            <p class="text-muted small garage-desc mb-3">Atelier polyvalent spécialisé en mécanique générale et diagnostic électronique, réputé pour son service rapide et soigné.</p>
            <div class="mb-3">
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Mécanique</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Diagnostic</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis">Climatisation</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted">Dès <strong class="text-dark">20 000 BIF</strong></span>
              <a href="garage-detail.html" class="btn btn-sm btn-primary">Voir la fiche</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm">
          <div class="garage-cover" style="background-image:url('https://images.unsplash.com/photo-1675034743372-672c3c3f8377?q=80&w=800&auto=format&fit=crop');">
            <span class="badge bg-success position-absolute top-0 start-0 m-2"><i class="bi bi-check-circle-fill me-1"></i>Ouvert</span>
            <span class="badge bg-white text-dark position-absolute top-0 end-0 m-2 shadow-sm"><i class="bi bi-patch-check-fill text-primary me-1"></i>Vérifié</span>
          </div>
          <div class="card-body">
            <h5 class="card-title mb-1">SpeedFix Garage</h5>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Kinindo, Bujumbura · 4.1 km</p>
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="text-warning"><i class="bi bi-star-fill"></i></span>
              <span class="fw-semibold">4.6</span>
              <span class="text-muted small">(87 avis)</span>
            </div>
            <p class="text-muted small garage-desc mb-3">Expert en carrosserie et peinture automobile, reconnu pour la qualité et la précision de ses finitions.</p>
            <div class="mb-3">
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Carrosserie</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Peinture</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis">Pneus</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted">Dès <strong class="text-dark">15 000 BIF</strong></span>
              <a href="garage-detail.html" class="btn btn-sm btn-primary">Voir la fiche</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm">
          <div class="garage-cover" style="background-image:url('https://images.unsplash.com/photo-1596986952526-3be237187071?q=80&w=800&auto=format&fit=crop');">
            <span class="badge bg-success position-absolute top-0 start-0 m-2"><i class="bi bi-check-circle-fill me-1"></i>Ouvert</span>
            <span class="badge bg-white text-dark position-absolute top-0 end-0 m-2 shadow-sm"><i class="bi bi-patch-check-fill text-primary me-1"></i>Vérifié</span>
          </div>
          <div class="card-body">
            <h5 class="card-title mb-1">MotorPlus Services</h5>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Gitega, Centre-ville · 1.2 km</p>
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="text-warning"><i class="bi bi-star-fill"></i></span>
              <span class="fw-semibold">4.9</span>
              <span class="text-muted small">(204 avis)</span>
            </div>
            <p class="text-muted small garage-desc mb-3">Entretien rapide et fiable pour tous types de véhicules, assuré par une équipe de techniciens expérimentés.</p>
            <div class="mb-3">
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Vidange</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Entretien rapide</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis">Freins</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted">Dès <strong class="text-dark">10 000 BIF</strong></span>
              <a href="garage-detail.html" class="btn btn-sm btn-primary">Voir la fiche</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm">
          <div class="garage-cover" style="background-image:url('https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?q=80&w=800&auto=format&fit=crop');">
            <span class="badge bg-success position-absolute top-0 start-0 m-2"><i class="bi bi-check-circle-fill me-1"></i>Ouvert</span>
            <span class="badge bg-white text-dark position-absolute top-0 end-0 m-2 shadow-sm"><i class="bi bi-patch-check-fill text-primary me-1"></i>Vérifié</span>
          </div>
          <div class="card-body">
            <h5 class="card-title mb-1">AutoStar Garage</h5>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Ngozi, Centre-ville · 6.5 km</p>
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="text-warning"><i class="bi bi-star-fill"></i></span>
              <span class="fw-semibold">4.5</span>
              <span class="text-muted small">(54 avis)</span>
            </div>
            <p class="text-muted small garage-desc mb-3">Spécialiste du système électrique et de la climatisation automobile, avec un accueil personnalisé.</p>
            <div class="mb-3">
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Climatisation</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Électricité auto</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis">Diagnostic</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted">Dès <strong class="text-dark">18 000 BIF</strong></span>
              <a href="garage-detail.html" class="btn btn-sm btn-primary">Voir la fiche</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm">
          <div class="garage-cover" style="background-image:url('https://images.unsplash.com/photo-1591278169757-deac26e49555?q=80&w=800&auto=format&fit=crop');">
            <span class="badge bg-success position-absolute top-0 start-0 m-2"><i class="bi bi-check-circle-fill me-1"></i>Ouvert</span>
            <span class="badge bg-white text-dark position-absolute top-0 end-0 m-2 shadow-sm"><i class="bi bi-patch-check-fill text-primary me-1"></i>Vérifié</span>
          </div>
          <div class="card-body">
            <h5 class="card-title mb-1">TechAuto Garage</h5>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Muha, Bujumbura · 3.7 km</p>
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="text-warning"><i class="bi bi-star-fill"></i></span>
              <span class="fw-semibold">4.7</span>
              <span class="text-muted small">(98 avis)</span>
            </div>
            <p class="text-muted small garage-desc mb-3">Une équipe qualifiée pour l'entretien complet de votre véhicule, à des prix abordables.</p>
            <div class="mb-3">
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Mécanique</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Suspension</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis">Freins</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted">Dès <strong class="text-dark">12 000 BIF</strong></span>
              <a href="garage-detail.html" class="btn btn-sm btn-primary">Voir la fiche</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm">
          <div class="garage-cover" style="background-image:url('https://images.unsplash.com/photo-1615906655593-ad0386982a0f?q=80&w=800&auto=format&fit=crop');">
            <span class="badge bg-success position-absolute top-0 start-0 m-2"><i class="bi bi-check-circle-fill me-1"></i>Ouvert</span>
            <span class="badge bg-white text-dark position-absolute top-0 end-0 m-2 shadow-sm"><i class="bi bi-patch-check-fill text-primary me-1"></i>Vérifié</span>
          </div>
          <div class="card-body">
            <h5 class="card-title mb-1">GarageExpress</h5>
            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Buyenzi, Bujumbura · 5.0 km</p>
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="text-warning"><i class="bi bi-star-fill"></i></span>
              <span class="fw-semibold">4.4</span>
              <span class="text-muted small">(61 avis)</span>
            </div>
            <p class="text-muted small garage-desc mb-3">Service rapide et efficace pour l'entretien courant de votre véhicule, sans rendez-vous.</p>
            <div class="mb-3">
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Vidange</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Pneus</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis">Diagnostic</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted">Dès <strong class="text-dark">9 000 BIF</strong></span>
              <a href="garage-detail.html" class="btn btn-sm btn-primary">Voir la fiche</a>
            </div>
          </div>
        </div>
      </div>

    </div>

    <nav class="mt-6" aria-label="Pagination des garages">
      <ul class="pagination justify-content-center mb-0">
        <li class="page-item disabled">
          <a class="page-link" href="#garages" tabindex="-1" aria-disabled="true"><i class="bi bi-chevron-left"></i></a>
        </li>
        <li class="page-item active" aria-current="page"><a class="page-link" href="#garages">1</a></li>
        <li class="page-item"><a class="page-link" href="#garages">2</a></li>
        <li class="page-item"><a class="page-link" href="#garages">3</a></li>
        <li class="page-item"><span class="page-link border-0">…</span></li>
        <li class="page-item"><a class="page-link" href="#garages">20</a></li>
        <li class="page-item">
          <a class="page-link" href="#garages"><i class="bi bi-chevron-right"></i></a>
        </li>
      </ul>
    </nav>
  </div>
</section>

<!-- SERVICES -->
<section id="services" class="py-6 py-lg-8">
  <div class="container">
    <div class="row mb-6">
      <div class="col-lg-7">
        <span class="fw-semibold text-primary">Ce que proposent nos garages</span>
        <h2 class="h1 mt-3 mb-0">Un service pour chaque besoin de votre véhicule</h2>
      </div>
    </div>
    <div class="row gy-4 gy-lg-0">

      <div class="col-lg-3 col-md-6 col-12">
        <div class="card h-100 card-hover">
          <div class="p-2">
            <img src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?q=80&w=500&auto=format&fit=crop" class="img-fluid rounded-3 w-100 cover-sm" alt="mécanique générale">
          </div>
          <div class="card-body pt-2">
            <h3 class="h5">Mécanique générale</h3>
            <p class="text-muted mb-0">Entretien, réparation moteur, freins, suspensions.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 col-12">
        <div class="card h-100 card-hover">
          <div class="p-2">
            <img src="https://images.unsplash.com/photo-1723099971299-3789db53604c?q=80&w=500&auto=format&fit=crop" class="img-fluid rounded-3 w-100 cover-sm" alt="diagnostic électronique">
          </div>
          <div class="card-body pt-2">
            <h3 class="h5">Diagnostic électronique</h3>
            <p class="text-muted mb-0">Lecture de codes défauts et diagnostic informatisé.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 col-12">
        <div class="card h-100 card-hover">
          <div class="p-2">
            <img src="https://images.unsplash.com/photo-1591278169757-deac26e49555?q=80&w=500&auto=format&fit=crop" class="img-fluid rounded-3 w-100 cover-sm" alt="carrosserie peinture">
          </div>
          <div class="card-body pt-2">
            <h3 class="h5">Carrosserie & peinture</h3>
            <p class="text-muted mb-0">Réparation de carrosserie et retouches peinture.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 col-12">
        <div class="card h-100 card-hover">
          <div class="p-2">
            <img src="https://images.unsplash.com/photo-1675034743372-672c3c3f8377?q=80&w=500&auto=format&fit=crop" class="img-fluid rounded-3 w-100 cover-sm" alt="pneumatiques">
          </div>
          <div class="card-body pt-2">
            <h3 class="h5">Pneumatiques</h3>
            <p class="text-muted mb-0">Montage, équilibrage et vente de pneus.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- TESTIMONIAL -->
<section class="py-6 py-lg-8 bg-light">
  <div class="container">
    <div class="row gy-4 gy-lg-0">
      <div class="col-lg-5">
        <div class="testimonial-box rounded-3 overflow-hidden" style="background-image:url('https://images.unsplash.com/photo-1591278169757-deac26e49555?q=80&w=900&auto=format&fit=crop'); background-size:cover; background-position:center;">
          <div class="position-absolute top-50 start-50 translate-middle">
            <a href="#" class="play-btn bg-white text-primary shadow"><i class="bi bi-play-fill"></i></a>
          </div>
          <div class="position-absolute bottom-0 start-0 m-3">
            <div class="bg-dark d-inline-block px-3 py-2 rounded-2 text-white fw-semibold small">Comment ça marche</div>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="ps-lg-5">
          <span class="fw-semibold text-primary">Témoignages</span>
          <h2 class="h1 mt-3 mb-0">Ce que disent nos clients</h2>
          <p class="text-muted mb-4">L'avis de ceux qui utilisent GarageCenter au quotidien.</p>

          <div class="row g-3">
            <div class="col-md-6">
              <div class="card h-100">
                <div class="card-body">
                  <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="https://i.pravatar.cc/100?img=15" class="avatar-lg rounded-circle" alt="client">
                    <div>
                      <h3 class="h6 mb-0">Éric N.</h3>
                      <small class="text-muted">Client — Bujumbura</small>
                    </div>
                  </div>
                  <p class="mb-0 small">« J'ai trouvé un garage sérieux en 5 minutes, et le suivi de mon véhicule est bien plus simple. »</p>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card h-100">
                <div class="card-body">
                  <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="https://i.pravatar.cc/100?img=48" class="avatar-lg rounded-circle" alt="garagiste">
                    <div>
                      <h3 class="h6 mb-0">Alice M.</h3>
                      <small class="text-muted">Garagiste — MotorPlus</small>
                    </div>
                  </div>
                  <p class="mb-0 small">« Depuis GarageCenter, je gère mon stock et mes rendez-vous sans jongler entre plusieurs outils. »</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TARIFS -->
<section id="tarifs" class="py-6 py-lg-8">
  <div class="container">
    <div class="text-center mb-6">
      <span class="fw-semibold text-primary">Abonnement garage</span>
      <h2 class="h1 mt-3 mb-0">Un tarif simple, mensuel</h2>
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

<!-- GUIDES / RESSOURCES -->
<section id="guides" class="py-6 py-lg-8">
  <div class="container">
    <div class="row mb-6">
      <div class="col-lg-8">
        <span class="fw-semibold text-primary">Guides et ressources</span>
        <h2 class="h1 mt-3 mb-0">Des conseils pour bien entretenir votre véhicule</h2>
        <p class="text-muted mb-0">Nos guides gratuits pour mieux choisir un garage et comprendre l'entretien automobile.</p>
      </div>
    </div>
    <div class="row g-4">

      <div class="col-lg-4 col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="svc-icon-lg bg-primary-subtle text-primary mb-4"><i class="bi bi-search"></i></div>
            <h3 class="h5">Bien choisir son garage</h3>
            <p class="text-muted mb-0">Les critères essentiels pour repérer un garage fiable près de chez vous.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="svc-icon-lg bg-warning-subtle text-warning-emphasis mb-4"><i class="bi bi-calendar2-week"></i></div>
            <h3 class="h5">Calendrier d'entretien</h3>
            <p class="text-muted mb-0">Vidange, freins, pneus : à quelle fréquence entretenir votre véhicule.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="svc-icon-lg bg-success-subtle text-success-emphasis mb-4"><i class="bi bi-shop-window"></i></div>
            <h3 class="h5">Guide de l'abonnement garage</h3>
            <p class="text-muted mb-0">Comprendre les formules et bien choisir la vôtre en tant que garagiste.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="svc-icon-lg bg-info-subtle text-info-emphasis mb-4"><i class="bi bi-battery-charging"></i></div>
            <h3 class="h5">Entretenir sa batterie</h3>
            <p class="text-muted mb-0">Les bons réflexes pour prolonger la durée de vie de votre batterie.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="svc-icon-lg bg-danger-subtle text-danger-emphasis mb-4"><i class="bi bi-droplet-half"></i></div>
            <h3 class="h5">Vidange : le guide complet</h3>
            <p class="text-muted mb-0">Type d'huile, fréquence et signes qui indiquent qu'il est temps de vidanger.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="svc-icon-lg bg-secondary-subtle text-secondary-emphasis mb-4"><i class="bi bi-tools"></i></div>
            <h3 class="h5">Préparer le contrôle technique</h3>
            <p class="text-muted mb-0">Les vérifications à faire avant de présenter votre véhicule au contrôle.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact" class="py-6 py-lg-8 bg-light">
  <div class="container">
    <div class="text-center mb-6">
      <span class="fw-semibold text-primary">Contact</span>
      <h2 class="h1 mt-3 mb-0">Une question ? Parlons-en</h2>
      <p class="text-muted mb-0">Notre équipe répond aux automobilistes comme aux garagistes.</p>
    </div>
    <div class="row justify-content-center gy-4">
      <div class="col-md-5 col-lg-4">
        <div class="card h-100 text-center">
          <div class="card-body p-4">
            <div class="svc-icon-lg bg-primary-subtle text-primary mx-auto mb-3"><i class="bi bi-shop"></i></div>
            <h3 class="h6">Bureau Bujumbura</h3>
            <p class="text-muted small mb-1">Rohero, Bujumbura, Burundi</p>
            <p class="mb-1 fw-medium small">+257 79 000 000</p>
            <p class="fw-medium mb-0 small">contact@garagecenter.bi</p>
          </div>
        </div>
      </div>
      <div class="col-md-5 col-lg-4">
        <div class="card h-100 text-center">
          <div class="card-body p-4">
            <div class="svc-icon-lg bg-primary-subtle text-primary mx-auto mb-3"><i class="bi bi-headset"></i></div>
            <h3 class="h6">Support garagistes</h3>
            <p class="text-muted small mb-1">Lun–Sam, 8h–18h</p>
            <p class="mb-1 fw-medium small">+257 79 111 111</p>
            <p class="fw-medium mb-0 small">garages@garagecenter.bi</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-6">
  <div class="container">
    <div class="bg-primary text-white rounded-4 text-center p-5">
      <h2 class="fw-bold mb-3">Prêt à digitaliser la gestion de votre garage ?</h2>
      <p class="mb-4 text-white-50">Créez votre compte, ajoutez votre garage et commencez dès aujourd'hui.</p>
      <a href="#" class="btn btn-light btn-lg fw-semibold">Créer mon compte gratuitement</a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white-50 py-6 py-lg-8">
  <div class="container">
    <div class="row gy-5 pb-5">
      <div class="col-xl-4 col-lg-12 col-md-6 col-12">
        <div class="d-flex flex-column gap-3">
          <div class="fw-bold fs-4 text-white">Garage<span class="text-primary">Center</span></div>
          <p class="mb-0 small">La plateforme SaaS qui connecte automobilistes et garages, et digitalise la gestion quotidienne d'un garage automobile.</p>
          <div class="d-flex gap-2 mt-2">
            <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
            <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-instagram"></i></a>
            <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>
      </div>
      <div class="col-xl-2 col-md-3 col-6">
        <div class="d-flex flex-column gap-3">
          <span class="text-white">Plateforme</span>
          <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
            <li><a href="#garages" class="link-light link-opacity-75 text-decoration-none">Garages</a></li>
            <li><a href="#services" class="link-light link-opacity-75 text-decoration-none">Services</a></li>
            <li><a href="#tarifs" class="link-light link-opacity-75 text-decoration-none">Tarifs</a></li>
            <li><a href="#guides" class="link-light link-opacity-75 text-decoration-none">Guides</a></li>
          </ul>
        </div>
      </div>
      <div class="col-xl-2 col-md-3 col-6">
        <div class="d-flex flex-column gap-3">
          <span class="text-white">Compte</span>
          <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
            <li><a href="/garage/login" class="link-light link-opacity-75 text-decoration-none">Connexion</a></li>
            <li><a href="inscription.html" class="link-light link-opacity-75 text-decoration-none">Créer un compte</a></li>
            <li><a href="inscription.html?intent=garage" class="link-light link-opacity-75 text-decoration-none">Inscrire un garage</a></li>
          </ul>
        </div>
      </div>
      <div class="col-xl-2 col-md-3 col-12">
        <div class="d-flex flex-column gap-3">
          <span class="text-white">Assistance</span>
          <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
            <li><a href="#contact" class="link-light link-opacity-75 text-decoration-none">Contact</a></li>
            <li><a href="#" class="link-light link-opacity-75 text-decoration-none">FAQ</a></li>
            <li><a href="#" class="link-light link-opacity-75 text-decoration-none">Aide</a></li>
          </ul>
        </div>
      </div>
      <div class="col-xl-2 col-lg-3 col-md-6 col-12">
        <div class="d-flex flex-column gap-3">
          <span class="text-white">Contact</span>
          <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
            <li>Tél : <span class="fw-semibold text-white-50">+257 79 000 000</span></li>
            <li>Horaires : <span class="fw-semibold text-white-50">8h–18h</span></li>
            <li>Email : <span class="fw-semibold text-white-50">contact@garagecenter.bi</span></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="row align-items-center border-top border-secondary pt-3 g-2">
      <div class="col-lg-6 col-12 text-center text-lg-start small">
        <span>© 2026 GarageCenter. Tous droits réservés.</span>
      </div>
      <div class="col-lg-6 col-12">
        <nav class="nav justify-content-center justify-content-lg-end small">
          <a class="nav-link link-light link-opacity-75 px-2" href="#">Conditions d'utilisation</a>
          <a class="nav-link link-light link-opacity-75 px-2" href="#">Confidentialité</a>
        </nav>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>