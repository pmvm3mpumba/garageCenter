<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'garage_id',
        'type_notification',
        'titre',
        'message',
        'lu',
        'envoye_par_email',
        'entite_type',
        'entite_id',
    ];

    protected function casts(): array
    {
        return [
            'lu' => 'boolean',
            'envoye_par_email' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function garage(): BelongsTo
    {
        return $this->belongsTo(Garage::class);
    }
}
