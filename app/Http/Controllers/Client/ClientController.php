<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\GarageUser;
use Illuminate\Support\Facades\Auth;

/**
 * Contrôleur de base de l'espace Client.
 *
 * Un même utilisateur peut être client de plusieurs garages (il peut s'être
 * présenté dans plusieurs garages différents). Ce contrôleur centralise la
 * résolution du "garage actif" (celui affiché dans l'espace client à un
 * instant donné) afin que chaque sous-contrôleur filtre systématiquement
 * ses requêtes par garage_id + user_id.
 */
abstract class ClientController extends Controller
{
    /**
     * Retourne le lien garage_users (rôle CLIENT) actuellement actif.
     * À défaut de sélection explicite en session, on prend le premier garage
     * du client. Le composant de switch multi-garage pourra être ajouté plus
     * tard sans changer cette API.
     */
    protected function activeGarageUser(): GarageUser
    {
        $user = Auth::user();

        $garageUserId = session('client_active_garage_user_id');

        $query = $user->garageUsers()->where('role', 'CLIENT');

        $garageUser = $garageUserId
            ? (clone $query)->find($garageUserId)
            : null;

        $garageUser ??= $query->with('garage')->orderBy('id')->first();

        abort_if(! $garageUser, 403, "Vous n'êtes enregistré comme client d'aucun garage.");

        session(['client_active_garage_user_id' => $garageUser->id]);

        return $garageUser;
    }

    protected function activeGarageId(): int
    {
        return $this->activeGarageUser()->garage_id;
    }
}
