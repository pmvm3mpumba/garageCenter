<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Garage extends Model
{
    use HasFactory;

    /**
     * @var list<string> 
     */
    protected $fillable = [
        'nom',
        'image_couverture',
        'adresse',
        'telephone',
        'email',
        'responsable',
        'informations_complementaires',
        'statut',
        'date_activation',
    ];

    protected function casts(): array
    {
        return [
            'date_activation' => 'datetime',
        ];
    }

    /**
     * Tous les utilisateurs liés à ce garage (via garage_users), avec leur rôle.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'garage_users')
            ->withPivot('role', 'joined_at');
    }

    /**
     * Uniquement les administrateurs de ce garage.
     */
    public function admins(): BelongsToMany
    {
        return $this->users()->wherePivot('role', 'ADMIN');
    }

    public function estActif(): bool
    {
        return $this->statut === 'ACTIF';
    }

    public function imageCouvertureUrl(): ?string
    {
        return $this->image_couverture
            ? asset('storage/'.$this->image_couverture)
            : null;
    }
}
