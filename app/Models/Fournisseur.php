<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fournisseur extends Model
{
    use HasFactory;

    protected $fillable = [
        'garage_id',
        'nom_complet',
        'telephone',
        'email',
        'adresse',
    ];

    // C'est la relation qui manquait !
    public function pieces()
    {
        // Comme il y a une table de liaison "fournisseur_pieces", on utilise belongsToMany
        return $this->belongsToMany(Piece::class, 'fournisseur_pieces', 'fournisseur_id', 'piece_id')
                    ->withPivot('prix_achat');
    }
}