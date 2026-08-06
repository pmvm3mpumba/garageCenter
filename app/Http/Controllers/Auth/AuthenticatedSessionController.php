<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\GarageUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Affiche la vue de connexion.
     */
    public function create(): View
    {
        return view('website.login');
    }

    /**
     * Traite la demande de connexion et redirige l'utilisateur selon son rôle.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        // Vérification si le compte est actif
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Votre compte a été désactivé. Veuillez contacter le support.',
            ]);
        }

        // -------------------------------------------------------------
        // INITIALISATION DE LA SESSION SELON LE PROFIL
        // -------------------------------------------------------------

        // CAS 1 : Super Administrateur de la plateforme
        if ($user->is_superuser) {
            session([
                'user_role' => 'SUPER_ADMIN',
                'active_garage_id' => null,
            ]);

            return redirect()->intended(route('super_admin.dashboard'));
        }

        // CAS 2 : Administrateur de Garage
        $garageUser = GarageUser::where('user_id', $user->id)
            ->where('role', 'ADMIN')
            ->first();

        if ($garageUser) {
            session([
                'user_role' => 'GARAGE_ADMIN',
                'active_garage_id' => $garageUser->garage_id,
            ]);

            return redirect()->intended(route('admin.dashboard'));
        }

        // CAS 3 : Client standard
        session([
            'user_role' => 'CLIENT',
            'active_garage_id' => null,
        ]);

        return redirect()->intended(route('client.dashboard'));
    }

    /**
     * Déconnexion de l'utilisateur.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('garage.login');
    }
}