<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Piece;
use App\Models\Fournisseur;

class PieceController extends Controller
{
    public function index(Request $request)
    {
        $garage = $request->attributes->get('garage');
        
        $pieces = Piece::where('garage_id', $garage->id)
            ->latest()
            ->paginate(15);

        return view('admin.pieces.index', compact('pieces'));
    }

    public function create(Request $request)
    {
        $garage = $request->attributes->get('garage');
        
        // Pour lier la pièce à un fournisseur (optionnel)
        $fournisseurs = Fournisseur::where('garage_id', $garage->id)->orderBy('nom_complet')->get();

        return view('admin.pieces.create', compact('fournisseurs'));
    }

    public function store(Request $request)
    {
        $garage = $request->attributes->get('garage');

        $data = $request->validate([
            'reference' => 'nullable|string|max:100',
            'nom' => 'required|string|max:150',
            'unite' => 'required|string|max:20',
            'prix_unitaire' => 'required|numeric|min:0',
            'quantite_stock' => 'required|integer|min:0',
            'seuil_minimal' => 'required|integer|min:0',
            'duree_garantie_mois' => 'nullable|integer|min:0',
        ]);

        $data['garage_id'] = $garage->id;

        Piece::create($data);

        return redirect()->route('admin.pieces.index')->with('success', 'Pièce ajoutée au catalogue avec succès.');
    }
}