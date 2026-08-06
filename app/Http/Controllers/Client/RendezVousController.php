<?php

namespace App\Http\Controllers\Client;

use App\Models\RendezVous;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RendezVousController extends ClientController
{
    public function index()
    {
        $garageId = $this->activeGarageId();

        $rendezVous = Auth::user()->rendezVous()
            ->where('garage_id', $garageId)
            ->with(['vehicle', 'service'])
            ->latest('date_souhaitee')
            ->get();

        return view('client.rendez-vous.index', compact('rendezVous'));
    }

    public function create()
    {
        $garage = $this->activeGarageUser()->garage;

        $vehicles = Auth::user()->vehicles;
        $services = $garage->services()->where('actif', true)->get();

        return view('client.rendez-vous.create', compact('vehicles', 'services', 'garage'));
    }

    public function store(Request $request)
    {
        $garageId = $this->activeGarageId();

        $data = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'service_id' => ['nullable', 'exists:services,id'],
            'service_souhaite' => ['nullable', 'string', 'max:150'],
            'probleme_signale' => ['nullable', 'string'],
            'date_souhaitee' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $vehicle = Auth::user()->vehicles()->findOrFail($data['vehicle_id']);

        RendezVous::create([
            ...$data,
            'garage_id' => $garageId,
            'user_id' => Auth::id(),
            'vehicle_id' => $vehicle->id,
            'statut' => 'EN_ATTENTE',
        ]);

        return redirect()
            ->route('client.rendez-vous.index')
            ->with('status', 'Demande de rendez-vous envoyée au garage.');
    }

    public function show(RendezVous $rendezVous)
    {
        $this->authorizeOwnership($rendezVous);

        $rendezVous->load(['vehicle', 'service', 'diagnostics.devis']);

        return view('client.rendez-vous.show', ['rendezVous' => $rendezVous]);
    }

    /**
     * Le client ne peut annuler que tant que le garage n'a pas encore répondu.
     */
    public function cancel(RendezVous $rendezVous)
    {
        $this->authorizeOwnership($rendezVous);

        abort_unless($rendezVous->isModifiable(), 422, 'Ce rendez-vous ne peut plus être annulé.');

        $rendezVous->delete();

        return redirect()
            ->route('client.rendez-vous.index')
            ->with('status', 'Demande de rendez-vous annulée.');
    }

    private function authorizeOwnership(RendezVous $rendezVous): void
    {
        abort_unless($rendezVous->user_id === Auth::id(), 403);
    }
}
