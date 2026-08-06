<?php

namespace App\Http\Controllers\Client;

use App\Models\Facture;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class FactureController extends ClientController
{
    public function __construct(private readonly WalletService $wallets) {}

    public function index()
    {
        $garageId = $this->activeGarageId();

        $factures = Auth::user()->factures()
            ->where('garage_id', $garageId)
            ->with('intervention')
            ->latest('date_emission')
            ->get();

        return view('client.factures.index', compact('factures'));
    }

    public function show(Facture $facture)
    {
        $this->authorizeOwnership($facture);

        $facture->load(['details.piece', 'intervention.vehicle']);

        return view('client.factures.show', [
            'facture' => $facture,
            'resteAPayer' => $facture->resteAPayer(),
        ]);
    }

    /**
     * Paiement total ou partiel d'une facture, via le WalletService partagé
     * (app/Services/WalletService.php) : débit du wallet du client, crédit
     * du wallet du garage, traçabilité complète dans `transactions`.
     *
     * NOTE ÉQUIPE : si un vrai prestataire de paiement (mobile money, carte...)
     * est branché plus tard, seule cette méthode évoluera — la logique de
     * mouvement de fonds elle-même reste centralisée dans WalletService.
     */
    public function pay(Request $request, Facture $facture)
    {
        $this->authorizeOwnership($facture);

        $resteAPayer = $facture->resteAPayer();
        abort_if($resteAPayer <= 0, 422, 'Cette facture est déjà entièrement payée.');

        $data = $request->validate([
            'montant' => ['required', 'numeric', 'min:1', 'max:'.$resteAPayer],
        ]);

        $clientWallet = Auth::user()->wallet;

        if (! $clientWallet) {
            throw ValidationException::withMessages([
                'montant' => "Aucun portefeuille n'est disponible pour ce paiement.",
            ]);
        }

        $garageWallet = $this->wallets->garageWallet($facture->garage_id);

        $this->wallets->transfer(
            from: $clientWallet,
            to: $garageWallet,
            amount: (float) $data['montant'],
            type: 'PAYMENT',
            description: 'Paiement facture #'.$facture->id,
            referenceType: Facture::class,
            referenceId: $facture->id,
            createdBy: Auth::id(),
        );

        if ($facture->resteAPayer() <= 0) {
            $facture->update(['statut' => true, 'date_paiement' => now()]);
        }

        return back()->with('status', 'Paiement enregistré.');
    }

    private function authorizeOwnership(Facture $facture): void
    {
        abort_unless($facture->client_id === Auth::id(), 403);
    }
}
