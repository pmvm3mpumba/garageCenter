<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fournisseur;

class FournisseurController extends Controller
{
    public function index(Request $request)
    {
        $garage = $request->attributes->get('garage');
        
        $fournisseurs = Fournisseur::where('garage_id', $garage->id)
            ->withCount('pieces')
            ->latest()
            ->paginate(10);

        return view('admin.fournisseurs.index', compact('fournisseurs'));
    }

    public function store(Request $request)
    {
        $garage = $request->attributes->get('garage');

        $data = $request->validate([
            'nom_complet' => 'required|string|max:150',
            'telephone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'adresse' => 'nullable|string|max:255',
        ]);

        $data['garage_id'] = $garage->id;

        Fournisseur::create($data);

        return redirect()->route('admin.fournisseurs.index')->with('success', 'Fournisseur ajouté avec succès.');
    }
}