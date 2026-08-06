<?php

namespace App\Http\Controllers\Client;

use App\Models\DepositRequest;
use App\Models\MethodePaiement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Portefeuille du client. Le solde n'est JAMAIS modifié directement ici :
 * il n'évolue que via App\Services\WalletService (paiement de facture) ou,
 * pour une recharge, via l'approbation d'une DepositRequest par l'espace
 * Admin garage. Ce contrôleur ne fait que consulter + créer la demande.
 */
class WalletController extends ClientController
{
    public function index()
    {
        $wallet = Auth::user()->wallet;

        $transactions = $wallet
            ? $wallet->transactions()->latest()->limit(30)->get()
            : collect();

        $depositRequests = $wallet
            ? $wallet->depositRequests()->latest()->get()
            : collect();

        return view('client.wallet.index', compact('wallet', 'transactions', 'depositRequests'));
    }

    public function create()
    {
        abort_unless(Auth::user()->wallet, 422, "Aucun portefeuille n'est associé à votre compte. Contactez le garage.");

        $garageId = $this->activeGarageId();
        $methodesPaiement = MethodePaiement::where('garage_id', $garageId)->where('actif', true)->get();

        return view('client.wallet.create', compact('methodesPaiement'));
    }

    public function store(Request $request)
    {
        $wallet = Auth::user()->wallet;
        abort_unless($wallet, 422, "Aucun portefeuille n'est associé à votre compte. Contactez le garage.");

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'string', 'max:100'],
            'payment_reference' => ['nullable', 'string', 'max:150'],
            'proof' => ['nullable', 'string', 'max:2000'],
        ]);

        DepositRequest::create([
            ...$data,
            'wallet_id' => $wallet->id,
            'status' => 'PENDING',
        ]);

        return redirect()
            ->route('client.wallet.index')
            ->with('status', 'Demande de recharge envoyée au garage.');
    }
}
