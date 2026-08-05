<?php

namespace App\Http\Controllers\WebSiteSpace;

use App\Http\Controllers\Controller;
use App\Models\Garage;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebSiteController extends Controller
{
    /**
     * Page d'accueil & Annuaire dynamique.
     */
    public function index(Request $request): View
    {
        // Récupération des garages validés/actifs avec leurs relations
        $garages = Garage::query()
            ->where('statut', 'ACTIF')
            ->with(['services'])
            ->latest()
            ->paginate(6);

        // Chiffres clés dynamiques
        $stats = [
            'total_garages' => Garage::where('statut', 'ACTIF')->count(),
            'total_villes'  => Garage::where('statut', 'ACTIF')->whereNotNull('adresse')->distinct('adresse')->count('adresse'),
            'total_clients' => User::count(),
        ];

        // Plans d'abonnement SaaS actifs pour la section Tarifs
        $plans = SubscriptionPlan::where('actif', true)->get();

        return view('website.index', compact('garages', 'stats', 'plans'));
    }

    public function show(Garage $garage): View
    {
        if (! $garage->estActif()) {
            abort(404, 'Garage non disponible.');
        }

        // Charger les relations nécessaires et compter les enregistrements
        $garage->load(['services', 'pieces']);
        $garage->loadCount(['services', 'pieces']);

        return view('website.garage_details', compact('garage'));
    }
}