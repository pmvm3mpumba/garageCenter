<?php

namespace App\Http\Controllers\WebSiteSpace;

use App\Http\Controllers\Controller;
use App\Http\Requests\WebSiteSpace\StoreGarageRequest;
use App\Models\Garage;
use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GarageController extends Controller
{
    public function create(): View
    {
        // On récupère les plans actifs pour les afficher dans le formulaire
        $plans = SubscriptionPlan::where('actif', true)->get();

        return view('website.create_garage', compact('plans'));
    }

    public function store(StoreGarageRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_couverture')) {
            $data['image_couverture'] = $request->file('image_couverture')
                ->store('garages/covers', 'public');
        }

        // Le statut par défaut (DESACTIVE) et date_activation (null) viennent de la migration.
        $garage = Garage::create($data);

        $garage->users()->attach(Auth::id(), [
            'role' => 'ADMIN',
            'joined_at' => now(),
        ]);

        // --- NOUVEAUTÉ : Création de l'abonnement ---
        $plan = SubscriptionPlan::findOrFail($data['plan_id']);
        
        Subscription::create([
            'garage_id'  => $garage->id,
            'plan_id'    => $plan->id,
            'date_debut' => now()->toDateString(),
            'date_fin'   => now()->addDays($plan->duree_jours)->toDateString(),
            'statut'     => 'EN_ATTENTE', // En attente de paiement
        ]);
        // -------------------------------------------

        return redirect()->route('garage.create.success', $garage);
    }

    public function success(Garage $garage): View
    {
        abort_unless(
            $garage->admins()->whereKey(Auth::id())->exists(),
            403
        );

        return view('website.garage_pending', ['garage' => $garage]);
    }
}