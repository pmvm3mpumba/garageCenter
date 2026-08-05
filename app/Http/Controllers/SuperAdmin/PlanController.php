<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        $plans = Schema::hasTable('subscription_plans') ? SubscriptionPlan::latest()->get() : collect();

        return view('super_admin.plans.index', compact('plans'));
    }

    public function create(): View
    {
        return view('super_admin.plans.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prix' => ['required', 'numeric', 'min:0'],
            'duree_jours' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'actif' => ['nullable', 'boolean'],
        ]);

        SubscriptionPlan::create([
            'nom' => $validated['nom'],
            'type_periode' => 'mensuel',
            'duree_jours' => (int) $validated['duree_jours'],
            'prix' => $validated['prix'],
            'description' => $validated['description'] ?? null,
            'actif' => $validated['actif'] ?? true,
            'max_fournisseur' => null,
            'max_pieces' => null,
            'max_services' => null,
        ]);

        return redirect()->route('super_admin.plans.index')->with('success', 'Plan créé avec succès.');
    }

    public function edit(SubscriptionPlan $plan): View
    {
        return view('super_admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, SubscriptionPlan $plan): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prix' => ['required', 'numeric', 'min:0'],
            'duree_jours' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'actif' => ['nullable', 'boolean'],
        ]);

        $plan->update([
            'nom' => $validated['nom'],
            'duree_jours' => (int) $validated['duree_jours'],
            'prix' => $validated['prix'],
            'description' => $validated['description'] ?? null,
            'actif' => $validated['actif'] ?? false,
        ]);

        return redirect()->route('super_admin.plans.index')->with('success', 'Plan mis à jour avec succès.');
    }

    public function destroy(SubscriptionPlan $plan): RedirectResponse
    {
        $plan->delete();

        return redirect()->route('super_admin.plans.index')->with('success', 'Plan supprimé avec succès.');
    }
}
