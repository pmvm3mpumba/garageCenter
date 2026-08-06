<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Devis extends Model
{
    protected $table = 'devis';

    protected $fillable = [
        'garage_id',
        'diagnostic_id',
        'user_id',
        'vehicle_id',
        'main_oeuvre_estimee',
        'montant_total_estime',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'main_oeuvre_estimee' => 'decimal:2',
            'montant_total_estime' => 'decimal:2',
        ];
    }

    public function garage(): BelongsTo
    {
        return $this->belongsTo(Garage::class);
    }

    public function diagnostic(): BelongsTo
    {
        return $this->belongsTo(Diagnostic::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(DevisDetail::class);
    }

    public function intervention()
    {
        return $this->hasOne(Intervention::class);
    }

    /**
     * Le client ne peut réagir (accepter/refuser/demander modif) que
     * tant que le devis est encore EN_ATTENTE ou MODIFICATION_DEMANDEE.
     */
    public function isRespondable(): bool
    {
        return in_array($this->statut, ['EN_ATTENTE', 'MODIFICATION_DEMANDEE'], true);
    }
}
