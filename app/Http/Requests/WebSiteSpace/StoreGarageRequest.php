<?php

namespace App\Http\Requests\WebSiteSpace;

use Illuminate\Foundation\Http\FormRequest;

class StoreGarageRequest extends FormRequest
{
    /**
     * La route est déjà protégée par le middleware auth,
     * mais on double-vérifie ici par sécurité.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    // public function rules(): array
    // {
    //     return [
    //         'nom' => ['required', 'string', 'max:150'],
    //         'image_couverture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    //         'adresse' => ['nullable', 'string', 'max:255'],
    //         'telephone' => ['nullable', 'string', 'max:30'],
    //         'email' => ['required', 'email', 'max:150', 'unique:garages,email'],
    //         'responsable' => ['nullable', 'string', 'max:150'],
    //         'informations_complementaires' => ['nullable', 'string', 'max:5000'],
    //     ];
    // }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:150',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:30',
            'email' => 'required|string|email|max:150|unique:garages,email',
            'responsable' => 'nullable|string|max:150',
            'informations_complementaires' => 'nullable|string',
            'image_couverture' => 'nullable|image|mimes:jpeg,png,webp|max:5120', // 5 Mo max
            'plan_id' => 'required|exists:subscription_plans,id', // <-- LIGNE IMPORTANTE
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'Un garage est déjà enregistré avec cet email.',
            'image_couverture.image' => 'Le fichier doit être une image.',
            'image_couverture.mimes' => 'Formats acceptés : JPG, PNG, WEBP.',
            'image_couverture.max' => "L'image ne doit pas dépasser 5 Mo.",
        ];
    }
}