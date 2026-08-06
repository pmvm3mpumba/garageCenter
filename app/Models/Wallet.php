<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wallet extends Model
{
    use HasFactory;

    protected $table = 'wallets';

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

    public function owner(): BelongsTo
    {
        return match ($this->owner_type) {
            'USER' => $this->belongsTo(User::class, 'owner_id'),
            'GARAGE' => $this->belongsTo(Garage::class, 'owner_id'),
            default => $this->belongsTo(User::class, 'owner_id'),
        };
    }
}
