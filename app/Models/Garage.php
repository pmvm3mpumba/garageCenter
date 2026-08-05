<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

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

    /* =========================================================================
     | RELATIONS - UTILISATEURS & ACCÈS
     | ========================================================================= */

    /**
     * Tous les utilisateurs liés à ce garage (via garage_users) avec leur rôle.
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

    /**
     * Uniquement les clients enregistrés au niveau du garage.
     */
    public function clients(): BelongsToMany
    {
        return $this->users()->wherePivot('role', 'CLIENT');
    }

    /* =========================================================================
     | RELATIONS - ABONNEMENTS & COMPTABILITÉ SAAS
     | ========================================================================= */

    /**
     * Historique de tous les abonnements du garage.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Abonnement actuel / le plus récent.
     */
    public function activeSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)
            ->where('statut', 'ACTIF')
            ->latestOfMany();
    }

    /**
     * Factures d'abonnement SaaS émises pour ce garage.
     */
    public function subscriptionInvoices(): HasMany
    {
        return $this->hasMany(SubscriptionInvoice::class);
    }

    /**
     * Portefeuille financier interne du garage.
     */
    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class, 'entity_id')
            ->where('entity_type', 'GARAGE');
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
     | HELPERS & ACCESSEURS
     | ========================================================================= */

    /**
     * Vérifie si le garage a été activé par la plateforme.
     * Correction : La valeur ENUM exacte est 'ACTIVE'.
     */
    public function estActif(): bool
    {
        return $this->statut === 'ACTIVE';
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
