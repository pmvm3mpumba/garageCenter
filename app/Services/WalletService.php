<?php

namespace App\Services;

use App\Models\Garage;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WalletService
{
    public function transfer(
        Wallet $from,
        ?Wallet $to,
        float $amount,
        string $type,
        string $description,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?int $createdBy = null,
    ): void {
        if ($amount <= 0) {
            throw ValidationException::withMessages(['montant' => 'Le montant doit être positif.']);
        }

        if ($from->status !== 'ACTIF') {
            throw ValidationException::withMessages(['montant' => "Le portefeuille source n'est pas actif."]);
        }

        if ((float) $from->balance < $amount) {
            throw ValidationException::withMessages(['montant' => 'Solde insuffisant.']);
        }

        DB::transaction(function () use ($from, $to, $amount, $type, $description, $referenceType, $referenceId, $createdBy) {
            $this->applyMovement($from, -$amount, $type, 'DEBIT', $description, $referenceType, $referenceId, $createdBy);

            if ($to) {
                $this->applyMovement($to, $amount, $type, 'CREDIT', $description, $referenceType, $referenceId, $createdBy);
            }
        });
    }

    private function applyMovement(
        Wallet $wallet,
        float $delta,
        string $type,
        string $direction,
        string $description,
        ?string $referenceType,
        ?int $referenceId,
        ?int $createdBy,
    ): void {
        $before = (float) $wallet->balance;
        $wallet->increment('balance', $delta);
        $after = $before + $delta;

        Transaction::create([
            'wallet_id' => $wallet->id,
            'type' => $type,
            'direction' => $direction,
            'amount' => abs($delta),
            'balance_before' => $before,
            'balance_after' => $after,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'description' => $description,
            'created_by' => $createdBy,
        ]);
    }

    public function garageWallet(int $garageId): ?Wallet
    {
        return Garage::find($garageId)?->wallet;
    }
}
