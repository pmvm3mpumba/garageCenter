<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionInvoice;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function index()
    {
        $garage = auth()->user()->garages()->first();
        
        // Récupère l'abonnement actif ou le plus récent
        $activeSubscription = Subscription::where('garage_id', $garage->id)
                                          ->where('statut', 'ACTIF')
                                          ->where('date_fin', '>=', now())
                                          ->latest()
                                          ->first();

        $plans = SubscriptionPlan::where('actif', true)->get();

        return view('admin.subscriptions.index', compact('activeSubscription', 'plans'));
    }

    public function pay(Request $request, SubscriptionPlan $plan)
    {
        $garage = auth()->user()->garages()->first();
        $garageWallet = Wallet::firstOrCreate(
            ['owner_type' => 'GARAGE', 'owner_id' => $garage->id],
            ['balance' => 0, 'currency' => 'BIF', 'status' => 'ACTIF']
        );

        if ($garageWallet->balance < $plan->prix) {
            return back()->with('error', "Solde insuffisant dans votre portefeuille. Veuillez recharger votre solde. Manquant : " . number_format($plan->prix - $garageWallet->balance, 0, ',', ' ') . " BIF");
        }

        // Récupérer ou créer le portefeuille REVENUE de la plateforme
        $platformRevenueWallet = Wallet::firstOrCreate(
            ['owner_type' => 'PLATFORM', 'code' => 'REVENUE'],
            ['owner_id' => 0, 'balance' => 0, 'currency' => 'BIF', 'status' => 'ACTIF']
        );

        try {
            DB::transaction(function () use ($garage, $garageWallet, $platformRevenueWallet, $plan) {
                
                // 1. Débiter le portefeuille du garage
                $garageBalanceBefore = $garageWallet->balance;
                $garageBalanceAfter = $garageBalanceBefore - $plan->prix;
                
                $garageWallet->update(['balance' => $garageBalanceAfter]);

                Transaction::create([
                    'wallet_id' => $garageWallet->id,
                    'type' => 'SUBSCRIPTION',
                    'direction' => 'DEBIT',
                    'amount' => $plan->prix,
                    'balance_before' => $garageBalanceBefore,
                    'balance_after' => $garageBalanceAfter,
                    'description' => "Paiement abonnement : " . $plan->nom,
                    'created_by' => auth()->id()
                ]);

                // 2. Créditer le portefeuille REVENUE de la plateforme
                $platformBalanceBefore = $platformRevenueWallet->balance;
                $platformBalanceAfter = $platformBalanceBefore + $plan->prix;

                $platformRevenueWallet->update(['balance' => $platformBalanceAfter]);

                Transaction::create([
                    'wallet_id' => $platformRevenueWallet->id,
                    'type' => 'SUBSCRIPTION',
                    'direction' => 'CREDIT',
                    'amount' => $plan->prix,
                    'balance_before' => $platformBalanceBefore,
                    'balance_after' => $platformBalanceAfter,
                    'description' => "Reçu abonnement garage : " . $garage->nom,
                    'created_by' => auth()->id()
                ]);

                // 3. Créer / Activer l'abonnement EN PREMIER
                $dateDebut = now();
                $dateFin = now()->addDays($plan->duree_jours);

                $subscription = Subscription::create([
                    'garage_id' => $garage->id,
                    'plan_id' => $plan->id,
                    'date_debut' => $dateDebut,
                    'date_fin' => $dateFin,
                    'statut' => 'ACTIF'
                ]);

                // 4. Créer la facture d'abonnement EN UTILISANT L'ID DE L'ABONNEMENT
                SubscriptionInvoice::create([
                    'subscription_id' => $subscription->id, // Ici on a le vrai ID
                    'garage_id' => $garage->id,
                    'numero_facture' => 'FAC-ABT-' . date('Y') . '-' . strtoupper(Str::random(6)),
                    'montant' => $plan->prix,
                    'statut' => 'PAYEE',
                    'date_paiement' => now(),
                    'numero_recu' => 'RECU-' . strtoupper(Str::random(8))
                ]);

                // 5. Activer le garage si nécessaire
                if($garage->statut !== 'ACTIF') {
                    $garage->update(['statut' => 'ACTIF', 'date_activation' => now()]);
                }
            });

            return redirect()->route('admin.subscriptions.index')
                             ->with('success', "Félicitations ! Votre abonnement '{$plan->nom}' a été activé avec succès jusqu'au " . now()->addDays($plan->duree_jours)->format('d/m/Y') . ".");

        } catch (\Exception $e) {
            return back()->with('error', "Une erreur est survenue lors du paiement : " . $e->getMessage());
        }
    }
}