<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Devis;
use App\Models\Diagnostic;
use App\Models\Vehicle;
use App\Models\Piece;

class DevisController extends Controller
{
    /**
     * Affiche la liste des devis du garage.
     */
    public function index(Request $request)
    {
        $garage = $request->attributes->get('garage');
        
        $devis = Devis::where('garage_id', $garage->id)
            ->with(['client', 'vehicule', 'diagnostic'])
            ->latest()
            ->paginate(10);

        return view('admin.devis.index', compact('devis'));
    }

    /**
     * Affiche le formulaire de création d'un devis.
     */
    public function create(Request $request)
    {
        $garage = $request->attributes->get('garage');
        
        // 1. Récupérer les véhicules des clients de CE garage
        $clientIds = $garage->users()->wherePivot('role', 'CLIENT')->pluck('users.id');
        $vehicules = Vehicle::whereIn('user_id', $clientIds)->with('client')->get();

        // 2. Récupérer les pièces disponibles en stock
        $pieces = Piece::where('garage_id', $garage->id)->where('quantite_stock', '>', 0)->get();

        // 3. Récupérer les diagnostics qui n'ont pas encore de devis associé
        $diagnostics = Diagnostic::where('garage_id', $garage->id)
            ->whereDoesntHave('devis')
            ->with('vehicule.client')
            ->latest()
            ->get();

        return view('admin.devis.create', compact('vehicules', 'pieces', 'diagnostics'));
    }

    /**
     * Enregistre le devis et ses détails (pièces + main d'œuvre).
     */
    public function store(Request $request)
    {
        $garage = $request->attributes->get('garage');

        $data = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'user_id' => 'required|exists:users,id',
            'diagnostic_id' => 'nullable|exists:diagnostics,id',
            'main_oeuvre_estimee' => 'required|numeric|min:0',
            'pieces' => 'nullable|array',
            'pieces.*.piece_id' => 'required|exists:pieces,id',
            'pieces.*.quantite' => 'required|integer|min:1',
            'pieces.*.prix_unitaire_estime' => 'required|numeric|min:0',
        ]);

        // Calcul du montant total estimé
        $montantPieces = 0;
        foreach ($data['pieces'] ?? [] as $p) {
            $montantPieces += $p['quantite'] * $p['prix_unitaire_estime'];
        }
        $montantTotal = $montantPieces + $data['main_oeuvre_estimee'];

        // Création du devis principal
        $devis = Devis::create([
            'garage_id' => $garage->id,
            'vehicle_id' => $data['vehicle_id'],
            'user_id' => $data['user_id'],
            'diagnostic_id' => $data['diagnostic_id'] ?? null, // Prise en charge du diagnostic
            'main_oeuvre_estimee' => $data['main_oeuvre_estimee'],
            'montant_total_estime' => $montantTotal,
            'statut' => 'EN_ATTENTE',
        ]);

        // Sauvegarde des détails du devis (les pièces)
        foreach ($data['pieces'] ?? [] as $p) {
            $devis->details()->create([
                'piece_id' => $p['piece_id'],
                'quantite' => $p['quantite'],
                'prix_unitaire_estime' => $p['prix_unitaire_estime'],
            ]);
        }

        return redirect()->route('admin.devis.index')->with('success', 'Devis généré avec succès. Montant total : ' . number_format($montantTotal, 0, ',', ' ') . ' BIF');
    }
}