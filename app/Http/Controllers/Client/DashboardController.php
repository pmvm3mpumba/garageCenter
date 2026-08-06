<?php

namespace App\Http\Controllers\Client;

use Illuminate\Support\Facades\Auth;

class DashboardController extends ClientController
{
    public function index()
    {
        $user = Auth::user();
        $garage = $this->activeGarageUser()->garage;
        $garageId = $garage->id;

        $vehicles = $user->vehicles()->latest()->get();

        $prochainRdv = $user->rendezVous()
            ->where('garage_id', $garageId)
            ->whereIn('statut', ['EN_ATTENTE', 'ACCEPTE'])
            ->orderBy('date_souhaitee')
            ->first();

        $devisEnAttente = $user->devis()
            ->where('garage_id', $garageId)
            ->whereIn('statut', ['EN_ATTENTE', 'MODIFICATION_DEMANDEE'])
            ->count();

        $facturesImpayees = $user->factures()
            ->where('garage_id', $garageId)
            ->where('statut', false)
            ->get();

        $notificationsNonLues = $user->notifications()
            ->where('lu', false)
            ->latest()
            ->limit(5)
            ->get();

        return view('client.dashboard', [
            'garage' => $garage,
            'vehicles' => $vehicles,
            'prochainRdv' => $prochainRdv,
            'devisEnAttente' => $devisEnAttente,
            'facturesImpayees' => $facturesImpayees,
            'notificationsNonLues' => $notificationsNonLues,
            'soldeWallet' => $user->wallet?->balance,
        ]);
    }
}
