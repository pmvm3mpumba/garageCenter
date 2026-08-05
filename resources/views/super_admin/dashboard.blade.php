@extends('super_admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="mb-4">Tableau de bord</h1>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Garages</div>
                <div class="fs-3 fw-bold">{{ $stats['total_garages'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Garages Actifs</div>
                <div class="fs-3 fw-bold text-success">{{ $stats['garages_actifs'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">En attente</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['garages_en_attente'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Dépôts en attente</div>
                <div class="fs-3 fw-bold text-info">{{ $stats['depots_en_attente'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">
        <div class="text-muted small">Revenus plateforme (Wallet REVENUE)</div>
        <div class="fs-2 fw-bold text-primary">{{ number_format($stats['revenue'], 2) }} FC</div>
    </div>
</div>
@endsection