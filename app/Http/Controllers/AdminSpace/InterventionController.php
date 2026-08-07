<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use App\Models\Intervention;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InterventionController extends Controller
{
    private function getGarageId()
    {
        return auth()->user()->garages()->first()->id ?? null;
    }

    /**
     * Afficher la liste des interventions (En cours et planifiées)
     */
    public function index()
    {
        $garageId = $this->getGarageId();
        
        $interventions = Intervention::where('garage_id', $garageId)
                                    ->whereIn('statut', ['PLANIFIEE', 'EN_COURS'])
                                    ->latest()
                                    ->get();

        return view('admin.interventions.index', compact('interventions'));
    }

    /**
     * Afficher le formulaire d'intervention directe
     */
    public function createDirecte()
    {
        // On récupère TOUS les utilisateurs de la plateforme pour le sélecteur
        $clients = User::orderBy('nom')->get();
        
        // On récupère tous les véhicules pour les filtrer en JS
        $vehicles = Vehicle::all();

        return view('admin.interventions.create-directe', compact('clients', 'vehicles'));
    }

    /**
     * Enregistrer l'intervention directe
     */
        /**
     * Enregistrer l'intervention directe
     */
    public function storeDirecte(Request $request)
    {
        $garageId = $this->getGarageId();

        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'travaux_effectues' => 'required|string',
            'observations_techniques' => 'nullable|string',
            'duree_estimee_minutes' => 'nullable|integer|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated, $garageId) {
                
                // LA LOGIQUE MAGIQUE : Si un client est sélectionné et n'est pas encore client du garage, on l'enregistre
                if (!empty($validated['user_id'])) {
                    $estDejaClient = DB::table('garage_users')
                                        ->where('garage_id', $garageId)
                                        ->where('user_id', $validated['user_id'])
                                        ->exists();

                    if (!$estDejaClient) {
                        // ATTENTION : On ne met PAS created_at et updated_at car ils n'existent pas dans la table
                        DB::table('garage_users')->insert([
                            'garage_id' => $garageId,
                            'user_id' => $validated['user_id'],
                            'role' => 'CLIENT',
                            'joined_at' => now(),
                        ]);
                    }
                }

                // Création de l'intervention directe
                Intervention::create([
                    'garage_id' => $garageId,
                    'user_id' => $validated['user_id'],
                    'vehicle_id' => $validated['vehicle_id'],
                    'type_intervention' => 'DIRECTE',
                    'travaux_effectues' => $validated['travaux_effectues'],
                    'observations_techniques' => $validated['observations_techniques'],
                    'duree_estimee_minutes' => $validated['duree_estimee_minutes'] ?? 0,
                    'statut' => 'EN_COURS', // Directe commence souvent immédiatement
                    'date_debut' => now(),
                ]);
            });

            return redirect()->route('admin.interventions.index')
                             ->with('success', 'Intervention directe créée avec succès. Le client a été associé à votre garage.');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la création : ' . $e->getMessage())->withInput();
        }
    }
}

