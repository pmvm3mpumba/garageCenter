<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_type',
        'owner_id',
        'code',
        'balance',
        'currency',
        'status',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    /**
     * Permet d'obtenir le propriétaire du portefeuille (User ou Garage).
     */
    public function owner()
    {
        return match ($this->owner_type) {
            'USER' => $this->belongsTo(User::class, 'owner_id'),
            'GARAGE' => $this->belongsTo(Garage::class, 'owner_id'),
            default => null,
        };
    }
}