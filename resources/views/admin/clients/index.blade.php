@extends('layouts.admin.garage_admin_layout')

@section('title', 'Répertoire Clients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Clients</h1>
        <p class="text-muted mb-0">Gérez les clients enregistrés dans votre atelier.</p>
    </div>
    <button class="btn btn-primary"><i class="fe fe-user-plus me-1"></i> Nouveau client</button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Client</th>
                        <th>Contact</th>
                        <th>Véhicules</th>
                        <th>Inscrit le</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($client->nom.' '.$client->prenom) }}&background=FBE7DA&color=C2410C" class="rounded-circle me-2" width="40" alt="avatar">
                                <div>
                                    <div class="fw-bold">{{ $client->nom }} {{ $client->prenom }}</div>
                                    <small class="text-muted">Client</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div><i class="fe fe-mail me-1 text-muted"></i> {{ $client->email }}</div>
                            <div><i class="fe fe-phone me-1 text-muted"></i> {{ $client->telephone ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info-emphasis">{{ $client->vehicules_count }} véhicule(s)</span>
                        </td>
                        <td>{{ $client->created_at->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <a href="#" class="btn btn-sm btn-outline-secondary"><i class="fe fe-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fe fe-users fs-1 d-block mb-2"></i>
                            Aucun client enregistré pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $clients->links() }}
        </div>
    </div>
</div>
@endsection
