<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RendezVous;

use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;

class RendezVousController extends Controller
{
    public function index(Request $request)
    {
        $garage = $request->attributes->get('garage');

        $rendezVous = RendezVous::where('garage_id', $garage->id)
            ->with(['client', 'vehicule'])
            ->latest()
            ->paginate(10);

        return view('admin.rendez-vous.index', compact('rendezVous'));
    }

    public function create()
    {
        // L'admin peut sélectionner N'IMPORTE QUEL utilisateur du système
        $users = User::orderBy('nom')->get();
        // On récupère tous les véhicules pour le filtre dynamique en JS
        $vehicules = Vehicle::with('client:id,nom,prenom')->get();

        return view('admin.rendez-vous.create', compact('users', 'vehicules'));
    }

    public function store(Request $request)
    {
        $garage = $request->attributes->get('garage');

        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_souhaite' => 'nullable|string|max:150',
            'probleme_signale' => 'nullable|string',
            'date_souhaitee' => 'required|date',
        ]);

        // LA LOGIQUE METIER : Attacher l'utilisateur au garage s'il ne l'est pas déjà
        $isAlreadyClient = $garage->users()
            ->where('users.id', $data['user_id'])
            ->wherePivot('role', 'CLIENT')
            ->exists();

        if (!$isAlreadyClient) {
            $garage->users()->attach($data['user_id'], [
                'role' => 'CLIENT',
                'joined_at' => now(),
            ]);
        }

        // Création du rendez-vous (L'admin le créant, on le met directement en ATTENTE ou ACCEPTE)
        $data['garage_id'] = $garage->id;
        $data['statut'] = 'EN_ATTENTE'; 

        RendezVous::create($data);

        return redirect()->route('admin.rendez-vous.index')
            ->with('success', 'Rendez-vous créé. Le client a été lié à votre garage avec succès.');
    }

    public function updateStatut(Request $request, RendezVous $rendez_vous)
    {
        $garage = $request->attributes->get('garage');
        
        // Sécurité
        abort_unless($rendez_vous->garage_id == $garage->id, 403);

        $request->validate([
            'statut' => 'required|in:ACCEPTE,REFUSE'
        ]);

        $rendez_vous->statut = $request->statut;
        
        if ($request->statut == 'ACCEPTE') {
            $rendez_vous->date_confirmee = $rendez_vous->date_souhaitee;
        }
        
        $rendez_vous->save();

        return back()->with('success', 'Le statut du rendez-vous a été mis à jour.');
    }
}