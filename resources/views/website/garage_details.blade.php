<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $garage->nom }} | GarageCenter</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
  /* ==========================================================================
    VARIABLES & DESIGN SYSTEM (Compatible avec votre Header)
   ========================================================================== */
  :root {
    --bs-primary: #C2410C;
    --bs-primary-rgb: 194, 65, 12;
    --bs-primary-hover: #9A3412;
    --bs-primary-subtle: #FFEDD5;
    --bs-primary-border-subtle: #FED7AA;
  }

  /* Surcharge des composants boutons Bootstrap */
  .btn-primary {
    background-color: var(--bs-primary) !important;
    border-color: var(--bs-primary) !important;
    color: #FFFFFF !important;
  }

  .btn-primary:hover,
  .btn-primary:focus,
  .btn-primary:active {
    background-color: var(--bs-primary-hover) !important;
    border-color: var(--bs-primary-hover) !important;
  }

  .btn-outline-primary {
    color: var(--bs-primary) !important;
    border-color: var(--bs-primary) !important;
  }

  .btn-outline-primary:hover {
    background-color: var(--bs-primary) !important;
    color: #FFFFFF !important;
  }

  /* Couleurs de texte et fonds utilitaires */
  .text-primary {
    color: var(--bs-primary) !important;
  }

  .bg-primary-subtle {
    background-color: var(--bs-primary-subtle) !important;
  }

  .text-primary-emphasis {
    color: #9A3412 !important;
  }

  /* ==========================================================================
    COMPOSANTS DE LA FICHE GARAGE
    ========================================================================== */

  /* Bannière de couverture */
  .cover-banner {
    height: 280px;
    background-size: cover;
    background-position: center;
    border-radius: 0.75rem;
    position: relative;
  }

  /* Logo du garage superposé */
  .garage-logo {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 0.75rem;
    border: 4px solid #FFFFFF;
  }

  /* Retrait négatif pour la carte d'en-tête superposée */
  .mt-n5 {
    margin-top: -3rem !important;
  }

  /* Icônes de services */
  .svc-icon-lg {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 0.5rem;
    font-size: 1.35rem;
    flex-shrink: 0;
  }

  /* Navigation collante (Sticky Subnav) */
  .sticky-subnav {
    position: sticky;
    top: 0;
    background-color: #FFFFFF;
    z-index: 1020;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
  }

  .sticky-subnav .nav-link {
    color: #4B5563;
    font-weight: 500;
    transition: all 0.2s ease-in-out;
  }

  .sticky-subnav .nav-link.active,
  .sticky-subnav .nav-link:hover {
    background-color: var(--bs-primary-subtle);
    color: var(--bs-primary);
  }

  /* Effets de survol sur les cartes */
  .card-hover {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }

  .card-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.08) !important;
  }

  /* Bordures en pointillés */
  .border-dashed {
    border: 2px dashed #D1D5DB !important;
  }

  /* Table des pièces */
  .table-pieces th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.05em;
    color: #6B7280;
  }

  /* Espacements personnalisés */
  .py-6 {
    padding-top: 4rem !important;
    padding-bottom: 4rem !important;
  }

  @media (min-width: 992px) {
    .py-lg-8 {
      padding-top: 6rem !important;
      padding-bottom: 6rem !important;
    }
  }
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
        @guest
          <a href="{{ route('garage.inscription') }}" class="d-flex align-items-center gap-2 text-decoration-none text-body">
            <i class="bi bi-person"></i>
            <span class="small fw-medium">Créer un compte</span>
          </a>
          <a href="{{ route('garage.login') }}" class="d-flex align-items-center gap-2 text-decoration-none text-body">
            <i class="bi bi-box-arrow-in-right"></i>
            <span class="small fw-medium">Connexion</span>
          </a>
        @endguest

        @auth
          <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-primary fw-bold">
            <i class="bi bi-speedometer2"></i>
            <span class="small">Mon Espace ({{ auth()->user()->prenom }})</span>
          </a>
        @endauth
      </div>
    </div>
  </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white py-3">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="{{ route('garage.index') }}">Garage<span class="text-primary">Center</span></a>
    <div class="ms-auto d-flex align-items-center order-lg-3">
      <a href="{{ route('garage.inscription', ['intent' => 'garage']) }}" class="btn btn-primary">Inscrire mon garage</a>
    </div>
    <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#nav1">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav1">
      <ul class="navbar-nav mt-3 mt-lg-0 mx-lg-auto">
        <li class="nav-item"><a class="nav-link active" href="{{ route('garage.index') }}#garages">Garages</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('garage.index') }}#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('garage.index') }}#tarifs">Tarifs</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('garage.index') }}#guides">Guides</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('garage.index') }}#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- BREADCRUMB -->
<div class="container py-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb mb-0 small">
      <li class="breadcrumb-item"><a href="{{ route('garage.index') }}" class="link-primary text-decoration-none">Accueil</a></li>
      <li class="breadcrumb-item"><a href="{{ route('garage.index') }}#garages" class="link-primary text-decoration-none">Garages</a></li>
      <li class="breadcrumb-item active text-muted" aria-current="page">{{ $garage->nom }}</li>
    </ol>
  </nav>
</div>

<!-- COVER -->
<div class="container">
  <div class="cover-banner position-relative" style="background-image:url('{{ $garage->imageCouvertureUrl() }}');">
    <div class="container h-100 d-flex align-items-end pb-3 position-relative">
      @if($garage->estActif())
        <span class="badge bg-success position-absolute top-0 end-0 m-3"><i class="bi bi-check-circle-fill me-1"></i>Statut : Actif</span>
      @else
        <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-3"><i class="bi bi-clock me-1"></i>Statut : En attente</span>
      @endif
    </div>
  </div>
</div>

<!-- FICHE GARAGE (carte superposée) -->
<div class="container">
  <div class="bg-white shadow rounded-3 mt-n5 border position-relative p-4 p-lg-5">
    <div class="row gy-4 align-items-center">
      <div class="col-lg-auto text-center text-lg-start">
        <img src="{{ $garage->imageCouvertureUrl() }}" class="garage-logo shadow-sm" alt="Logo {{ $garage->nom }}">
      </div>
      <div class="col-lg">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
          <h1 class="h2 fw-bold mb-0">{{ $garage->nom }}</h1>
          <span class="badge bg-primary-subtle text-primary-emphasis"><i class="bi bi-patch-check-fill me-1"></i>Garage vérifié</span>
        </div>
        <div class="d-flex flex-wrap gap-3 text-muted small mb-2">
          <span><i class="bi bi-geo-alt me-1"></i>{{ $garage->adresse ?? 'Adresse non spécifiée' }}</span>
          <span><i class="bi bi-telephone me-1"></i>{{ $garage->telephone ?? 'Non renseigné' }}</span>
          <span><i class="bi bi-envelope me-1"></i>{{ $garage->email }}</span>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="text-warning"><i class="bi bi-star-fill"></i></span>
          <span class="fw-semibold">4.8</span>
          <span class="text-muted small">({{ $garage->reviews_count ?? 0 }} avis)</span>
          <span class="text-muted small">· Responsable : {{ $garage->responsable ?? 'Direction' }}</span>
        </div>
      </div>
      <div class="col-lg-auto">
        <div class="d-flex flex-wrap gap-2">
          @if($garage->telephone)
            <a href="tel:{{ $garage->telephone }}" class="btn btn-outline-secondary"><i class="bi bi-telephone me-1"></i>Appeler</a>
          @endif
          <a href="#contact" class="btn btn-outline-secondary"><i class="bi bi-signpost-2 me-1"></i>Itinéraire</a>
          
          @auth
            <a href="{{ route('client.rdv.create', ['garage' => $garage->id]) }}" class="btn btn-primary"><i class="bi bi-calendar-check me-1"></i>Prendre rendez-vous</a>
          @else
            <a href="{{ route('garage.login') }}" class="btn btn-primary"><i class="bi bi-calendar-check me-1"></i>Connectez-vous pour RDV</a>
          @endauth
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
      <div class="h4 mb-0 fw-bold text-primary">{{ $garage->services_count ?? $garage->services->count() }}</div>
      <span class="text-muted small">Services proposés</span>
    </div>
    <div class="col-6 col-lg-3">
      <div class="h4 mb-0 fw-bold text-primary">{{ $garage->pieces_count ?? $garage->pieces->count() }}</div>
      <span class="text-muted small">Références de pièces</span>
    </div>
    <div class="col-6 col-lg-3">
      <div class="h4 mb-0 fw-bold text-primary">4.8/5</div>
      <span class="text-muted small">Note moyenne</span>
    </div>
    <div class="col-6 col-lg-3">
      <div class="h4 mb-0 fw-bold text-primary">{{ $garage->created_at->format('Y') }}</div>
      <span class="text-muted small">Garage actif depuis</span>
    </div>
  </div>
</div>

<!-- A PROPOS -->
<section id="apropos" class="py-6 py-lg-8">
  <div class="container">
    <div class="row gy-5">
      <div class="col-lg-7">
        <span class="fw-semibold text-primary d-block mb-1">Présentation</span>
        <h2 class="h1 mt-2 mb-3">À propos de {{ $garage->nom }}</h2>
        <p class="text-muted">
          {{ $garage->informations_complementaires ?? 'Atelier mécanique et diagnostic automobile professionnel. Nous mettons notre expertise au service de votre véhicule pour garantir votre sécurité et des prestations de qualité.' }}
        </p>
      </div>
      <div class="col-lg-5">
        <div class="card border-0 bg-light h-100">
          <div class="card-body p-4">
            <h3 class="h6 text-uppercase text-muted mb-3">Informations pratiques</h3>
            
            <!-- LISTE EN MODE BLOCK (SANS FLEXBOX) -->
            <ul class="list-unstyled mb-0">
              <li class="mb-3">
                <i class="bi bi-geo-alt text-primary me-2"></i>
                <span class="small">{{ $garage->adresse ?? 'Non spécifiée' }}</span>
              </li>
              <li class="mb-3">
                <i class="bi bi-telephone text-primary me-2"></i>
                <span class="small">{{ $garage->telephone ?? 'Non renseigné' }}</span>
              </li>
              <li class="mb-3">
                <i class="bi bi-envelope text-primary me-2"></i>
                <span class="small">{{ $garage->email }}</span>
              </li>
              <li class="mb-3">
                <i class="bi bi-person text-primary me-2"></i>
                <span class="small">Responsable : {{ $garage->responsable ?? 'Non spécifié' }}</span>
              </li>
              <li class="mb-3">
                <i class="bi bi-clock text-primary me-2"></i>
                <span class="small">Lun–Sam : 8h00–18h00</span>
              </li>
              <li class="mb-0">
                <i class="bi bi-patch-check text-primary me-2"></i>
                <span class="small">Statut : {{ $garage->statut }} — membre depuis {{ $garage->created_at->translatedFormat('F Y') }}</span>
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
      @forelse($garage->services as $service)
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 card-hover shadow-sm">
            <div class="card-body">
              <div class="d-flex align-items-start gap-3 mb-3">
                <div class="svc-icon-lg bg-primary-subtle text-primary">
                  <i class="bi bi-wrench-adjustable"></i>
                </div>
                <div>
                  <h3 class="h6 mb-1">{{ $service->nom }}</h3>
                  @if($service->est_actif ?? true)
                    <span class="badge bg-success-subtle text-success-emphasis">Actif</span>
                  @else
                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Inactif</span>
                  @endif
                </div>
              </div>
              <p class="text-muted small mb-3">{{ Str::limit($service->description ?? 'Service mécanique et entretien régulier.', 90) }}</p>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <span class="small text-muted"><i class="bi bi-clock me-1"></i>{{ $service->duree_estimee ?? 45 }} min</span>
                <span class="fw-bold text-primary">{{ number_format($service->prix_base, 0, ',', ' ') }} BIF</span>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center py-4">
          <p class="text-muted mb-0">Aucun service répertorié pour le moment dans cet atelier.</p>
        </div>
      @endforelse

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
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>Référence</th>
            <th>Pièce</th>
            <th>Prix unitaire</th>
            <th>Disponibilité</th>
            <th>Garantie</th>
          </tr>
        </thead>
        <tbody>
          @forelse($garage->pieces as $piece)
            <tr>
              <td class="text-muted small">{{ $piece->reference ?? 'REF-'.$piece->id }}</td>
              <td class="fw-medium">{{ $piece->nom }}</td>
              <td>{{ number_format($piece->prix_unitaire, 0, ',', ' ') }} BIF <span class="text-muted small">/ {{ $piece->unite ?? 'unité' }}</span></td>
              <td>
                @if($piece->quantite_stock > 5)
                  <span class="badge bg-success-subtle text-success-emphasis"><i class="bi bi-check-circle me-1"></i>En stock ({{ $piece->quantite_stock }})</span>
                @elseif($piece->quantite_stock > 0)
                  <span class="badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-exclamation-triangle me-1"></i>Stock faible ({{ $piece->quantite_stock }})</span>
                @else
                  <span class="badge bg-danger-subtle text-danger-emphasis"><i class="bi bi-x-circle me-1"></i>Rupture de stock</span>
                @endif
              </td>
              <td class="text-muted small">{{ $piece->garantie_mois ? $piece->garantie_mois.' mois' : '—' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">Aucune pièce disponible dans l'inventaire public.</td>
            </tr>
          @endforelse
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
            <h2 class="h3 mt-2 mb-4">Prendre contact avec {{ $garage->nom }}</h2>
            <ul class="list-unstyled d-flex flex-column gap-3 mb-4">
              <li class="d-flex gap-3">
                <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-geo-alt"></i></div>
                <div>
                  <div class="fw-medium">Adresse</div>
                  <span class="text-muted small">{{ $garage->adresse ?? 'Non renseignée' }}</span>
                </div>
              </li>
              <li class="d-flex gap-3">
                <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-telephone"></i></div>
                <div>
                  <div class="fw-medium">Téléphone</div>
                  <span class="text-muted small">{{ $garage->telephone ?? 'Non renseigné' }}</span>
                </div>
              </li>
              <li class="d-flex gap-3">
                <div class="svc-icon-lg bg-primary-subtle text-primary"><i class="bi bi-envelope"></i></div>
                <div>
                  <div class="fw-medium">Email</div>
                  <span class="text-muted small">{{ $garage->email }}</span>
                </div>
              </li>
            </ul>
            <div class="d-flex flex-wrap gap-2">
              @if($garage->telephone)
                <a href="tel:{{ $garage->telephone }}" class="btn btn-outline-secondary"><i class="bi bi-telephone me-1"></i>Appeler</a>
              @endif
              @auth
                <a href="{{ route('client.rdv.create', ['garage' => $garage->id]) }}" class="btn btn-primary"><i class="bi bi-calendar-check me-1"></i>Prendre rendez-vous</a>
              @else
                <a href="{{ route('garage.login') }}" class="btn btn-primary"><i class="bi bi-calendar-check me-1"></i>Connectez-vous pour RDV</a>
              @endauth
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>