@extends('super_admin.layouts.app')

@section('title', 'Demandes de dépôt')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-1">Demandes de dépôt</h2>
        <p class="text-muted mb-0">Centralisez les validations financières et traitez les montants rapidement.</p>
    </div>
    <div class="badge bg-warning-subtle text-warning px-3 py-2">{{ $requests->count() }} en attente</div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Montant total</div>
                        <div class="fs-3 fw-bold text-primary">{{ number_format($requests->sum('amount'), 2) }} FC</div>
                    </div>
                    <div class="metric-icon bg-primary-subtle text-primary"><i class="bi bi-wallet2"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Demandes prioritaires</div>
                        <div class="fs-3 fw-bold text-danger">{{ $requests->count() }}</div>
                    </div>
                    <div class="metric-icon bg-danger-subtle text-danger"><i class="bi bi-exclamation-triangle"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-soft">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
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
                            <div class="d-flex gap-2">
                                <form action="{{ route('super_admin.deposits.approve', $req) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success">Approuver</button>
                                </form>
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $req->id }}">
                                    Rejeter
                                </button>
                            </div>
                        </td>
                    </tr>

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
    </div>
</div>
@endsection