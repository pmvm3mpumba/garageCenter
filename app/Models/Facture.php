<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facture extends Model
{
    protected $fillable = [
        'garage_id',
        'intervention_id',
        'client_id',
        'sous_total_pieces',
        'sous_total_main_oeuvre',
        'montant_taxes',
        'montant_total',
        'statut',
        'date_emission',
        'numero_recu',
        'date_paiement',
    ];

    protected function casts(): array
    {
        return [
            'sous_total_pieces' => 'decimal:2',
            'sous_total_main_oeuvre' => 'decimal:2',
            'montant_taxes' => 'decimal:2',
            'montant_total' => 'decimal:2',
            'statut' => 'boolean', // false = non payée, true = payée
            'date_emission' => 'datetime',
            'date_paiement' => 'datetime',
        ];
    }

    public function garage(): BelongsTo
    {
        return $this->belongsTo(Garage::class);
    }

    public function intervention(): BelongsTo
    {
        return $this->belongsTo(Intervention::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(FactureDetail::class);
    }

    /**
     * Transactions de paiement liées à cette facture
     * (via la colonne polymorphe reference_type/reference_id de `transactions`).
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'reference_id')
            ->where('reference_type', self::class);
    }

    public function montantPaye(): float
    {
        return (float) $this->transactions()
            ->where('type', 'PAYMENT')
            ->where('direction', 'CREDIT')
            ->sum('amount');
    }

    public function resteAPayer(): float
    {
        return max(0, (float) $this->montant_total - $this->montantPaye());
    }
}
