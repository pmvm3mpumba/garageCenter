<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use App\Models\DepositRequest;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    private function getGarageWallet()
    {
        $garage = auth()->user()->garages()->first();
        
        // Récupère ou crée le portefeuille du garage s'il n'existe pas
        $wallet = Wallet::firstOrCreate(
            ['owner_type' => 'GARAGE', 'owner_id' => $garage->id],
            ['balance' => 0, 'currency' => 'BIF', 'status' => 'ACTIF']
        );

        return $wallet;
    }

    public function index()
    {
        $wallet = $this->getGarageWallet();

        $transactions = Transaction::where('wallet_id', $wallet->id)
                                    ->latest()
                                    ->paginate(10);

        $depositRequests = DepositRequest::where('wallet_id', $wallet->id)
                                         ->latest()
                                          ->paginate(5);

        return view('admin.wallet.index', compact('wallet', 'transactions', 'depositRequests'));
    }

    public function createDeposit()
    {
        return view('admin.wallet.deposit');
    }

    public function storeDeposit(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000',
            'payment_method' => 'required|string|max:100',
            'payment_reference' => 'nullable|string|max:150',
            'proof' => 'nullable|string', // Pour l'instant texte ou URL de preuve
        ]);

        $wallet = $this->getGarageWallet();

        DepositRequest::create([
            'wallet_id' => $wallet->id,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'payment_reference' => $validated['payment_reference'] ?? null,
            'proof' => $validated['proof'] ?? null,
            'status' => 'PENDING'
        ]);

        return redirect()->route('admin.wallet.index')
                         ->with('success', 'Votre demande de dépôt a été soumise. Elle est en attente de validation par l\'administration.');
    }
}