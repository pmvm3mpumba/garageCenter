<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Intervention extends Model
{
    protected $fillable = [
        'garage_id',
        'user_id',
        'vehicle_id',
        'type_intervention',
        'devis_id',
        'rendez_vous_id',
        'reclamation_garantie_id',
        'intervention_origine_id',
        'date_planifiee',
        'duree_estimee_minutes',
        'date_debut',
        'date_fin',
        'temps_reel_minutes',
        'travaux_effectues',
        'observations_techniques',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_planifiee' => 'datetime',
            'date_debut' => 'datetime',
            'date_fin' => 'datetime',
        ];
    }

    public function garage(): BelongsTo
    {
        return $this->belongsTo(Garage::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function devis(): BelongsTo
    {
        return $this->belongsTo(Devis::class);
    }

    public function rendezVous(): BelongsTo
    {
        return $this->belongsTo(RendezVous::class, 'rendez_vous_id');
    }

    public function interventionOrigine(): BelongsTo
    {
        return $this->belongsTo(Intervention::class, 'intervention_origine_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(InterventionDetail::class);
    }

    public function garantie(): HasOne
    {
        return $this->hasOne(InterventionGarantie::class);
    }

    public function reclamationOrigine(): BelongsTo
    {
        return $this->belongsTo(ReclamationGarantie::class, 'reclamation_garantie_id');
    }

    public function facture(): HasOne
    {
        return $this->hasOne(Facture::class);
    }

        // L'utilisateur (mécanicien) assigné à l'intervention
    public function mecanicien()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


}
