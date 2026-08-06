<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_superuser' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Nom complet, pratique pour l'affichage (ex: "Jean-Claude Ndayishimiye").
     */
    public function nomComplet(): string
    {
        return trim($this->prenom.' '.$this->nom);
    }

    /**
     * Tous les garages liés à cet utilisateur (via garage_users), avec son rôle sur chacun.
     */
    public function garageUsers(): HasMany
    {
        return $this->hasMany(GarageUser::class);
    }

    public function garages(): BelongsToMany
    {
        return $this->belongsToMany(Garage::class, 'garage_users')
            ->withPivot('role', 'joined_at');
    }

    /**
     * True si l'utilisateur est déjà ADMIN d'au moins un garage.
     */
    public function possedeUnGarage(): bool
    {
        return $this->garages()->wherePivot('role', 'ADMIN')->exists();
    }
}