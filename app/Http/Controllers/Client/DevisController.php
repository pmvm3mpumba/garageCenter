<?php

namespace App\Http\Controllers\Client;

use App\Models\Devis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DevisController extends ClientController
{
    public function index()
    {
        $garageId = $this->activeGarageId();

        $devis = Auth::user()->devis()
            ->where('garage_id', $garageId)
            ->with('vehicle')
            ->latest()
            ->get();

        return view('client.devis.index', compact('devis'));
    }

    public function show(Devis $devi)
    {
        $this->authorizeOwnership($devi);

        $devi->load(['details.piece', 'vehicle', 'diagnostic']);

        return view('client.devis.show', ['devis' => $devi]);
    }

    public function accept(Devis $devi)
    {
        $this->authorizeOwnership($devi);
        abort_unless($devi->isRespondable(), 422, 'Ce devis a déjà été traité.');

        $devi->update(['statut' => 'ACCEPTE']);

        return back()->with('status', 'Devis accepté. Le garage va planifier l\'intervention.');
    }

    public function refuse(Devis $devi)
    {
        $this->authorizeOwnership($devi);
        abort_unless($devi->isRespondable(), 422, 'Ce devis a déjà été traité.');

        $devi->update(['statut' => 'REFUSE']);

        return back()->with('status', 'Devis refusé.');
    }

    public function requestModification(Request $request, Devis $devi)
    {
        $this->authorizeOwnership($devi);
        abort_unless($devi->isRespondable(), 422, 'Ce devis a déjà été traité.');

        $data = $request->validate([
            'commentaire' => ['nullable', 'string', 'max:1000'],
        ]);

        $devi->update(['statut' => 'MODIFICATION_DEMANDEE']);

        // La remarque du client est transmise aux admins du garage via une
        // notification, plutôt qu'une nouvelle colonne sur `devis` (à discuter
        // avec l'équipe si un historique de commentaires structuré est requis).
        $message = trim('Demande de modification sur le devis #'.$devi->id.'. '
            .($data['commentaire'] ?? ''));

        $adminIds = $devi->garage->garageUsers()
            ->where('role', 'ADMIN')
            ->pluck('user_id');

        foreach ($adminIds as $adminId) {
            \App\Models\Notification::create([
                'user_id' => $adminId,
                'garage_id' => $devi->garage_id,
                'type_notification' => 'devis_modification_demandee',
                'titre' => 'Modification de devis demandée',
                'message' => $message,
                'entite_type' => Devis::class,
                'entite_id' => $devi->id,
            ]);
        }

        return back()->with('status', 'Demande de modification envoyée au garage.');
    }

    private function authorizeOwnership(Devis $devis): void
    {
        abort_unless($devis->user_id === Auth::id(), 403);
    }
}
