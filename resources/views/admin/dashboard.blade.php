@extends('layouts.admin.garage_admin_layout')

@section('title', 'Tableau de bord Atelier')

@section('content')

<!-- EN-TÊTE PAGE ET RACCOURCIS -->
<div class="row mb-4 align-items-center">
  <div class="col-md">
    <h1 class="h2 fw-bold mb-1">Tableau de bord</h1>
    <p class="text-muted mb-0">Aperçu en temps réel de l'activité de l'atelier <strong>{{ $garage->nom }}</strong>.</p>
  </div>
  <div class="col-md-auto mt-3 mt-md-0 d-flex gap-2">
    <a href="{{ route('garage.interventions.create-directe', $garage) }}" class="btn btn-primary">
      <i class="fe fe-plus-circle me-1"></i> Intervention directe
    </a>
    <a href="{{ route('garage.rendez-vous.index', $garage) }}" class="btn btn-outline-secondary">
      <i class="fe fe-calendar me-1"></i> Planning RDV
    </a>
  </div>
</div>

<!-- 4 KPI CARDS PRINCIPALES -->
<div class="row g-3 mb-4">

  <!-- CARD 1 : CA MOIS / SOLDE -->
  <div class="col-xl-3 col-lg-6 col-md-6 col-12">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <span class="fs-6 uppercase fw-semibold text-muted">Solde Portefeuille</span>
          </div>
          <div class="icon-shape bg-primary-subtle text-primary">
            <i class="fe fe-dollar-sign fs-3"></i>
          </div>
        </div>
        <h2 class="fw-bold mb-1">{{ number_format($soldeWallet, 0, ',', ' ') }} BIF</h2>
        <small class="text-muted">Revenus encaissés ce mois : <strong class="text-dark">{{ number_format($caMois, 0, ',', ' ') }} BIF</strong></small>
      </div>
    </div>
  </div>

  <!-- CARD 2 : RDV DU JOUR -->
  <div class="col-xl-3 col-lg-6 col-md-6 col-12">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <span class="fs-6 uppercase fw-semibold text-muted">Rendez-vous Aujourd'hui</span>
          </div>
          <div class="icon-shape bg-info-subtle text-info">
            <i class="fe fe-calendar fs-3"></i>
          </div>
        </div>
        <h2 class="fw-bold mb-1">{{ $rdvAujourdhuiCount }}</h2>
        <span class="badge bg-warning-subtle text-warning-emphasis">
          {{ $rdvEnAttenteCount }} en attente de confirmation
        </span>
      </div>
    </div>
  </div>

  <!-- CARD 3 : INTERVENTIONS EN COURS -->
  <div class="col-xl-3 col-lg-6 col-md-6 col-12">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <span class="fs-6 uppercase fw-semibold text-muted">Atelier (En Cours)</span>
          </div>
          <div class="icon-shape bg-warning-subtle text-warning">
            <i class="fe fe-tool fs-3"></i>
          </div>
        </div>
        <h2 class="fw-bold mb-1">{{ $interventionsEnCoursCount }}</h2>
        <small class="text-muted">Véhicules actuellement sous prise en charge</small>
      </div>
    </div>
  </div>

  <!-- CARD 4 : ALERTE STOCK PIÈCES -->
  <div class="col-xl-3 col-lg-6 col-md-6 col-12">
    <div class="card h-100 border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <span class="fs-6 uppercase fw-semibold text-muted">Alertes Stock</span>
          </div>
          <div class="icon-shape bg-danger-subtle text-danger">
            <i class="fe fe-package fs-3"></i>
          </div>
        </div>
        <h2 class="fw-bold mb-1 text-danger">{{ $piecesAlerteCount }}</h2>
        <small class="text-muted">Référence(s) en rupture ou sous le seuil</small>
      </div>
    </div>
  </div>

</div>

<!-- CONTENU DEUX COLONNES -->
<div class="row g-4">

  <!-- COLONNE GAUCHE (8) : RDV DU JOUR ET DEVIS EN ATTENTE -->
  <div class="col-lg-8">

    <!-- TABLEAU 1 : RENDEZ-VOUS DU JOUR -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="fe fe-clock me-2 text-primary"></i>Planning des rendez-vous du jour</h5>
        <a href="{{ route('garage.rendez-vous.index', $garage) }}" class="btn btn-sm btn-link text-primary p-0">Voir tout</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Heure</th>
              <th>Client</th>
              <th>Véhicule</th>
              <th>Service demandé</th>
              <th>Statut</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rdvAujourdhui as $rdv)
              <tr>
                <td class="fw-bold">{{ \Carbon\Carbon::parse($rdv->heure_rdv)->format('H:i') }}</td>
                <td>
                  <div class="fw-semibold">{{ $rdv->client->nom ?? 'Client' }}</div>
                  <small class="text-muted">{{ $rdv->client->telephone ?? '' }}</small>
                </td>
                <td>
                  <span class="badge bg-light text-dark border">{{ $rdv->vehicule->immatriculation ?? '—' }}</span>
                  <small class="d-block text-muted">{{ $rdv->vehicule->marque ?? '' }} {{ $rdv->vehicule->modele ?? '' }}</small>
                </td>
                <td>{{ $rdv->service->nom ?? 'Diagnostic / Entretien' }}</td>
                <td>
                  @if($rdv->statut === 'CONFIRME')
                    <span class="badge bg-success-subtle text-success-emphasis">Confirmé</span>
                  @elseif($rdv->statut === 'EN_ATTENTE')
                    <span class="badge bg-warning-subtle text-warning-emphasis">En attente</span>
                  @else
                    <span class="badge bg-secondary">{{ $rdv->statut }}</span>
                  @endif
                </td>
                <td class="text-end">
                  <a href="{{ route('garage.rendez-vous.show', [$garage, $rdv]) }}" class="btn btn-sm btn-outline-primary">Gérer</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-4 text-muted">
                  Aucun rendez-vous programmé pour aujourd'hui.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <!-- TABLEAU 2 : INTERVENTIONS EN COURS À L'ATELIER -->
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="fe fe-settings me-2 text-primary"></i>Interventions en cours à l'atelier</h5>
        <a href="{{ route('garage.interventions.index', $garage) }}" class="btn btn-sm btn-link text-primary p-0">Gérer l'atelier</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>N° Fiche</th>
              <th>Véhicule / Client</th>
              <th>Technicien</th>
              <th>Avancement</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($interventionsEnCours as $intervention)
              <tr>
                <td class="fw-bold">#INT-{{ str_pad($intervention->id, 5, '0', STR_PAD_LEFT) }}</td>
                <td>
                  <div class="fw-semibold">{{ $intervention->vehicule->marque ?? '' }} {{ $intervention->vehicule->modele ?? '' }}</div>
                  <small class="text-muted">{{ $intervention->vehicule->immatriculation ?? '' }}</small>
                </td>
                <td>{{ $intervention->mecanicien->nom ?? 'Non assigné' }}</td>
                <td>
                  <span class="badge bg-info-subtle text-info-emphasis">
                    <i class="fe fe-loader me-1"></i>En cours
                  </span>
                </td>
                <td class="text-end">
                  <a href="{{ route('garage.interventions.show', [$garage, $intervention]) }}" class="btn btn-sm btn-light">Fiche travail</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center py-4 text-muted">
                  Aucune intervention active dans les baies d'entretien.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <!-- COLONNE DROITE (4) : PORTEFEUILLE RAPIDE & ALERTES STOCK -->
  <div class="col-lg-4">

    <!-- BLOC PORTEFEUILLE & ACTION RAPIDE -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body">
        <h5 class="card-title fw-bold mb-3"><i class="fe fe-credit-card me-2 text-primary"></i>Gestion Portefeuille</h5>
        <div class="p-3 bg-light rounded mb-3">
          <small class="text-muted d-block">Solde disponible au retrait</small>
          <div class="fs-3 fw-bold text-primary">{{ number_format($soldeWallet, 0, ',', ' ') }} BIF</div>
        </div>
        <div class="d-grid gap-2">
          <a href="{{ route('garage.wallet.index', $garage) }}" class="btn btn-primary btn-sm">
            Demander un virement / Dépôt
          </a>
        </div>
      </div>
    </div>

    <!-- BLOC RUPTURES ET ALERTES STOCK PIÈCES -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-danger"><i class="fe fe-alert-circle me-2"></i>Pièces sous le seuil d'alerte</h5>
      </div>
      <ul class="list-group list-group-flush">
        @forelse($piecesAlerte as $piece)
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <div>
              <div class="fw-semibold">{{ $piece->nom }}</div>
              <small class="text-muted">Réf: {{ $piece->reference ?? '—' }}</small>
            </div>
            <div class="text-end">
              <span class="badge bg-danger mb-1">Reste : {{ $piece->quantite_stock }}</span>
              <small class="d-block text-muted">Prix : {{ number_format($piece->prix_vente, 0, ',', ' ') }} BIF</small>
            </div>
          </li>
        @empty
          <li class="list-group-item py-3 text-center text-muted">
            <i class="fe fe-check-circle text-success me-1"></i> Stock sous contrôle.
          </li>
        @endforelse
      </ul>
      @if($piecesAlerte->count() > 0)
        <div class="card-footer bg-white text-center py-2">
          <a href="{{ route('garage.pieces.index', $garage) }}" class="small fw-semibold text-primary">Réapprovisionner le stock &rarr;</a>
        </div>
      @endif
    </div>

    <!-- RACCOURCIS RAPIDES DES OPÉRATIONS -->
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="fe fe-zap me-2 text-warning"></i>Raccourcis rapides</h5>
      </div>
      <div class="list-group list-group-flush">
        <a href="{{ route('garage.diagnostics.create', $garage) }}" class="list-group-item list-group-item-action d-flex align-items-center">
          <i class="fe fe-clipboard me-3 text-primary fs-4"></i>
          <div>
            <div class="fw-semibold">Créer une fiche de diagnostic</div>
            <small class="text-muted">Établir un bilan technique véhicule</small>
          </div>
        </a>
        <a href="{{ route('garage.devis.create', $garage) }}" class="list-group-item list-group-item-action d-flex align-items-center">
          <i class="fe fe-file-text me-3 text-success fs-4"></i>
          <div>
            <div class="fw-semibold">Nouveau devis client</div>
            <small class="text-muted">Chiffrer pièces et main-d'œuvre</small>
          </div>
        </a>
        <a href="{{ route('garage.pieces.create', $garage) }}" class="list-group-item list-group-item-action d-flex align-items-center">
          <i class="fe fe-plus-square me-3 text-info fs-4"></i>
          <div>
            <div class="fw-semibold">Ajouter une référence pièce</div>
            <small class="text-muted">Entrer un nouvel article en stock</small>
          </div>
        </a>
      </div>
    </div>

  </div>

</div>

@endsection