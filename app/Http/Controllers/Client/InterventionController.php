<?php

namespace App\Http\Controllers\Client;

use App\Models\Intervention;
use Illuminate\Support\Facades\Auth;

/**
 * Lecture seule : le client consulte l'historique de ses interventions.
 * Toute action (planification, saisie des travaux, clôture) appartient
 * à l'espace Admin garage / Mécanicien.
 */
class InterventionController extends ClientController
{
    public function index()
    {
        $garageId = $this->activeGarageId();

        $interventions = Auth::user()->interventions()
            ->where('garage_id', $garageId)
            ->with(['vehicle', 'garantie'])
            ->latest('date_debut')
            ->get();

        return view('client.interventions.index', compact('interventions'));
    }

    public function show(Intervention $intervention)
    {
        $this->authorizeOwnership($intervention);

        $intervention->load(['vehicle', 'details.piece', 'garantie', 'facture', 'interventionOrigine']);

        return view('client.interventions.show', compact('intervention'));
    }

    private function authorizeOwnership(Intervention $intervention): void
    {
        abort_unless($intervention->user_id === Auth::id(), 403);
    }
}
