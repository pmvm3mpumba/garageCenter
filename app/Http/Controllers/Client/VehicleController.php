<?php

namespace App\Http\Controllers\Client;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleController extends ClientController
{
    public function index()
    {
        $vehicles = Auth::user()->vehicles()->latest()->get();

        return view('client.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('client.vehicles.form', ['vehicle' => new Vehicle]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        Auth::user()->vehicles()->create($data);

        return redirect()
            ->route('client.vehicles.index')
            ->with('status', 'Véhicule ajouté avec succès.');
    }

    public function edit(Vehicle $vehicle)
    {
        $this->authorizeOwnership($vehicle);

        return view('client.vehicles.form', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $this->authorizeOwnership($vehicle);

        $vehicle->update($this->validated($request));

        return redirect()
            ->route('client.vehicles.index')
            ->with('status', 'Véhicule mis à jour.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $this->authorizeOwnership($vehicle);

        $vehicle->delete();

        return redirect()
            ->route('client.vehicles.index')
            ->with('status', 'Véhicule supprimé.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'marque' => ['required', 'string', 'max:80'],
            'modele' => ['required', 'string', 'max:80'],
            'annee' => ['nullable', 'integer', 'min:1950', 'max:'.(date('Y') + 1)],
            'plaque_immatriculation' => ['required', 'string', 'max:30'],
            'kilometrage' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    /**
     * Un client ne doit jamais pouvoir agir sur le véhicule d'un autre client.
     */
    private function authorizeOwnership(Vehicle $vehicle): void
    {
        abort_unless($vehicle->user_id === Auth::id(), 403);
    }
}
