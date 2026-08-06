<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle minimal : la gestion complète du stock (ajout, seuils, mouvements)
 * relève de l'espace Admin garage. Ici on ne l'utilise qu'en lecture, pour
 * afficher le nom d'une pièce dans un devis / une intervention / une facture.
 */
class Piece extends Model
{
    protected $fillable = [
        'garage_id',
        'reference',
        'nom',
        'unite',
        'prix_unitaire',
        'quantite_stock',
        'seuil_minimal',
        'duree_garantie_mois',
    ];

    protected function casts(): array
    {
        return [
            'prix_unitaire' => 'decimal:2',
        ];
    }

    public function garage(): BelongsTo
    {
        return $this->belongsTo(Garage::class);
    }
}
