@extends('layouts.admin.garage_admin_layout')

@section('title', 'Demander un dépôt')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-7 col-12">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 fw-bold mb-0">Approvisionner le Portefeuille</h1>
      <a href="{{ route('admin.wallet.index') }}" class="btn btn-light btn-sm">
        <i class="fe fe-arrow-left me-1"></i> Retour
      </a>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="alert alert-info d-flex align-items-center">
          <i class="fe fe-info me-2"></i>
          <small>Indiquez le montant déposé et la référence du paiement (ex: référence Mobile Money, Bank Transfer). Un administrateur de la plateforme validera votre demande pour créditer votre solde.</small>
        </div>

        <form action="{{ route('admin.wallet.deposit.store') }}" method="POST">
          @csrf
          
          <div class="mb-3">
            <label for="amount" class="form-label fw-bold">Montant à déposer (BIF) <span class="text-danger">*</span></label>
            <input type="number" class="form-control form-control-lg" id="amount" name="amount" required min="1000" value="{{ old('amount') }}">
          </div>

          <div class="mb-3">
            <label for="payment_method" class="form-label fw-bold">Méthode de paiement <span class="text-danger">*</span></label>
            <select class="form-select" id="payment_method" name="payment_method" required>
              <option value="">-- Choisir --</option>
              <option value="Virement Bancaire" {{ old('payment_method') == 'Virement Bancaire' ? 'selected' : '' }}>Virement Bancaire</option>
              <option value="Mobile Money (M-Pesa)" {{ old('payment_method') == 'Mobile Money (M-Pesa)' ? 'selected' : '' }}>Mobile Money (M-Pesa)</option>
              <option value="Mobile Money (Airtel Money)" {{ old('payment_method') == 'Mobile Money (Airtel Money)' ? 'selected' : '' }}>Mobile Money (Airtel Money)</option>
              <option value="Espèces (Caisse plateforme)" {{ old('payment_method') == 'Espèces (Caisse plateforme)' ? 'selected' : '' }}>Espèces (Caisse plateforme)</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="payment_reference" class="form-label fw-bold">Référence de la transaction</label>
            <input type="text" class="form-control" id="payment_reference" name="payment_reference" value="{{ old('payment_reference') }}">
            <small class="text-muted">Ex: Code de transaction Mobile Money, Numéro de reçu.</small>
          </div>

          <div class="mb-4">
            <label for="proof" class="form-label fw-bold">Note / Preuve (Texte)</label>
            <textarea class="form-control" id="proof" name="proof" rows="3">{{ old('proof') }}</textarea>
            <small class="text-muted">Ajoutez toute information utile pour l'administrateur.</small>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.wallet.index') }}" class="btn btn-light">Annuler</a>
            <button type="submit" class="btn btn-primary">
              <i class="fe fe-send me-1"></i> Soumettre la demande
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection