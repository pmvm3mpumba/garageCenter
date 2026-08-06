<?php

// namespace App\Models;

// use Database\Factories\UserFactory;
// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Relations\BelongsToMany;
// use Illuminate\Database\Eloquent\Relations\HasMany;
// use Illuminate\Foundation\Auth\User as Authenticatable;
// use Illuminate\Notifications\Notifiable;

// class User extends Authenticatable
// {
//     /** @use HasFactory<UserFactory> */
//     use HasFactory, Notifiable;

//     /**
//      * The attributes that are mass assignable.
//      *
//      * @var list<string>
//      */
//     protected $fillable = [
//         'nom',
//         'prenom',
//         'email',
//         'telephone',
//         'password',
//     ];

//     /**
//      * The attributes that should be hidden for serialization.
//      *
//      * @var list<string>
//      */
//     protected $hidden = [
//         'password',
//         'remember_token',
//     ];

//     /**
//      * Get the attributes that should be cast.
//      *
//      * @return array<string, string>
//      */
//     protected function casts(): array
//     {
//         return [
//             'email_verified_at' => 'datetime',
//             'password' => 'hashed',
//             'is_superuser' => 'boolean',
//             'is_active' => 'boolean',
//         ];
//     }

//     /**
//      * Nom complet, pratique pour l'affichage (ex: "Jean-Claude Ndayishimiye").
//      */
//     public function nomComplet(): string
//     {
//         return trim($this->prenom.' '.$this->nom);
//     }

//     /**
//      * Tous les garages liés à cet utilisateur (via garage_users), avec son rôle sur chacun.
//      */
//     public function garageUsers(): HasMany
//     {
//         return $this->hasMany(GarageUser::class);
//     }

//     public function garages(): BelongsToMany
//     {
//         return $this->belongsToMany(Garage::class, 'garage_users')
//             ->withPivot('role', 'joined_at');
//     }

//     /**
//      * True si l'utilisateur est déjà ADMIN d'au moins un garage.
//      */
//     public function possedeUnGarage(): bool
//     {
//         return $this->garages()->wherePivot('role', 'ADMIN')->exists();
//     }
// }

 

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
 

// use Illuminate\Contracts\Auth\MustVerifyEmail;

/**
 * NOTE ÉQUIPE : ce fichier est partagé par les 3 espaces (client / admin /
 * super_admin) ainsi que par le module d'authentification. Il a été corrigé
 * pour correspondre à la vraie table `users` (nom/prenom séparés,
 * is_superuser, is_active) au lieu de l'ancien squelette Laravel par défaut.
 * Merci de coordonner ici plutôt que de dupliquer des relations ailleurs.
 */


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
        'is_superuser',
        'is_active',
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

     /** @use HasFactory<UserFactory> */
     use HasFactory, Notifiable;

 
 
     public function getFullNameAttribute(): string
     {
         return trim("{$this->prenom} {$this->nom}");
     }
  
     public function wallet()
     {
         return $this->hasOne(Wallet::class, 'owner_id')->where('owner_type', 'USER');
     }
 
     public function notifications(): HasMany
     {
         return $this->hasMany(Notification::class);
     }
 
     // --- Relations spécifiques à l'espace Client ---
 
     public function vehicles(): HasMany
     {
         return $this->hasMany(Vehicle::class);
     }
 
     public function rendezVous(): HasMany
     {
         return $this->hasMany(RendezVous::class);
     }
 
     public function devis(): HasMany
     {
         return $this->hasMany(Devis::class);
     }
 
     public function interventions(): HasMany
     {
         return $this->hasMany(Intervention::class);
     }
 
     public function factures(): HasMany
     {
         return $this->hasMany(Facture::class, 'client_id');
     }
 
     public function reclamationsGarantie(): HasMany
     {
         return $this->hasMany(ReclamationGarantie::class);
     }
  
    
}
