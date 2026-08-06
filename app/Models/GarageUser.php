<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GarageUser extends Model
{
    protected $fillable = [
        'garage_id',
        'user_id',
        'role', // 'ADMIN' | 'CLIENT'
    ];

    public $timestamps = false; // la table n'a que joined_at, pas de updated_at

    protected $casts = [
        'joined_at' => 'datetime',
    ];

    public function garage(): BelongsTo
    {
        return $this->belongsTo(Garage::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}