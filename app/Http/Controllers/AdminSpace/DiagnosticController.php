<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Diagnostic;
use App\Models\Vehicle;
use App\Models\RendezVous;

class DiagnosticController extends Controller
{
    public function index(Request $request)
    {
        $garage = $request->attributes->get('garage');
        
        $diagnostics = Diagnostic::where('garage_id', $garage->id)
            ->with(['vehicule.client', 'rendezVous'])
            ->latest()
            ->paginate(10);

        return view('admin.diagnostics.index', compact('diagnostics'));
    }

    public function create(Request $request)
    {
        $garage = $request->attributes->get('garage');
        
        // 1. Récupérer les véhicules des clients de CE garage
        $clientIds = $garage->users()->wherePivot('role', 'CLIENT')->pluck('users.id');
        $vehicules = Vehicle::whereIn('user_id', $clientIds)->with('client')->get();

        // 2. Récupérer les rendez-vous acceptés/en attente qui n'ont pas encore de diagnostic
        $rendezVous = RendezVous::where('garage_id', $garage->id)
            ->whereDoesntHave('diagnostic')
            ->with(['client', 'vehicule'])
            ->latest()
            ->get();

        return view('admin.diagnostics.create', compact('vehicules', 'rendezVous'));
    }

    public function store(Request $request)
    {
        $garage = $request->attributes->get('garage');

        $data = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'rendez_vous_id' => 'nullable|exists:rendez_vous,id',
            'constat' => 'required|string',
        ]);

        $data['garage_id'] = $garage->id;
        
        Diagnostic::create($data);

        return redirect()->route('admin.diagnostics.index')->with('success', 'Diagnostic créé avec succès. Vous pouvez maintenant générer un devis si nécessaire.');
    }
}