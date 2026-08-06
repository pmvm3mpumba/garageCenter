<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{ 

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

    // public function owner(): BelongsTo
    // {
    //     return $this->belongsTo(User::class, 'owner_id');
    // }


    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function depositRequests(): HasMany
    {
        return $this->hasMany(DepositRequest::class);
    }

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:2',
        ];
    }
}
 


 