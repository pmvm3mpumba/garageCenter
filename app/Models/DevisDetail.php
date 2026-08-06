<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DevisDetail extends Model
{
    protected $fillable = [
        'devis_id',
        'piece_id',
        'quantite',
        'prix_unitaire_estime',
    ];

    protected function casts(): array
    {
        return [
            'prix_unitaire_estime' => 'decimal:2',
        ];
    }

    public function devis(): BelongsTo
    {
        return $this->belongsTo(Devis::class);
    }

    public function piece(): BelongsTo
    {
        return $this->belongsTo(Piece::class);
    }

    public function getMontantLigneAttribute(): float
    {
        return (float) $this->quantite * (float) $this->prix_unitaire_estime;
    }
}
