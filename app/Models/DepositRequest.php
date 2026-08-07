<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * NOTE ÉQUIPE : le client ne peut renseigner que amount / payment_method /
 * payment_reference / proof à la création (statut toujours PENDING).
 * Les colonnes processed_by / processed_at / status / rejection_reason sont
 * réservées à l'espace Admin garage (lot Admin/Super Admin), qui doit créditer
 * le wallet via App\Services\WalletService::transfer() lors de l'approbation
 * (type 'DEPOSIT', reference_type = self::class) plutôt que de modifier
 * `balance` directement.
 */
class DepositRequest extends Model
{
    protected $fillable = [
        'wallet_id',
        'amount',
        'payment_method',
        'payment_reference',
        'proof',
        'status',
        'processed_by',
        'processed_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'processed_at' => 'datetime',
        ];
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    protected $table = 'deposit_requests';
 
    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime'
    ];
 
}
 