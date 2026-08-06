<?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\HasMany;
// use Illuminate\Database\Eloquent\Relations\HasOne;

// class Garage extends Model
// {
//     use HasFactory;

//     protected $fillable = [
//         'nom',
//         'image_couverture',
//         'adresse',
//         'telephone',
//         'email',
//         'responsable',
//         'informations_complementaires',
//         'statut',
//         'date_activation',
//     ];

//     protected $casts = [
//         'date_activation' => 'datetime',
//     ];

//     public function subscriptions(): HasMany
//     {
//         return $this->hasMany(Subscription::class, 'garage_id');
//     }

//     public function wallet(): HasOne
//     {
//         return $this->hasOne(Wallet::class, 'owner_id')
//             ->where('owner_type', 'GARAGE');
//     }

//     /* =========================================================================
//      | RELATIONS - WORKFLOW ATELIER (Services, RDV, Stock, Interventions...)
//      | ========================================================================= */

//     public function services(): HasMany
//     {
//         return $this->hasMany(Service::class);
//     }

//     public function rendezVous(): HasMany
//     {
//         return $this->hasMany(RendezVous::class);
//     }

//     public function fournisseurs(): HasMany
//     {
//         return $this->hasMany(Fournisseur::class);
//     }

//     public function pieces(): HasMany
//     {
//         return $this->hasMany(Piece::class);
//     }

//     public function interventions(): HasMany
//     {
//         return $this->hasMany(Intervention::class);
//     }

//     public function factures(): HasMany
//     {
//         return $this->hasMany(Facture::class);
//     }

//     /* =========================================================================
//     | HELPERS & ACCESSEURS
//      | ========================================================================= */

//     /**
//      * Vérifie si le garage a été activé par la plateforme.
//      * Correction : La valeur ENUM exacte est 'ACTIVE'.
//      */
//     public function estActif(): bool
//     {
//         return $this->statut === 'ACTIF';
//     }

//     /**
//      * URL de l'image de couverture avec image par défaut si absente.
//      */
//     public function imageCouvertureUrl(): string
//     {
//         if ($this->image_couverture && Storage::disk('public')->exists($this->image_couverture)) {
//             return Storage::url($this->image_couverture);
//         }

//         return 'https://images.unsplash.com/photo-1723099971299-3789db53604c?q=80&w=800&auto=format&fit=crop';
//     }

// }


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage; // manquait : nécessaire pour imageCouvertureUrl()

class Garage extends Model
{
    use HasFactory;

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

    protected $casts = [
        'date_activation' => 'datetime',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'garage_id');
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class, 'owner_id')
            ->where('owner_type', 'GARAGE');
    }

    /* =========================================================================
     | RELATIONS - WORKFLOW ATELIER (Services, RDV, Stock, Interventions...)
     | ========================================================================= */

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class);
    }

    public function fournisseurs(): HasMany
    {
        return $this->hasMany(Fournisseur::class);
    }

    public function pieces(): HasMany
    {
        return $this->hasMany(Piece::class);
    }

    public function interventions(): HasMany
    {
        return $this->hasMany(Intervention::class);
    }

    public function factures(): HasMany
    {
        return $this->hasMany(Facture::class);
    }

    /* =========================================================================
     | RELATIONS - UTILISATEURS DU GARAGE (admin / client)
     | Nécessaire pour EnsureGarageContext, qui vérifie que l'utilisateur
     | connecté est bien ADMIN de ce garage avant de le laisser entrer.
     | ========================================================================= */

    /**
     * Les lignes brutes de la table pivot garage_users pour ce garage
     * (garage_id, user_id, role, joined_at).
     */
    public function garageUsers(): HasMany
    {
        return $this->hasMany(GarageUser::class);
    }

    /**
     * Les utilisateurs rattachés à ce garage (tous rôles confondus),
     * avec le rôle accessible via ->pivot->role.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'garage_users')
            ->withPivot('role')
            ->withTimestamps(false); // garage_users n'a que joined_at, pas updated_at
    }

    /**
     * Uniquement les admins du garage.
     */
    public function admins(): BelongsToMany
    {
        return $this->users()->wherePivot('role', 'ADMIN');
    }

    /**
     * Uniquement les clients du garage.
     */
    public function clients(): BelongsToMany
    {
        return $this->users()->wherePivot('role', 'CLIENT');
    }

    /* =========================================================================
     | HELPERS & ACCESSEURS
     | ========================================================================= */

    /**
     * Vérifie si le garage a été activé par la plateforme.
     * Correction : La valeur ENUM exacte est 'ACTIF'.
     */
    public function estActif(): bool
    {
        return $this->statut === 'ACTIF';
    }

    /**
     * URL de l'image de couverture avec image par défaut si absente.
     */
    public function imageCouvertureUrl(): string
    {
        if ($this->image_couverture && Storage::disk('public')->exists($this->image_couverture)) {
            return Storage::url($this->image_couverture);
        }

        return 'https://images.unsplash.com/photo-1723099971299-3789db53604c?q=80&w=800&auto=format&fit=crop';
    }
}