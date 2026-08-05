@extends('super_admin.layouts.app')

@section('title', 'Garages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Garages</h1>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if($garages->isEmpty())
            <div class="alert alert-info mb-0">Aucun garage pour le moment.</div>
        @else
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($garages as $garage)
                        <tr>
                            <td>{{ $garage->nom }}</td>
                            <td>{{ $garage->email }}</td>
                            <td><span class="badge bg-{{ $garage->statut === 'ACTIF' ? 'success' : 'warning' }}">{{ $garage->statut }}</span></td>
                            <td>
                                <a href="{{ route('super_admin.garages.show', $garage) }}" class="btn btn-sm btn-outline-primary">Voir</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
