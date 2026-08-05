@extends('super_admin.layouts.app')

@section('title', 'Plans d\'abonnement')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Plans d'abonnement</h1>
    <a href="{{ route('super_admin.plans.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Nouveau plan
    </a>
</div>

<div class="card border-0 shadow-sm">
    <table class="table mb-0">
        <thead>
            <tr><th>Nom</th><th>Prix</th><th>Durée</th><th>Statut</th><th>Actions</th></tr>
        </thead>
        <tbody>
        @foreach($plans as $plan)
            <tr>
                <td>{{ $plan->nom }}</td>
                <td>{{ number_format($plan->prix, 2) }} FC</td>
                <td>{{ $plan->duree_jours }} jours</td>
                <td>
                    <span class="badge bg-{{ $plan->actif ? 'success' : 'secondary' }}">
                        {{ $plan->actif ? 'Actif' : 'Inactif' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('super_admin.plans.edit', $plan) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                    <form action="{{ route('super_admin.plans.destroy', $plan) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Supprimer ce plan ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection