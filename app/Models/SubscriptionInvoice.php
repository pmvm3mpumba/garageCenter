<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionInvoice extends Model
{
    protected $table = 'subscription_invoices';

    // C'est ici qu'on autorise l'assignation massive des champs
    protected $fillable = [
        'subscription_id',
        'garage_id',
        'numero_facture',
        'montant',
        'statut',
        'date_emission',
        'date_paiement',
        'numero_recu',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_emission' => 'datetime',
        'date_paiement' => 'datetime',
    ];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function garage()
    {
        return $this->belongsTo(Garage::class);
    }
}