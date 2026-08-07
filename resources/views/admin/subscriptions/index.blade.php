@extends('layouts.admin.garage_admin_layout')

@section('title', 'Abonnement & Formules')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h1 class="h2 fw-bold mb-1">Abonnement de la Plateforme</h1>
    <p class="text-muted mb-0">Choisissez une formule pour activer ou prolonger votre accès.</p>
  </div>
  <a href="{{ route('admin.wallet.index') }}" class="btn btn-outline-secondary">
    <i class="fe fe-credit-card me-1"></i> Solde : {{ number_format(auth()->user()->garages()->first()->wallet->balance ?? 0, 0, ',', ' ') }} BIF
  </a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!-- Statut Abonnement Actuel -->
@if($activeSubscription)
  <div class="card border-0 shadow-sm mb-5 bg-success-subtle">
    <div class="card-body d-flex align-items-center">
      <i class="fe fe-check-circle text-success fs-1 me-3"></i>
      <div>
        <h4 class="fw-bold mb-0 text-success-emphasis">Abonnement Actif : {{ $activeSubscription->plan->nom }}</h4>
        <p class="mb-0 text-dark">Valide jusqu'au <strong>{{ $activeSubscription->date_fin->format('d/m/Y') }}</strong></p>
      </div>
    </div>
  </div>
@else
  <div class="card border-0 shadow-sm mb-5 bg-warning-subtle">
    <div class="card-body d-flex align-items-center">
      <i class="fe fe-alert-triangle text-warning fs-1 me-3"></i>
      <div>
        <h4 class="fw-bold mb-0 text-warning-emphasis">Aucun abonnement actif</h4>
        <p class="mb-0 text-dark">Veuillez souscrire à une formule ci-dessous pour utiliser la plateforme.</p>
      </div>
    </div>
  </div>
@endif

<!-- Liste des Formules -->
<div class="row g-4">
  @foreach($plans as $plan)
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center p-4">
          <h5 class="fw-bold text-uppercase">{{ $plan->nom }}</h5>
          <p class="text-muted small mb-3">{{ $plan->description ?? 'Formule ' . $plan->type_periode }}</p>
          
          <div class="mb-3">
            <span class="h2 fw-bold text-primary">{{ number_format($plan->prix, 0, ',', ' ') }} BIF</span>
            <small class="text-muted d-block">pour {{ $plan->duree_jours }} jours</small>
          </div>

          <ul class="list-unstyled text-start small mb-4">
            <li class="mb-2"><i class="fe fe-check text-success me-2"></i> Accès complet au module</li>
            @if($plan->max_pieces)<li class="mb-2"><i class="fe fe-check text-success me-2"></i> Jusqu'à {{ $plan->max_pieces }} pièces en stock</li>@endif
            @if($plan->max_fournisseur)<li class="mb-2"><i class="fe fe-check text-success me-2"></i> Jusqu'à {{ $plan->max_fournisseur }} fournisseurs</li>@endif
            @if($plan->max_services)<li class="mb-2"><i class="fe fe-check text-success me-2"></i> Jusqu'à {{ $plan->max_services }} services définis</li>@endif
          </ul>

          <form action="{{ route('admin.subscriptions.pay', $plan) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Confirmer le paiement de {{ number_format($plan->prix, 0, ',', ' ') }} BIF depuis votre portefeuille ?')">
              <i class="fe fe-credit-card me-1"></i> Payer avec mon solde
            </button>
          </form>
        </div>
      </div>
    </div>
  @endforeach
</div>

@endsection