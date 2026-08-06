<?php

namespace App\Http\Controllers\Client;

use App\Models\GarageUser;
use Illuminate\Support\Facades\Auth;

/**
 * Onglet "Mes garages" : un client peut être enregistré comme CLIENT dans
 * plusieurs garages (ex: visité plusieurs garages différents). Ce module
 * liste ces garages et permet de choisir lequel est "actif" pour le reste
 * de la navigation (dashboard, véhicules, devis, factures... sont alors
 * filtrés sur ce garage).
 *
 * NOTE ÉQUIPE : ceci ne concerne QUE les garages où l'utilisateur est déjà
 * client (table garage_users). Ce n'est pas un annuaire public de tous les
 * garages de la plateforme — si un tel annuaire est nécessaire côté site
 * web, il relève du lot site public, pas de ce contrôleur.
 */
class GarageController extends ClientController
{
    public function index()
    {
        $garageUsers = Auth::user()->garageUsers()
            ->where('role', 'CLIENT')
            ->with('garage')
            ->get();

        $activeGarageUserId = $this->activeGarageUser()->id;

        return view('client.garages.index', compact('garageUsers', 'activeGarageUserId'));
    }

    /**
     * Change le garage actif de la session. Ne peut porter que sur un garage
     * où l'utilisateur est effectivement client, et dont le statut est ACTIF.
     */
    public function select(GarageUser $garageUser)
    {
        abort_unless($garageUser->user_id === Auth::id(), 403);
        abort_unless($garageUser->role === 'CLIENT', 403);

        $garageUser->loadMissing('garage');
        abort_unless($garageUser->garage->statut === 'ACTIF', 422, "Ce garage n'est pas actif actuellement.");

        session(['client_active_garage_user_id' => $garageUser->id]);

        return redirect()
            ->route('client.dashboard')
            ->with('status', 'Garage actif : '.$garageUser->garage->nom);
    }
}
