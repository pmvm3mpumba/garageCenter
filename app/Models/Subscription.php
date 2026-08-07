<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $table = 'subscriptions';

    protected $fillable = [
        'garage_id',
        'plan_id',
        'date_debut',
        'date_fin',
        'statut',
    ];

    public function garage(): BelongsTo
    {
        return $this->belongsTo(Garage::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date'
    ];

    public function invoices()
    {
        return $this->hasMany(SubscriptionInvoice::class);
    }


}