<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Affiche le formulaire de création de compte.
     * ?intent=garage adapte simplement le texte d'intro dans la vue.
     */
    public function create(): View
    {
        return view('website.inscription', [
            'intent' => request('intent'),
        ]);
    }

    /**
     * Traite la soumission du formulaire, connecte l'utilisateur,
     * puis l'envoie vers l'écran de suggestion (ou l'URL qu'il visait
     * avant d'être redirigé vers l'inscription, via redirect()->intended()).
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'prenom' => $request->validated('prenom'),
            'nom' => $request->validated('nom'),
            'email' => $request->validated('email'),
            'telephone' => $request->validated('telephone'),
            // Le cast 'password' => 'hashed' du modèle se charge du hash.
            'password' => $request->validated('password'),
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended(
            route('garage.bienvenue', ['intent' => $request->input('intent')])
        );
    }

    /**
     * Écran "Et maintenant ?" affiché juste après la création du compte.
     * Protégé par le middleware auth (voir routes/web.php).
     */
    public function welcome(): View
    {
        return view('website.bienvenue');
    }
}