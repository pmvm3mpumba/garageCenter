@extends('super_admin.layouts.app')

@section('title', 'Détail garage')

@section('content')
<a href="{{ route('super_admin.garages.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
    <i class="bi bi-arrow-left"></i> Retour
</a>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h4>{{ $garage->nom }}</h4>
        <span class="badge bg-secondary">{{ $garage->statut }}</span>
        <hr>
        <p><strong>Email :</strong> {{ $garage->email }}</p>
        <p><strong>Téléphone :</strong> {{ $garage->telephone ?? '—' }}</p>
        <p><strong>Adresse :</strong> {{ $garage->adresse ?? '—' }}</p>
        <p><strong>Responsable :</strong> {{ $garage->responsable ?? '—' }}</p>
        <p><strong>Infos complémentaires :</strong> {{ $garage->informations_complementaires ?? '—' }}</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5>Abonnements</h5>
        <table class="table table-sm">
            <thead><tr><th>Plan</th><th>Début</th><th>Fin</th><th>Statut</th></tr></thead>
            <tbody>
            @forelse($garage->subscriptions as $sub)
                <tr>
                    <td>{{ $sub->plan->nom }}</td>
                    <td>{{ $sub->date_debut }}</td>
                    <td>{{ $sub->date_fin }}</td>
                    <td><span class="badge bg-info">{{ $sub->statut }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted">Aucun abonnement</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5>Portefeuille</h5>
        @if($garage->wallet)
            <p class="fs-4 fw-bold">{{ number_format($garage->wallet->balance, 2) }} FC</p>
        @else
            <p class="text-muted">Aucun portefeuille associé</p>
        @endif
    </div>
</div>
@endsection