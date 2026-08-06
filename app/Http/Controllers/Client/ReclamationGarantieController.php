<?php

namespace App\Http\Controllers\Client;

use App\Models\Intervention;
use App\Models\ReclamationGarantie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReclamationGarantieController extends ClientController
{
    public function index()
    {
        $garageId = $this->activeGarageId();

        $reclamations = Auth::user()->reclamationsGarantie()
            ->where('garage_id', $garageId)
            ->with('interventionOrigine.vehicle')
            ->latest()
            ->get();

        return view('client.garanties.index', compact('reclamations'));
    }

    public function create()
    {
        $garageId = $this->activeGarageId();

        // Seules les interventions terminées, couvertes par une garantie
        // encore valable, peuvent faire l'objet d'une réclamation.
        $interventionsEligibles = Auth::user()->interventions()
            ->where('garage_id', $garageId)
            ->where('statut', 'TERMINEE')
            ->whereHas('garantie', fn ($q) => $q->where('date_expiration', '>=', now()))
            ->with('vehicle', 'garantie')
            ->get();

        return view('client.garanties.create', compact('interventionsEligibles'));
    }

    public function store(Request $request)
    {
        $garageId = $this->activeGarageId();

        $data = $request->validate([
            'intervention_origine_id' => ['required', 'exists:interventions,id'],
            'motif' => ['required', 'string', 'max:2000'],
        ]);

        $intervention = Intervention::where('id', $data['intervention_origine_id'])
            ->where('user_id', Auth::id())
            ->where('garage_id', $garageId)
            ->firstOrFail();

        ReclamationGarantie::create([
            'garage_id' => $garageId,
            'user_id' => Auth::id(),
            'intervention_origine_id' => $intervention->id,
            'motif' => $data['motif'],
            'decision' => 'en_attente',
        ]);

        return redirect()
            ->route('client.garanties.index')
            ->with('status', 'Réclamation de garantie envoyée au garage.');
    }

    public function show(ReclamationGarantie $reclamation)
    {
        abort_unless($reclamation->user_id === Auth::id(), 403);

        $reclamation->load(['interventionOrigine.vehicle', 'interventionResultante']);

        return view('client.garanties.show', compact('reclamation'));
    }
}
