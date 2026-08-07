<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Diagnostic extends Model
{
    protected $fillable = [
        'garage_id',
        'vehicle_id',
        'rendez_vous_id',
        'reclamation_garantie_id',
        'constat',
    ];

    public function garage(): BelongsTo
    {
        return $this->belongsTo(Garage::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function rendezVous(): BelongsTo
    {
        return $this->belongsTo(RendezVous::class, 'rendez_vous_id');
    }

    // public function devis(): HasMany
    // {
    //     return $this->hasMany(Devis::class);
    // }
 
    public function vehicule() { return $this->belongsTo(Vehicle::class); }
    public function devis() { return $this->hasOne(Devis::class); }
}
