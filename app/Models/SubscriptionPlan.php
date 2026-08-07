<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $table = 'subscription_plans';

    protected $fillable = [
        'nom',
        'type_periode',
        'duree_jours',
        'prix',
        'description',
        'actif',
        'max_fournisseur',
        'max_pieces',
        'max_services',
    ];


    protected $casts = [
        'prix' => 'decimal:2',
        'actif' => 'boolean'
    ];
}
