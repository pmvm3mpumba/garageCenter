<?php

namespace App\Http\Controllers\Client;

use Illuminate\Support\Facades\Auth;

/**
 * NOTE ÉQUIPE : édition du mot de passe / email = probablement partagée avec
 * le module d'authentification (mêmes règles pour tous les rôles). Ici on ne
 * fait qu'afficher le profil + le récapitulatif de la relation au garage.
 */
class ProfileController extends ClientController
{
    public function show()
    {
        $garageUser = $this->activeGarageUser();

        return view('client.profile.show', [
            'user' => Auth::user(),
            'garageUser' => $garageUser,
        ]);
    }
}
