<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RendezVous extends Model
{
    protected $table = 'rendez_vous';

    protected $fillable = [
        'garage_id',
        'user_id',
        'vehicle_id',
        'service_id',
        'probleme_signale',
        'service_souhaite',
        'date_souhaitee',
        'date_confirmee',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_souhaitee' => 'datetime',
            'date_confirmee' => 'datetime',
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

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function diagnostics(): HasMany
    {
        return $this->hasMany(Diagnostic::class);
    }

    public function intervention()
    {
        return $this->hasOne(Intervention::class);
    }

    public function isModifiable(): bool
    {
        return $this->statut === 'EN_ATTENTE';
    }

    // Dans app/Models/RendezVous.php
    public function diagnostic()
    {
        return $this->hasOne(Diagnostic::class);
    }
}
