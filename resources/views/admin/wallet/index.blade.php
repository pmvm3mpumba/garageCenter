@extends('layouts.admin.garage_admin_layout')

@section('title', 'Portefeuille & Finances')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h2 fw-bold mb-0">Mon Portefeuille</h1>
  <a href="{{ route('admin.wallet.deposit.create') }}" class="btn btn-primary">
    <i class="fe fe-plus-circle me-1"></i> Demander un dépôt
  </a>
</div>

<div class="row g-4">
  <!-- Colonne Gauche : Solde et Transactions -->
  <div class="col-lg-8">
    
    <!-- Carte Solde -->
    <div class="card border-0 shadow-sm mb-4 bg-primary text-white">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <p class="mb-1 text-uppercase opacity-75">Solde Disponible</p>
            <h2 class="fw-bold mb-0">{{ number_format($wallet->balance, 0, ',', ' ') }} BIF</h2>
          </div>
          <i class="fe fe-credit-card fs-1 opacity-50"></i>
        </div>
      </div>
    </div>

    <!-- Historique des Transactions -->
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="fe fe-list me-2 text-primary"></i>Historique des transactions</h5>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Date</th>
              <th>Description</th>
              <th>Type</th>
              <th class="text-end">Montant</th>
            </tr>
          </thead>
          <tbody>
            @forelse($transactions as $txn)
              <tr>
                <td>{{ $txn->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $txn->description }}</td>
                <td>
                  <span class="badge bg-light text-dark border">{{ $txn->type }}</span>
                </td>
                <td class="text-end fw-bold {{ $txn->direction == 'CREDIT' ? 'text-success' : 'text-danger' }}">
                  {{ $txn->direction == 'CREDIT' ? '+' : '-' }} {{ number_format($txn->amount, 0, ',', ' ') }} BIF
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center py-4 text-muted">Aucune transaction enregistrée.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer bg-white py-3">{{ $transactions->links() }}</div>
    </div>

  </div>

  <!-- Colonne Droite : Demandes de dépôt -->
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="fe fe-clock me-2 text-warning"></i>Demandes de dépôt</h5>
      </div>
      <ul class="list-group list-group-flush">
        @forelse($depositRequests as $req)
          <li class="list-group-item py-3">
            <div class="d-flex justify-content-between">
              <span class="fw-bold">{{ number_format($req->amount, 0, ',', ' ') }} BIF</span>
              @if($req->status == 'PENDING')
                <span class="badge bg-warning-subtle text-warning-emphasis">En attente</span>
              @elseif($req->status == 'APPROVED')
                <span class="badge bg-success-subtle text-success-emphasis">Approuvé</span>
              @else
                <span class="badge bg-danger-subtle text-danger-emphasis">Rejeté</span>
              @endif
            </div>
            <small class="text-muted d-block mt-1">{{ $req->created_at->format('d/m/Y H:i') }} - {{ $req->payment_method }}</small>
            @if($req->status == 'REJECTED' && $req->rejection_reason)
              <small class="text-danger d-block mt-1">Motif : {{ $req->rejection_reason }}</small>
            @endif
          </li>
        @empty
          <li class="list-group-item py-4 text-center text-muted">Aucune demande de dépôt.</li>
        @endforelse
      </ul>
    </div>
  </div>

</div>
@endsection