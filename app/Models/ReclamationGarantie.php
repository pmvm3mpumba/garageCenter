<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReclamationGarantie extends Model
{
    protected $table = 'reclamations_garanties';

    protected $fillable = [
        'garage_id',
        'user_id',
        'intervention_origine_id',
        'motif',
        'decision',
        'couverture',
        'intervention_resultante_id',
        'motif_refus',
    ];

    public function garage(): BelongsTo
    {
        return $this->belongsTo(Garage::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function interventionOrigine(): BelongsTo
    {
        return $this->belongsTo(Intervention::class, 'intervention_origine_id');
    }

    public function interventionResultante(): BelongsTo
    {
        return $this->belongsTo(Intervention::class, 'intervention_resultante_id');
    }
}
