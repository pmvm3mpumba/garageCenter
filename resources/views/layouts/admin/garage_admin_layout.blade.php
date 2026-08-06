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
    .nav-link.active { color: var(--bs-primary) !important; }
    .navbar-vertical .nav-link.active .nav-icon { color: var(--bs-primary) !important; }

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
  <nav class="navbar-vertical navbar">
    <div class="vh-100" data-simplebar>
      <a class="navbar-brand fw-bold fs-3 text-white px-4 py-3 d-block text-decoration-none" href="{{ route('garage.dashboard') }}">
        Garage<span class="text-primary">Center</span>
      </a>

      <ul class="navbar-nav flex-column" id="sideNavbar">

        <!-- TABLEAU DE BORD -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('garage.dashboard') ? 'active' : '' }}" href="{{ route('garage.dashboard') }}">
            <i class="nav-icon fe fe-home me-2"></i> Tableau de bord
          </a>
        </li>

        <!-- RENDEZ-VOUS -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('garage.rendez-vous.*') ? 'active' : '' }}" href="{{ route('garage.rendez-vous.index') }}">
            <i class="nav-icon fe fe-calendar me-2"></i> Rendez-vous
            @if(($rdvEnAttenteCount ?? 0) > 0)
              <span class="badge bg-primary rounded-pill ms-auto">{{ $rdvEnAttenteCount }}</span>
            @endif
          </a>
        </li>

        <!-- DIAGNOSTICS & DEVIS -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('garage.diagnostics.*','garage.devis.*') ? '' : 'collapsed' }}" href="#" data-bs-toggle="collapse" data-bs-target="#navDevis">
            <i class="nav-icon fe fe-file-text me-2"></i> Diagnostics & Devis
          </a>
          <div id="navDevis" class="collapse {{ request()->routeIs('garage.diagnostics.*','garage.devis.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
            <ul class="nav flex-column">
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('garage.diagnostics.*') ? 'active' : '' }}" href="{{ route('garage.diagnostics.index') }}">Diagnostics</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('garage.devis.*') ? 'active' : '' }}" href="{{ route('garage.devis.index') }}">Devis clients</a>
              </li>
            </ul>
          </div>
        </li>

        <!-- INTERVENTIONS -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('garage.interventions.*') ? '' : 'collapsed' }}" href="#" data-bs-toggle="collapse" data-bs-target="#navInterventions">
            <i class="nav-icon fe fe-tool me-2"></i> Interventions
          </a>
          <div id="navInterventions" class="collapse {{ request()->routeIs('garage.interventions.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
            <ul class="nav flex-column">
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('garage.interventions.index') ? 'active' : '' }}" href="{{ route('garage.interventions.index') }}">En cours & Planifiées</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('garage.interventions.create-directe') ? 'active' : '' }}" href="{{ route('garage.interventions.create-directe') }}">+ Intervention directe</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('garage.interventions.terminees') ? 'active' : '' }}" href="{{ route('garage.interventions.terminees') }}">Historique terminées</a>
              </li>
            </ul>
          </div>
        </li>

        <!-- FACTURATION -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('garage.factures.*') ? 'active' : '' }}" href="{{ route('garage.factures.index') }}">
            <i class="nav-icon fe fe-dollar-sign me-2"></i> Factures & Encaisses
          </a>
        </li>

        <!-- CLIENTS & VEHICULES -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('garage.clients.*','garage.vehicules.*') ? '' : 'collapsed' }}" href="#" data-bs-toggle="collapse" data-bs-target="#navClients">
            <i class="nav-icon fe fe-users me-2"></i> Clients & Véhicules
          </a>
          <div id="navClients" class="collapse {{ request()->routeIs('garage.clients.*','garage.vehicules.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
            <ul class="nav flex-column">
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('garage.clients.*') ? 'active' : '' }}" href="{{ route('garage.clients.index') }}">Répertoire clients</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('garage.vehicules.*') ? 'active' : '' }}" href="{{ route('garage.vehicules.index') }}">Parc véhicules</a>
              </li>
            </ul>
          </div>
        </li>

        <!-- STOCK & PIECES -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('garage.pieces.*','garage.fournisseurs.*') ? '' : 'collapsed' }}" href="#" data-bs-toggle="collapse" data-bs-target="#navStock">
            <i class="nav-icon fe fe-package me-2"></i> Stock & Fournisseurs
          </a>
          <div id="navStock" class="collapse {{ request()->routeIs('garage.pieces.*','garage.fournisseurs.*') ? 'show' : '' }}" data-bs-parent="#sideNavbar">
            <ul class="nav flex-column">
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('garage.pieces.*') ? 'active' : '' }}" href="{{ route('garage.pieces.index') }}">
                  Catalogue pièces
                  @if(($piecesAlerteCount ?? 0) > 0)
                    <span class="badge bg-warning text-dark rounded-pill ms-auto">{{ $piecesAlerteCount }}</span>
                  @endif
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('garage.fournisseurs.*') ? 'active' : '' }}" href="{{ route('garage.fournisseurs.index') }}">Fournisseurs</a>
              </li>
            </ul>
          </div>
        </li>

        <!-- SERVICES -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('garage.services.*') ? 'active' : '' }}" href="{{ route('garage.services.index') }}">
            <i class="nav-icon fe fe-list me-2"></i> Prestations & Tarifs
          </a>
        </li>

        <!-- PORTEFEUILLE & FINANCES -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('garage.wallet.*') ? 'active' : '' }}" href="{{ route('garage.wallet.index') }}">
            <i class="nav-icon fe fe-credit-card me-2"></i> Portefeuille (Wallet)
          </a>
        </li>

        <!-- EQUIPE -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('garage.equipe.*') ? 'active' : '' }}" href="{{ route('garage.equipe.index') }}">
            <i class="nav-icon fe fe-user-check me-2"></i> Équipe & Mécaniciens
          </a>
        </li>

        <!-- PARAMETRES -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('garage.parametres.*') ? 'active' : '' }}" href="{{ route('garage.parametres.profil') }}">
            <i class="nav-icon fe fe-settings me-2"></i> Configuration garage
          </a>
        </li>

      </ul>
    </div>
  </nav>

  <!-- CONTENU PRINCIPAL -->
  <main id="page-content">

    <!-- TOPBAR -->
    <div class="header">
      <nav class="navbar-default navbar navbar-expand-lg">
        <a id="nav-toggle" href="#"><i class="fe fe-menu"></i></a>

        <div class="ms-lg-3 d-none d-md-block">
          <form class="d-flex align-items-center">
            <span class="position-absolute ps-3 search-icon"><i class="fe fe-search text-muted"></i></span>
            <input type="search" class="form-control ps-6" placeholder="Rechercher client, immatriculation, pièce..." />
          </form>
        </div>

        <div class="ms-auto d-flex align-items-center gap-3">
          <!-- Notification Dropdown -->
          <div class="dropdown">
            <a class="btn btn-light btn-icon rounded-circle position-relative" href="#" role="button" data-bs-toggle="dropdown">
              <i class="fe fe-bell"></i>
              @if(($notificationsNonLuesCount ?? 0) > 0)
                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
              @endif
            </a>
            <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg p-0">
              <div class="border-bottom p-3 d-flex justify-content-between align-items-center">
                <span class="h5 mb-0">Notifications</span>
                <span class="badge bg-primary">{{ $notificationsNonLuesCount ?? 0 }} nouvelles</span>
              </div>
              <div class="p-3 text-center text-muted small">
                @if(($notificationsNonLuesCount ?? 0) === 0)
                  Aucune notification non lue.
                @else
                  Vous avez de nouvelles activités sur votre atelier.
                @endif
              </div>
            </div>
          </div>

          <!-- User Menu -->
          <div class="dropdown">
            <a class="d-flex align-items-center text-decoration-none" href="#" role="button" data-bs-toggle="dropdown">
              <div class="avatar avatar-md avatar-indicators avatar-online me-2">
                <img alt="avatar" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->nom ?? 'Garage') }}&background=C2410C&color=fff" class="rounded-circle" />
              </div>
              <div class="d-none d-lg-block text-start">
                <div class="fw-bold fs-6 mb-0 text-dark">{{ auth()->user()->prenom ?? '' }} {{ auth()->user()->nom ?? 'Gestionnaire' }}</div>
                <small class="text-muted d-block">{{ $garage->nom ?? 'Mon Garage' }}</small>
              </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" href="{{ route('garage.parametres.profil') }}"><i class="fe fe-user me-2"></i>Profil</a>
              <a class="dropdown-item" href="{{ route('garage.wallet.index') }}"><i class="fe fe-credit-card me-2"></i>Mon Portefeuille</a>
              <div class="dropdown-divider"></div>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger"><i class="fe fe-power me-2"></i>Déconnexion</button>
              </form>
            </div>
          </div>
        </div>
      </nav>
    </div>

    <!-- MAIN SECTION CONTENT -->
    <section class="container-fluid p-4">
      <!-- Flash Messages -->
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="fe fe-check-circle me-2"></i>{{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fe fe-alert-triangle me-2"></i>{{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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