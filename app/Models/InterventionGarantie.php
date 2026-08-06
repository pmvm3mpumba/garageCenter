<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterventionGarantie extends Model
{
    protected $fillable = [
        'intervention_id',
        'duree_garantie_mois',
        'type_couverture',
        'date_debut',
        'date_expiration',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_expiration' => 'date',
        ];
    }

    public function intervention(): BelongsTo
    {
        return $this->belongsTo(Intervention::class);
    }

    public function isValide(): bool
    {
        return $this->date_expiration === null || $this->date_expiration->isFuture();
    }
}
