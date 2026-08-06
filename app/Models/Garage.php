<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Garage extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'image_couverture',
        'adresse',
        'telephone',
        'email',
        'responsable',
        'informations_complementaires',
        'statut',
        'date_activation',
    ];

    protected $casts = [
        'date_activation' => 'datetime',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'garage_id');
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class, 'owner_id')
            ->where('owner_type', 'GARAGE');
    }
}
