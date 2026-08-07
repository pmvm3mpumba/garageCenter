<!doctype html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Tableau de bord') — {{ $garage->nom ?? 'GarageCenter' }}</title>

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon/favicon.ico') }}" />

  <!-- Libs CSS -->
  <link href="{{ asset('assets/fonts/feather/feather.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}">

  <style>
    :root {
      --bs-primary: #C2410C;
      --bs-primary-rgb: 194, 65, 12;
      --spacer-6: 4rem;
      --spacer-7: 5.5rem;
      --spacer-8: 7rem;
    }
    
    /* Surcharge Bootstrap avec la couleur de marque */
    .text-primary { color: var(--bs-primary) !important; }
    .link-primary { color: var(--bs-primary) !important; }
    .border-primary { border-color: var(--bs-primary) !important; }
    .bg-primary { background-color: var(--bs-primary) !important; }
    .bg-primary-subtle { background-color: #FBE7DA !important; }
    .text-primary-emphasis { color: #7C2D12 !important; }
    
    .btn-primary {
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
    .btn-outline-primary {
      --bs-btn-color: var(--bs-primary);
      --bs-btn-border-color: var(--bs-primary);
      --bs-btn-hover-bg: var(--bs-primary);
      --bs-btn-hover-border-color: var(--bs-primary);
      --bs-btn-active-bg: var(--bs-primary);
      --bs-btn-active-border-color: var(--bs-primary);
      --bs-btn-focus-shadow-rgb: 194,65,12;
    }
    
    /* Sidebar Styling */
    .navbar-vertical .navbar-brand { color: #fff; }
    .navbar-vertical .nav-link { color: rgba(255, 255, 255, 0.7); border-radius: 0.5rem; margin: 2px 12px; padding: 0.6rem 1rem; transition: all 0.2s ease; }
    .navbar-vertical .nav-link:hover { color: #fff; background-color: rgba(255, 255, 255, 0.1); }
    .navbar-vertical .nav-link.active { color: #fff; background-color: var(--bs-primary); box-shadow: 0 4px 10px rgba(194, 65, 12, 0.3); }
    .navbar-vertical .nav-link.active .nav-icon { color: #fff !important; }
    .navbar-vertical .nav-sub-item .nav-link { font-size: 0.9rem; padding-left: 2.5rem; margin: 1px 12px; }
    .navbar-vertical .nav-sub-item .nav-link.active { background-color: rgba(194, 65, 12, 0.2); color: #fff; box-shadow: none; }

    .py-6 { padding-top: var(--spacer-6) !important; padding-bottom: var(--spacer-6) !important; }
    .py-7 { padding-top: var(--spacer-7) !important; padding-bottom: var(--spacer-7) !important; }
    .py-8 { padding-top: var(--spacer-8) !important; padding-bottom: var(--spacer-8) !important; }

    .icon-shape {
      width: 48px;
      height: 48px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 0.5rem;
    }
  </style>
  @stack('styles')
</head>

<body>
<div id="db-wrapper">

  <!-- SIDEBAR -->
  <nav class="navbar-vertical navbar bg-dark">
    <div class="vh-100" data-simplebar>
      <a class="navbar-brand fw-bold fs-3 px-4 py-4 d-block text-decoration-none border-bottom border-secondary" href="{{ route('admin.dashboard') }}">
        Garage<span class="text-primary">Center</span>
      </a>

      <ul class="navbar-nav flex-column mt-3 pb-5" id="sideNavbar">

        <!-- TABLEAU DE BORD -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="nav-icon fe fe-home me-2"></i> Tableau de bord
          </a>
        </li>

        <!-- RENDEZ-VOUS -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.rendez-vous.*') ? 'active' : '' }}" href="{{ route('admin.rendez-vous.index') }}">
            <i class="nav-icon fe fe-calendar me-2"></i> Rendez-vous
            @if(($rdvEnAttenteCount ?? 0) > 0)
              <span class="badge bg-danger rounded-pill ms-auto">{{ $rdvEnAttenteCount }}</span>
            @endif
          </a>
        </li>

        <!-- DIAGNOSTICS & DEVIS -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.diagnostics.*','admin.devis.*') ? '' : 'collapsed' }}" href="#" data-bs-toggle="collapse" data-bs-target="#navDevis">
            <i class="nav-icon fe fe-file-text me-2"></i> Diagnostics & Devis
            <i class="fe fe-chevron-down ms-auto small"></i>
          </a>
          <div id="navDevis" class="collapse {{ request()->routeIs('admin.diagnostics.*','admin.devis.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
            <ul class="nav flex-column nav-sub-item">
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.diagnostics.*') ? 'active' : '' }}" href="{{ route('admin.diagnostics.index') }}">Diagnostics</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.devis.*') ? 'active' : '' }}" href="{{ route('admin.devis.index') }}">Devis clients</a>
              </li>
            </ul>
          </div>
        </li>

        <!-- INTERVENTIONS -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.interventions.*') ? '' : 'collapsed' }}" href="#" data-bs-toggle="collapse" data-bs-target="#navInterventions">
            <i class="nav-icon fe fe-tool me-2"></i> Interventions
            <i class="fe fe-chevron-down ms-auto small"></i>
          </a>
          <div id="navInterventions" class="collapse {{ request()->routeIs('admin.interventions.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
            <ul class="nav flex-column nav-sub-item">
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.interventions.index') ? 'active' : '' }}" href="{{ route('admin.interventions.index') }}">En cours & Planifiées</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.interventions.create-directe') ? 'active' : '' }}" href="{{ route('admin.interventions.create-directe') }}">+ Intervention directe</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.interventions.terminees') ? 'active' : '' }}" href="{{ route('admin.interventions.terminees') }}">Historique terminées</a>
              </li>
            </ul>
          </div>
        </li>

        <!-- GARANTIES & RECLAMATIONS (Ajouté selon cahier des charges) -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.garanties.*') ? 'active' : '' }}" href="{{ route('admin.garanties.index') }}">
            <i class="nav-icon fe fe-shield me-2"></i> Garanties & Réclamations
          </a>
        </li>

        <!-- FACTURATION -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.factures.*') ? 'active' : '' }}" href="{{ route('admin.factures.index') }}">
            <i class="nav-icon fe fe-dollar-sign me-2"></i> Facturation
          </a>
        </li>

        <li class="nav-item mt-2">
          <span class="nav-text text-uppercase fs-6 fw-bold text-muted px-3">Gestion</span>
        </li>

        <!-- CLIENTS & VEHICULES -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.clients.*','admin.vehicules.*') ? '' : 'collapsed' }}" href="#" data-bs-toggle="collapse" data-bs-target="#navClients">
            <i class="nav-icon fe fe-users me-2"></i> Clients & Véhicules
            <i class="fe fe-chevron-down ms-auto small"></i>
          </a>
          <div id="navClients" class="collapse {{ request()->routeIs('admin.clients.*','admin.vehicules.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
            <ul class="nav flex-column nav-sub-item">
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}" href="{{ route('admin.clients.index') }}">Répertoire clients</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.vehicules.*') ? 'active' : '' }}" href="{{ route('admin.vehicules.index') }}">Parc véhicules</a>
              </li>
            </ul>
          </div>
        </li>

        <!-- STOCK & PIECES -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.pieces.*','admin.fournisseurs.*') ? '' : 'collapsed' }}" href="#" data-bs-toggle="collapse" data-bs-target="#navStock">
            <i class="nav-icon fe fe-package me-2"></i> Stock & Fournisseurs
            <i class="fe fe-chevron-down ms-auto small"></i>
          </a>
          <div id="navStock" class="collapse {{ request()->routeIs('admin.pieces.*','admin.fournisseurs.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
            <ul class="nav flex-column nav-sub-item">
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.pieces.*') ? 'active' : '' }}" href="{{ route('admin.pieces.index') }}">
                  Catalogue pièces
                  @if(($piecesAlerteCount ?? 0) > 0)
                    <span class="badge bg-warning text-dark rounded-pill ms-auto">{{ $piecesAlerteCount }}</span>
                  @endif
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.fournisseurs.*') ? 'active' : '' }}" href="{{ route('admin.fournisseurs.index') }}">Fournisseurs</a>
              </li>
            </ul>
          </div>
        </li>

        <!-- SERVICES -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">
            <i class="nav-icon fe fe-list me-2"></i> Prestations & Tarifs
          </a>
        </li>

        <li class="nav-item mt-2">
          <span class="nav-text text-uppercase fs-6 fw-bold text-muted px-3">Administration</span>
        </li>

        <!-- PORTEFEUILLE & FINANCES -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.wallet.*') ? 'active' : '' }}" href="{{ route('admin.wallet.index') }}">
            <i class="nav-icon fe fe-credit-card me-2"></i> Portefeuille (Wallet)
          </a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="{{ route('admin.subscriptions.index') }}">
            <i class="nav-icon fe fe-award me-2"></i> Abonnement
          </a>
        </li>
       

        <!-- EQUIPE -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.equipe.*') ? 'active' : '' }}" href="{{ route('admin.equipe.index') }}">
            <i class="nav-icon fe fe-user-check me-2"></i> Équipe & Mécaniciens
          </a>
        </li>

        <!-- PARAMETRES -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.parametres.*') ? 'active' : '' }}" href="{{ route('admin.parametres.profil') }}">
            <i class="nav-icon fe fe-settings me-2"></i> Configuration garage
          </a>
        </li>

      </ul>
    </div>
  </nav>

  <!-- CONTENU PRINCIPAL -->
  <main id="page-content">

    <!-- TOPBAR -->
    <div class="header bg-white shadow-sm sticky-top">
      <nav class="navbar-default navbar navbar-expand-lg py-3">
        <a id="nav-toggle" href="#" class="btn btn-light btn-icon rounded-circle me-3"><i class="fe fe-menu"></i></a>

        <div class="ms-lg-3 d-none d-md-block flex-grow-1" style="max-width: 400px;">
          <form class="d-flex align-items-center position-relative">
            <span class="position-absolute ps-3"><i class="fe fe-search text-muted"></i></span>
            <input type="search" class="form-control ps-6 border-0 bg-light" placeholder="Rechercher client, immatriculation, pièce..." />
          </form>
        </div>

        <div class="ms-auto d-flex align-items-center gap-3">
          <!-- Notification Dropdown -->
          <div class="dropdown">
            <a class="btn btn-light btn-icon rounded-circle position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fe fe-bell"></i>
              @if(($notificationsNonLuesCount ?? 0) > 0)
                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
              @endif
            </a>
            <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg p-0 shadow border-0" style="min-width: 300px;">
              <div class="border-bottom p-3 d-flex justify-content-between align-items-center bg-light">
                <span class="h6 mb-0 fw-bold">Notifications</span>
                <span class="badge bg-primary">{{ $notificationsNonLuesCount ?? 0 }} nouvelles</span>
              </div>
              <div class="p-4 text-center text-muted small">
                @if(($notificationsNonLuesCount ?? 0) === 0)
                  <i class="fe fe-check-circle text-success fs-2 d-block mb-2"></i>
                  Aucune nouvelle notification.
                @else
                  <i class="fe fe-bell text-primary fs-2 d-block mb-2"></i>
                  Vous avez de nouvelles activités sur votre atelier.
                @endif
              </div>
            </div>
          </div>

          <!-- User Menu -->
          <div class="dropdown">
            <a class="d-flex align-items-center text-decoration-none" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <div class="avatar avatar-md me-2">
                <img alt="avatar" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->nom ?? 'Garage') }}&background=C2410C&color=fff" class="rounded-circle" />
              </div>
              <div class="d-none d-lg-block text-start">
                <div class="fw-bold fs-6 mb-0 text-dark">{{ auth()->user()->prenom ?? '' }} {{ auth()->user()->nom ?? 'Gestionnaire' }}</div>
                <small class="text-muted d-block">{{ $garage->nom ?? 'Mon Garage' }}</small>
              </div>
              <i class="fe fe-chevron-down ms-2 text-muted d-none d-lg-block"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end shadow border-0">
              <a class="dropdown-item" href="{{ route('admin.parametres.profil') }}"><i class="fe fe-user me-2"></i>Profil</a>
              <a class="dropdown-item" href="{{ route('admin.wallet.index') }}"><i class="fe fe-credit-card me-2"></i>Mon Portefeuille</a>
              <div class="dropdown-divider"></div>
              <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger"><i class="fe fe-power me-2"></i>Déconnexion</button>
              </form>
            </div>
          </div>
        </div>
      </nav>
    </div>

    <!-- MAIN SECTION CONTENT -->
    <section class="container-fluid p-4 p-lg-5">
      <!-- Flash Messages -->
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
          <i class="fe fe-check-circle me-2"></i>{{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
          <i class="fe fe-alert-triangle me-2"></i>{{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @yield('content')
    </section>

  </main>
</div>

<!-- SCRIPTS -->
<script src="{{ asset('assets/libs/@popperjs/core/dist/umd/popper.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/dist/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/theme.min.js') }}"></script>

@stack('scripts')
</body>
</html>