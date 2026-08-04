<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>AutoPro Bujumbura — Fiche garage | GarageCenter</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  /* ===== Recoloration : tout passe par la variable --bs-primary de Bootstrap ===== */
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
  .nav-pills .nav-link.active{ background-color: var(--bs-primary); }
  .nav-pills .nav-link{ color:#44403C; }
  .icon-link.link-primary:hover{ color:#9A3412 !important; }

  /* ===== Échelle d'espacement 6/7/8 ===== */
  .py-6{ padding-top:var(--spacer-6) !important; padding-bottom:var(--spacer-6) !important; }
  .py-7{ padding-top:var(--spacer-7) !important; padding-bottom:var(--spacer-7) !important; }
  .py-8{ padding-top:var(--spacer-8) !important; padding-bottom:var(--spacer-8) !important; }
  .mb-6{ margin-bottom:var(--spacer-6) !important; }
  .mt-n6{ margin-top:calc(var(--spacer-6) * -1) !important; }
  .mt-n7{ margin-top:calc(var(--spacer-7) * -1) !important; }
  @media (min-width: 992px){
    .py-lg-6{ padding-top:var(--spacer-6) !important; padding-bottom:var(--spacer-6) !important; }
    .py-lg-8{ padding-top:var(--spacer-8) !important; padding-bottom:var(--spacer-8) !important; }
    .mt-lg-n7{ margin-top:calc(var(--spacer-7) * -1) !important; }
  }

  /* Structure page garage */
  .cover-banner{ height:280px; background-size:cover; background-position:center; position:relative; }
  .cover-banner::after{
    content:""; position:absolute; inset:0;
    background:linear-gradient(180deg, rgba(0,0,0,.15) 0%, rgba(0,0,0,.55) 100%);
  }
  .garage-logo{
    width:110px; height:110px; object-fit:cover; border-radius:1rem;
    border:6px solid #fff; background:#fff;
  }
  .sticky-subnav{ position:sticky; top:0; z-index:1020; background:#fff; }
  .svc-icon-lg{ width:56px; height:56px; border-radius:.9rem; display:flex; align-items:center; justify-content:center; font-size:1.4rem; flex-shrink:0; }
  .card-hover{ transition:transform .15s ease, box-shadow .15s ease; }
  .card-hover:hover{ transform:translateY(-4px); box-shadow:0 .75rem 1.5rem rgba(0,0,0,.1); }
  .table-pieces thead th{ font-size:.8rem; text-transform:uppercase; letter-spacing:.03em; color:#78716C; border-bottom-width:1px; }
  .mini-cover{ height:130px; background-size:cover; background-position:center; }
  .avatar-md{ width:52px; height:52px; object-fit:cover; }
</style>
</head>
<body class="bg-white">

<!-- UTILITY TOP BAR -->
<div class="container border-bottom py-2 d-none d-md-block">
  <div class="row align-items-center">
    <div class="col">
      <div class="d-flex align-items-center gap-4">
        <div class="d-flex align-items-center gap-2">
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
        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-body">
          <i class="bi bi-person"></i>
          <span class="small fw-medium">Créer un compte</span>
        </a>
        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-body">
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
    <a class="navbar-brand fw-bold fs-4" href="index.html">Garage<span class="text-primary">Center</span></a>
    <div class="ms-auto d-flex align-items-center order-lg-3">
      <a href="index.html#tarifs" class="btn btn-primary">Inscrire mon garage</a>
    </div>
    <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#nav1">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav1">
      <ul class="navbar-nav mt-3 mt-lg-0 mx-lg-auto">
        <li class="nav-item"><a class="nav-link active" href="index.html#garages">Garages</a></li>
        <li class="nav-item"><a class="nav-link" href="index.html#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="index.html#tarifs">Tarifs</a></li>
        <li class="nav-item"><a class="nav-link" href="index.html#guides">Guides</a></li>
        <li class="nav-item"><a class="nav-link" href="index.html#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- BREADCRUMB -->
<div class="container py-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb mb-0 small">
      <li class="breadcrumb-item"><a href="index.html" class="link-primary text-decoration-none">Accueil</a></li>
      <li class="breadcrumb-item"><a href="index.html#garages" class="link-primary text-decoration-none">Garages</a></li>
      <li class="breadcrumb-item active text-muted" aria-current="page">AutoPro Bujumbura</li>
    </ol>
  </nav>
</div>

<!-- COVER -->
<div class="cover-banner" style="background-image:url('https://images.unsplash.com/photo-1723099971299-3789db53604c?q=80&w=1600&auto=format&fit=crop');">
  <div class="container h-100 d-flex align-items-end pb-3 position-relative">
    <span class="badge bg-success position-absolute top-0 end-0 m-3"><i class="bi bi-check-circle-fill me-1"></i>Statut : Actif</span>
  </div>
</div>

<!-- FICHE GARAGE (carte superposée) -->
<div class="container">
  <div class="bg-white shadow rounded-3 mt-n7 border position-relative p-4 p-lg-5">
    <div class="row gy-4 align-items-center">
      <div class="col-lg-auto text-center text-lg-start">
        <img src="https://images.unsplash.com/photo-1723099971299-3789db53604c?q=80&w=300&auto=format&fit=crop" class="garage-logo shadow-sm" alt="Logo AutoPro Bujumbura">
      </div>
      <div class="col-lg">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
          <h1 class="h2 fw-bold mb-0">AutoPro Bujumbura</h1>
          <span class="badge bg-primary-subtle text-primary-emphasis"><i class="bi bi-patch-check-fill me-1"></i>Garage vérifié</span>
        </div>
        <div class="d-flex flex-wrap gap-3 text-muted small mb-2">
          <span><i class="bi bi-geo-alt me-1"></i>Avenue de la Mission, Rohero, Bujumbura</span>
          <span><i class="bi bi-telephone me-1"></i>+257 79 000 000</span>
          <span><i class="bi bi-envelope me-1"></i>autopro.bujumbura@garagecenter.bi</span>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="text-warning"><i class="bi bi-star-fill"></i></span>
          <span class="fw-semibold">4.8</span>
          <span class="text-muted small">(132 avis)</span>
          <span class="text-muted small">· Responsable : Jean-Claude Ndayishimiye</span>
        </div>
      </div>
      <div class="col-lg-auto">
        <div class="d-flex flex-wrap gap-2">
          <a href="tel:+25779000000" class="btn btn-outline-secondary"><i class="bi bi-telephone me-1"></i>Appeler</a>
          <a href="#" class="btn btn-outline-secondary"><i class="bi bi-signpost-2 me-1"></i>Itinéraire</a>
          <a href="#" class="btn btn-primary"><i class="bi bi-calendar-check me-1"></i>Prendre rendez-vous</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SOUS-NAVIGATION -->
<div class="sticky-subnav border-bottom mt-5">
  <div class="container">
    <ul class="nav nav-pills gap-2 py-3 flex-nowrap overflow-auto">
      <li class="nav-item"><a class="nav-link active rounded-pill px-3" href="#apropos">À propos</a></li>
      <li class="nav-item"><a class="nav-link rounded-pill px-3" href="#services">Services</a></li>
      <li class="nav-item"><a class="nav-link rounded-pill px-3" href="#pieces">Pièces disponibles</a></li>
      <li class="nav-item"><a class="nav-link rounded-pill px-3" href="#contact">Contact</a></li>
    </ul>
  </div>
</div>

<!-- STATS RAPIDES -->
<div class="container">
  <div class="row justify-content-around py-4 gy-3 text-center border-bottom">
    <div class="col-6 col-lg-3">
      <div class="h4 mb-0 fw-bold text-primary">5</div>
      <span class="text-muted small">Services proposés</span>
    </div>
    <div class="col-6 col-lg-3">
      <div class="h4 mb-0 fw-bold text-primary">6</div>
      <span class="text-muted small">Références de pièces</span>
    </div>
    <div class="col-6 col-lg-3">
      <div class="h4 mb-0 fw-bold text-primary">4.8/5</div>
      <span class="text-muted small">Note moyenne</span>
    </div>
    <div class="col-6 col-lg-3">
      <div class="h4 mb-0 fw-bold text-primary">2024</div>
      <span class="text-muted small">Garage actif depuis</span>
    </div>
  </div>
</div>

<!-- A PROPOS -->
<section id="apropos" class="py-6 py-lg-8">
  <div class="container">
    <div class="row gy-5">
      <div class="col-lg-7">
        <span class="fw-semibold text-primary">Présentation</span>
        <h2 class="h1 mt-2 mb-3">À propos d'AutoPro Bujumbura</h2>
        <p class="text-muted">Atelier polyvalent spécialisé en mécanique générale et diagnostic électronique, AutoPro Bujumbura accompagne particuliers et professionnels depuis son atelier de Rohero. L'équipe met un point d'honneur à fournir un diagnostic précis avant toute intervention et à utiliser des pièces de qualité, avec ou sans garantie selon la référence choisie.</p>
        <p class="text-muted mb-0">Le garage dispose d'un pont élévateur, d'une valise de diagnostic multimarques et d'un espace d'attente climatisé pour les clients.</p>
      </div>
      <div class="col-lg-5">
        <div class="card border-0 bg-light h-100">
          <div class="card-body p-4">
            <h3 class="h6 text-uppercase text-muted mb-3">Informations pratiques</h3>
            <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
              <li class="d-flex gap-3">
                <i class="bi bi-geo-alt text-primary"></i>
                <span class="small">Avenue de la Mission, Rohero, Bujumbura</span>
              </li>
              <li class="d-flex gap-3">
                <i class="bi bi-telephone text-primary"></i>
                <span class="small">+257 79 000 000</span>
              </li>
              <li class="d-flex gap-3">
                <i class="bi bi-envelope text-primary"></i>
                <span class="small">autopro.bujumbura@garagecenter.bi</span>
              </li>
              <li class="d-flex gap-3">
                <i class="bi bi-person text-primary"></i>
                <span class="small">Responsable : Jean-Claude Ndayishimiye</span>
              </li>
              <li class="d-flex gap-3">
                <i class="bi bi-clock text-primary"></i>
                <span class="small">Lun–Sam : 8h00–18h00</span>
              </li>
              <li class="d-flex gap-3">
                <i class="bi bi-patch-check text-primary"></i>
                <span class="small">Statut : Actif — abonné depuis janvier 2024</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES DU GARAGE -->
<section id="services" class="py-6 py-lg-8 bg-light">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="fw-semibold text-primary">Ce que propose ce garage</span>
        <h2 class="h1 mt-2 mb-0">Services disponibles</h2>
        <p class="text-muted mb-0">Tarifs de base indicatifs — le prix final peut varier selon le véhicule et le diagnostic.</p>
      </div>
    </div>

    <div class="row g-4">

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm">
          <div class="card-body">
            <div class="d-flex align-items-start gap-3 mb-3">
              <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-droplet-half"></i></div>
              <div>
                <h3 class="h6 mb-1">Vidange moteur</h3>
                <span class="badge bg-success-subtle text-success-emphasis">Actif</span>
              </div>
            </div>
            <p class="text-muted small mb-3">Vidange complète avec huile et filtre, contrôle des niveaux inclus.</p>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted"><i class="bi bi-clock me-1"></i>45 min</span>
              <span class="fw-bold text-primary">15 000 BIF</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm">
          <div class="card-body">
            <div class="d-flex align-items-start gap-3 mb-3">
              <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-cpu"></i></div>
              <div>
                <h3 class="h6 mb-1">Diagnostic électronique</h3>
                <span class="badge bg-success-subtle text-success-emphasis">Actif</span>
              </div>
            </div>
            <p class="text-muted small mb-3">Lecture des codes défauts via valise multimarques et rapport détaillé.</p>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted"><i class="bi bi-clock me-1"></i>30 min</span>
              <span class="fw-bold text-primary">20 000 BIF</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm">
          <div class="card-body">
            <div class="d-flex align-items-start gap-3 mb-3">
              <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-snow2"></i></div>
              <div>
                <h3 class="h6 mb-1">Climatisation</h3>
                <span class="badge bg-success-subtle text-success-emphasis">Actif</span>
              </div>
            </div>
            <p class="text-muted small mb-3">Contrôle d'étanchéité, recharge de gaz et vérification du compresseur.</p>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted"><i class="bi bi-clock me-1"></i>1h00</span>
              <span class="fw-bold text-primary">25 000 BIF</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm">
          <div class="card-body">
            <div class="d-flex align-items-start gap-3 mb-3">
              <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-disc"></i></div>
              <div>
                <h3 class="h6 mb-1">Freinage</h3>
                <span class="badge bg-success-subtle text-success-emphasis">Actif</span>
              </div>
            </div>
            <p class="text-muted small mb-3">Remplacement des plaquettes et contrôle des disques avant/arrière.</p>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted"><i class="bi bi-clock me-1"></i>1h30</span>
              <span class="fw-bold text-primary">30 000 BIF</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm">
          <div class="card-body">
            <div class="d-flex align-items-start gap-3 mb-3">
              <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-wrench-adjustable"></i></div>
              <div>
                <h3 class="h6 mb-1">Révision générale</h3>
                <span class="badge bg-success-subtle text-success-emphasis">Actif</span>
              </div>
            </div>
            <p class="text-muted small mb-3">Contrôle complet du véhicule : niveaux, freins, suspensions, éclairage.</p>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
              <span class="small text-muted"><i class="bi bi-clock me-1"></i>2h00</span>
              <span class="fw-bold text-primary">45 000 BIF</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 card-hover shadow-sm border-dashed">
          <div class="card-body d-flex flex-column align-items-center justify-content-center text-center h-100 py-5">
            <i class="bi bi-question-circle text-muted fs-3 mb-2"></i>
            <p class="text-muted small mb-0">Vous ne trouvez pas le service recherché ?<br>Contactez directement le garage.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- PIECES DISPONIBLES -->
<section id="pieces" class="py-6 py-lg-8">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="fw-semibold text-primary">Stock du garage</span>
        <h2 class="h1 mt-2 mb-0">Pièces disponibles</h2>
        <p class="text-muted mb-0">Disponibilité indicative, susceptible d'évoluer selon les entrées et sorties de stock.</p>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-pieces align-middle">
        <thead>
          <tr>
            <th>Référence</th>
            <th>Pièce</th>
            <th>Prix unitaire</th>
            <th>Disponibilité</th>
            <th>Garantie</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="text-muted small">FH-2201</td>
            <td class="fw-medium">Filtre à huile</td>
            <td>8 000 BIF <span class="text-muted small">/ pièce</span></td>
            <td><span class="badge bg-success-subtle text-success-emphasis"><i class="bi bi-check-circle me-1"></i>En stock (24)</span></td>
            <td class="text-muted small">6 mois</td>
          </tr>
          <tr>
            <td class="text-muted small">PF-1042</td>
            <td class="fw-medium">Plaquettes de frein avant</td>
            <td>35 000 BIF <span class="text-muted small">/ jeu</span></td>
            <td><span class="badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-exclamation-triangle me-1"></i>Stock faible (6)</span></td>
            <td class="text-muted small">—</td>
          </tr>
          <tr>
            <td class="text-muted small">FA-3305</td>
            <td class="fw-medium">Filtre à air</td>
            <td>12 000 BIF <span class="text-muted small">/ pièce</span></td>
            <td><span class="badge bg-success-subtle text-success-emphasis"><i class="bi bi-check-circle me-1"></i>En stock (15)</span></td>
            <td class="text-muted small">—</td>
          </tr>
          <tr>
            <td class="text-muted small">HM-5030</td>
            <td class="fw-medium">Huile moteur 5W30 (5L)</td>
            <td>45 000 BIF <span class="text-muted small">/ bidon</span></td>
            <td><span class="badge bg-danger-subtle text-danger-emphasis"><i class="bi bi-x-circle me-1"></i>Rupture de stock</span></td>
            <td class="text-muted small">—</td>
          </tr>
          <tr>
            <td class="text-muted small">BAT-60A</td>
            <td class="fw-medium">Batterie 60Ah</td>
            <td>150 000 BIF <span class="text-muted small">/ pièce</span></td>
            <td><span class="badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-exclamation-triangle me-1"></i>Stock faible (3)</span></td>
            <td class="text-muted small">12 mois</td>
          </tr>
          <tr>
            <td class="text-muted small">CD-7789</td>
            <td class="fw-medium">Courroie de distribution</td>
            <td>60 000 BIF <span class="text-muted small">/ pièce</span></td>
            <td><span class="badge bg-success-subtle text-success-emphasis"><i class="bi bi-check-circle me-1"></i>En stock (12)</span></td>
            <td class="text-muted small">12 mois</td>
          </tr>
        </tbody>
      </table>
    </div>
    <p class="text-muted small mt-3 mb-0"><i class="bi bi-info-circle me-1"></i>Le stock affiché est mis à jour par le garage ; contactez-le pour confirmer la disponibilité avant votre visite.</p>
  </div>
</section>

<!-- CONTACT / CTA -->
<section id="contact" class="py-6 py-lg-8 bg-light">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body p-4 p-lg-5">
            <span class="fw-semibold text-primary">Contact</span>
            <h2 class="h3 mt-2 mb-4">Prendre contact avec AutoPro Bujumbura</h2>
            <ul class="list-unstyled d-flex flex-column gap-3 mb-4">
              <li class="d-flex gap-3">
                <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-geo-alt"></i></div>
                <div>
                  <div class="fw-medium">Adresse</div>
                  <span class="text-muted small">Avenue de la Mission, Rohero, Bujumbura</span>
                </div>
              </li>
              <li class="d-flex gap-3">
                <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-telephone"></i></div>
                <div>
                  <div class="fw-medium">Téléphone</div>
                  <span class="text-muted small">+257 79 000 000</span>
                </div>
              </li>
              <li class="d-flex gap-3">
                <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-envelope"></i></div>
                <div>
                  <div class="fw-medium">Email</div>
                  <span class="text-muted small">autopro.bujumbura@garagecenter.bi</span>
                </div>
              </li>
            </ul>
            <div class="d-flex flex-wrap gap-2">
              <a href="tel:+25779000000" class="btn btn-outline-secondary"><i class="bi bi-telephone me-1"></i>Appeler</a>
              <a href="#" class="btn btn-primary"><i class="bi bi-calendar-check me-1"></i>Prendre rendez-vous</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="rounded-3 overflow-hidden shadow-sm h-100" style="min-height:280px; background-image:url('https://images.unsplash.com/photo-1465447142348-e9952c393450?q=80&w=900&auto=format&fit=crop'); background-size:cover; background-position:center;"></div>
      </div>
    </div>
  </div>
</section>

<!-- GARAGES SIMILAIRES -->
<section class="py-6 py-lg-8">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-7">
        <span class="fw-semibold text-primary">À découvrir aussi</span>
        <h2 class="h1 mt-2 mb-0">Garages similaires</h2>
      </div>
    </div>
    <div class="row g-4">

      <div class="col-md-6 col-lg-4">
        <a href="garage-detail.html" class="text-decoration-none text-body">
          <div class="card h-100 card-hover shadow-sm">
            <div class="mini-cover" style="background-image:url('https://images.unsplash.com/photo-1675034743372-672c3c3f8377?q=80&w=800&auto=format&fit=crop');"></div>
            <div class="card-body">
              <h3 class="h6 mb-1">SpeedFix Garage</h3>
              <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Kinindo, Bujumbura</p>
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Carrosserie</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis">Peinture</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-lg-4">
        <a href="garage-detail.html" class="text-decoration-none text-body">
          <div class="card h-100 card-hover shadow-sm">
            <div class="mini-cover" style="background-image:url('https://images.unsplash.com/photo-1596986952526-3be237187071?q=80&w=800&auto=format&fit=crop');"></div>
            <div class="card-body">
              <h3 class="h6 mb-1">MotorPlus Services</h3>
              <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Gitega, Centre-ville</p>
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Vidange</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis">Freins</span>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-lg-4">
        <a href="garage-detail.html" class="text-decoration-none text-body">
          <div class="card h-100 card-hover shadow-sm">
            <div class="mini-cover" style="background-image:url('https://images.unsplash.com/photo-1591278169757-deac26e49555?q=80&w=800&auto=format&fit=crop');"></div>
            <div class="card-body">
              <h3 class="h6 mb-1">TechAuto Garage</h3>
              <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> Muha, Bujumbura</p>
              <span class="badge bg-secondary-subtle text-secondary-emphasis me-1">Mécanique</span>
              <span class="badge bg-secondary-subtle text-secondary-emphasis">Suspension</span>
            </div>
          </div>
        </a>
      </div>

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
            <li><a href="index.html#garages" class="link-light link-opacity-75 text-decoration-none">Garages</a></li>
            <li><a href="index.html#services" class="link-light link-opacity-75 text-decoration-none">Services</a></li>
            <li><a href="index.html#tarifs" class="link-light link-opacity-75 text-decoration-none">Tarifs</a></li>
            <li><a href="index.html#guides" class="link-light link-opacity-75 text-decoration-none">Guides</a></li>
          </ul>
        </div>
      </div>
      <div class="col-xl-2 col-md-3 col-6">
        <div class="d-flex flex-column gap-3">
          <span class="text-white">Compte</span>
          <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
            <li><a href="#" class="link-light link-opacity-75 text-decoration-none">Connexion</a></li>
            <li><a href="#" class="link-light link-opacity-75 text-decoration-none">Créer un compte</a></li>
            <li><a href="#" class="link-light link-opacity-75 text-decoration-none">Inscrire un garage</a></li>
          </ul>
        </div>
      </div>
      <div class="col-xl-2 col-md-3 col-12">
        <div class="d-flex flex-column gap-3">
          <span class="text-white">Assistance</span>
          <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
            <li><a href="index.html#contact" class="link-light link-opacity-75 text-decoration-none">Contact</a></li>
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