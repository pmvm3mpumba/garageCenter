<?php

// namespace App\Http\Controllers\AdminSpace;

// use App\Http\Controllers\Controller;
// use App\Models\Garage;
// use App\Models\RendezVous;
// use App\Models\Intervention;
// use App\Models\Piece;
// use App\Models\Wallet;
// use App\Models\Facture;
// use Illuminate\View\View;
// use Carbon\Carbon;

// class DashboardController extends Controller
// {
//     /**
//      * Affiche le tableau de bord de l'administrateur de garage.
//      */
//     public function index(): View
//     {
//         // 1. Récupération du garage via l'ID stocké en session lors du login
//         $garageId = session('active_garage_id');

//         if (! $garageId) {
//             abort(403, 'Aucun garage actif associé à cette session.');
//         }

//         $garage = Garage::findOrFail($garageId);
//         $today = Carbon::today();

//         // 2. Statistiques KPI (Rendez-vous corrigés avec date_confirmee)
//         $rdvAujourdhuiCount = RendezVous::where('garage_id', $garage->id)
//             ->whereDate('date_confirmee', $today)
//             ->count();

//         $rdvEnAttenteCount = RendezVous::where('garage_id', $garage->id)
//             ->where('statut', 'EN_ATTENTE')
//             ->count();

//         $interventionsEnCoursCount = Intervention::where('garage_id', $garage->id)
//             ->whereIn('statut', ['EN_COURS', 'EN_ATTENTE_PIECE'])
//             ->count();

//         $piecesAlerteCount = Piece::where('garage_id', $garage->id)
//             ->whereColumn('quantite_stock', '<=', 'seuil_minimal')
//             ->count();

//         // 3. Wallet & Finances
//         $wallet = Wallet::where('owner_id', $garage->id)->first();
//         $soldeWallet = $wallet ? $wallet->balance : 0;

//         $caMois = Facture::where('garage_id', $garage->id)
//             ->where('statut', 'PAYEE')
//             ->whereMonth('created_at', Carbon::now()->month)
//             ->whereYear('created_at', Carbon::now()->year)
//             ->sum('montant_total');

//         // 4. Listes pour les tableaux d'activité
//         // Adaptation des relations ('user', 'vehicle', 'service') et tri par 'date_confirmee'
//         $rdvAujourdhui = RendezVous::with(['user', 'vehicle', 'service'])
//             ->where('garage_id', $garage->id)
//             ->whereDate('date_confirmee', $today)
//             ->orderBy('date_confirmee', 'asc')
//             ->get();

//         $interventionsEnCours = Intervention::with(['vehicule', 'mecanicien'])
//             ->where('garage_id', $garage->id)
//             ->whereIn('statut', ['EN_COURS', 'EN_ATTENTE_PIECE'])
//             ->latest()
//             ->take(5)
//             ->get();

//         $piecesAlerte = Piece::where('garage_id', $garage->id)
//             ->whereColumn('quantite_stock', '<=', 'seuil_minimal')
//             ->take(5)
//             ->get();

//         // 5. Envoi vers la vue `resources/views/admin/dashboard.blade.php`
//         return view('admin.dashboard', compact(
//             'garage',
//             'soldeWallet',
//             'caMois',
//             'rdvAujourdhuiCount',
//             'rdvEnAttenteCount',
//             'interventionsEnCoursCount',
//             'piecesAlerteCount',
//             'rdvAujourdhui',
//             'interventionsEnCours',
//             'piecesAlerte'
//         ));
//     }
// }


namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\RendezVous;
use App\Models\Intervention;
use App\Models\Piece;
use App\Models\Facture;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Récupération du garage 
        // (On suppose que EnsureGarageContext partage le garage, sinon on le récupère)
        $garage = $request->attributes->get('garage') ?? auth()->user()->garages()->first();

        if (!$garage) {
            abort(403, "Aucun garage associé à cet utilisateur.");
        }

        // 2. Solde du portefeuille du garage
        $wallet = Wallet::where('owner_type', 'GARAGE')->where('owner_id', $garage->id)->first();
        $soldeWallet = $wallet ? $wallet->balance : 0;

        // 3. Chiffre d'affaires du mois en cours (Factures payées ce mois-ci)
        $caMois = Facture::where('garage_id', $garage->id)
            ->where('statut', 1) // 1 = payée (selon ta BDD)
            ->whereMonth('date_paiement', Carbon::now()->month)
            ->whereYear('date_paiement', Carbon::now()->year)
            ->sum('montant_total');

        // 4. Rendez-vous du jour
        $rdvAujourdhui = RendezVous::where('garage_id', $garage->id)
            ->whereDate('date_souhaitee', Carbon::today())
            ->with(['client', 'vehicule', 'service'])
            ->orderBy('date_souhaitee', 'asc')
            ->get();
        
        $rdvAujourdhuiCount = $rdvAujourdhui->count();

        // 5. Nombre total de RDV en attente de validation
        $rdvEnAttenteCount = RendezVous::where('garage_id', $garage->id)
            ->where('statut', 'EN_ATTENTE')
            ->count();

        // 6. Interventions actuellement à l'atelier (En cours)
        $interventionsEnCours = Intervention::where('garage_id', $garage->id)
            ->where('statut', 'EN_COURS')
            ->with(['vehicule', 'mecanicien'])
            ->get();
        
        $interventionsEnCoursCount = $interventionsEnCours->count();

        // 7. Pièces en alerte de stock (quantité <= seuil_minimal)
        $piecesAlerte = Piece::where('garage_id', $garage->id)
            ->whereColumn('quantite_stock', '<=', 'seuil_minimal')
            ->orderBy('quantite_stock', 'asc')
            ->get();
        
        $piecesAlerteCount = $piecesAlerte->count();

        // 8. Notifications (pour le menu latéral)
        $notificationsNonLuesCount = 0; // À dynamiser quand tu feras le module de notifs

        return view('admin.dashboard', compact(
            'garage',
            'soldeWallet',
            'caMois',
            'rdvAujourdhui',
            'rdvAujourdhuiCount',
            'rdvEnAttenteCount',
            'interventionsEnCours',
            'interventionsEnCoursCount',
            'piecesAlerte',
            'piecesAlerteCount',
            'notificationsNonLuesCount'
        ));
    }
}
