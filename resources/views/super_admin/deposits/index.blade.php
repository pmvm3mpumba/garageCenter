@extends('super_admin.layouts.app')

@section('title', 'Demandes de dépôt')

@section('content')
<h1 class="mb-4">Demandes de dépôt en attente</h1>

<div class="card border-0 shadow-sm">
    <table class="table mb-0">
        <thead>
            <tr><th>Propriétaire</th><th>Type</th><th>Montant</th><th>Date</th><th>Actions</th></tr>
        </thead>
        <tbody>
        @forelse($requests as $req)
            <tr>
                <td>{{ optional(optional($req->wallet)->owner)->nom ?? optional(optional($req->wallet)->owner)->name ?? '—' }}</td>
                <td><span class="badge bg-secondary">{{ optional($req->wallet)->code ?? '—' }}</span></td>
                <td>{{ number_format($req->amount, 2) }} FC</td>
                <td>{{ $req->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <form action="{{ route('super_admin.deposits.approve', $req) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-success">Approuver</button>
                    </form>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $req->id }}">
                        Rejeter
                    </button>
                </td>
            </tr>

            <!-- Modal rejet -->
            <div class="modal fade" id="rejectModal{{ $req->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('super_admin.deposits.reject', $req) }}" method="POST">
                            @csrf @method('PATCH')
                            <div class="modal-header">
                                <h5 class="modal-title">Motif du rejet</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <textarea name="motif_rejet" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-danger">Confirmer le rejet</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-3">Aucune demande en attente</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection