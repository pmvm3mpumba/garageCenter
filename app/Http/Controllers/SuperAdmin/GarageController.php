<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Garage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class GarageController extends Controller
{
    public function index(): View
    {
        $garages = Schema::hasTable('garages') ? Garage::latest()->get() : collect();

        return view('super_admin.garages.index', compact('garages'));
    }

    public function show(Garage $garage): View
    {
        if (Schema::hasTable('subscriptions') && Schema::hasTable('wallets')) {
            $garage->load(['subscriptions.plan', 'wallet']);
        }

        return view('super_admin.garages.show', compact('garage'));
    }

    public function activate(Garage $garage): RedirectResponse
    {
        $garage->update([
            'statut' => 'ACTIF',
            'date_activation' => now(),
        ]);

        return redirect()->route('super_admin.garages.index')->with('success', 'Garage activé avec succès.');
    }

    public function deactivate(Garage $garage): RedirectResponse
    {
        $garage->update([
            'statut' => 'DESACTIVE',
            'date_activation' => null,
        ]);

        return redirect()->route('super_admin.garages.index')->with('success', 'Garage désactivé avec succès.');
    }

    public function suspendSubscription(Garage $garage): RedirectResponse
    {
        $garage->subscriptions()->update(['statut' => 'ANNULE']);
        $garage->update(['statut' => 'SUSPENDU']);

        return redirect()->route('super_admin.garages.show', $garage)->with('success', 'L\'abonnement du garage a été suspendu.');
    }
}
