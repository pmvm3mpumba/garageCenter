<?php

namespace App\Http\Middleware\AdminMidleware;

use App\Models\Garage;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Résout le garage "actif" (posé en session au login par
 * AuthenticatedSessionController::store) et le rend disponible :
 *   - dans toutes les vues, via View::share('garage', ...)
 *   - dans les contrôleurs, via $request->garage()
 *
 * À appliquer sur le groupe de routes admin (garage-admin), pas globalement.
 */

class EnsureGarageContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $garageId = session('active_garage_id');

        if (! $garageId) {
            // Session sans garage actif : soit l'utilisateur n'est pas admin
            // de garage, soit la session a expiré / a été manipulée.
            abort(403, 'Aucun garage actif pour cette session.');
        }

        $garage = Garage::find($garageId);

        if (! $garage) {
            abort(404, 'Garage introuvable.');
        }

        // Vérification de sécurité : l'utilisateur connecté doit bien être
        // ADMIN de CE garage précis. Sans ce contrôle, un utilisateur pourrait
        // en théorie modifier la valeur en session et accéder à un garage
        // qui n'est pas le sien.
        $estAdminDeCeGarage = $garage->garageUsers()
            ->where('user_id', $request->user()->id)
            ->where('role', 'ADMIN')
            ->exists();

        if (! $estAdminDeCeGarage) {
            abort(403, "Vous n'êtes pas administrateur de ce garage.");
        }

        // Disponible dans TOUTES les vues (y compris les partials/layouts)
        // sans avoir à le passer explicitement depuis chaque contrôleur.
        View::share('garage', $garage);

        // Disponible dans les contrôleurs : $request->attributes->get('garage')
        $request->attributes->set('garage', $garage);

        return $next($request);
    }
}