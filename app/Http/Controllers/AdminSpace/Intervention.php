<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    protected $table = 'interventions';

    protected $fillable = [
        'garage_id', 'user_id', 'vehicle_id', 'type_intervention', 
        'devis_id', 'rendez_vous_id', 'reclamation_garantie_id', 
        'intervention_origine_id', 'date_planifiee', 'duree_estimee_minutes', 
        'date_debut', 'date_fin', 'temps_reel_minutes', 
        'travaux_effectues', 'observations_techniques', 'statut'
    ];

    protected $casts = [
        'date_planifiee' => 'datetime',
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
    ];

    public function garage() { return $this->belongsTo(Garage::class); }
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function vehicle() { return $this->belongsTo(Vehicle::class, 'vehicle_id'); }
    public function mecanicien() { return $this->belongsTo(User::class, 'mecanicien_id'); }
}