<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Tout le monde (y compris un visiteur non connecté) peut soumettre ce formulaire.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'prenom' => ['required', 'string', 'max:150'],
            'nom' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'cgu' => ['accepted'],
            // Conservé tel quel pour recréer l'écran de suggestion adapté après inscription.
            'intent' => ['nullable', 'in:garage'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'Un compte existe déjà avec cette adresse email.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'cgu.accepted' => "Vous devez accepter les conditions d'utilisation.",
        ];
    }
}