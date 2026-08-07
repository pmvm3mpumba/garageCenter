<?php

// use App\Http\Controllers\AdminSpace\DashboardController;

// Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// });

use App\Http\Controllers\AdminSpace\DashboardController;
use App\Http\Controllers\AdminSpace\DiagnosticController;
use App\Http\Controllers\AdminSpace\DevisController;
use App\Http\Middleware\AdminMidleware\EnsureGarageContext;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AdminSpace\FournisseurController;
use App\Http\Controllers\AdminSpace\PieceController;
use App\Http\Controllers\AdminSpace\WalletController;
use App\Http\Controllers\AdminSpace\SubscriptionController;
use App\Http\Controllers\AdminSpace\ClientController;
use App\Http\Controllers\AdminSpace\VehiculeController;
use App\Http\Controllers\AdminSpace\RendezVousController;
use App\Http\Controllers\AdminSpace\InterventionController;

/*
|--------------------------------------------------------------------------
| Espace ADMIN DE GARAGE
|--------------------------------------------------------------------------
| IMPORTANT : EnsureGarageContext doit être ajouté ici, sinon $garage
| (utilisé dans le layout ET dans dashboard.blade.php) sera undefined
| et provoquera une ErrorException dès le premier rendu de la page.
|
| Toutes les routes ci-dessous existent au minimum en tant que routes
| nommées, même celles pas encore "vraiment" développées (via closure
| + vue placeholder). C'est un choix volontaire : Blade lève une
| RouteNotFoundException dès qu'un route() référence un nom absent,
| MÊME si ce lien n'est pas sur la page affichée (le sidebar est chargé
| partout). Sans ça, littéralement aucune page admin ne peut s'afficher
| tant que 100% du menu n'est pas développé.
*/
// Closure locale (pas de fonction globale, pour éviter tout risque de collision de nom)
// $placeholder = fn (string $titre) => fn () => view('admin.placeholder', ['titre' => $titre]);

// Route::middleware(['auth', EnsureGarageContext::class])
//     ->prefix('admin')->name('admin.')
//     ->group(function () use ($placeholder) {

//         // ================= TABLEAU DE BORD (réellement développé) =================
//         Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//         // Ajout pour le log Out
//         Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

//         // ================= RENDEZ-VOUS =================
//         Route::get('rendez-vous', $placeholder('Rendez-vous'))->name('rendez-vous.index');
//         Route::get('rendez-vous/{rendez_vous}', $placeholder('Détail rendez-vous'))->name('rendez-vous.show');

//         // ================= DIAGNOSTICS & DEVIS =================
//         Route::get('diagnostics', $placeholder('Diagnostics'))->name('diagnostics.index');
//         Route::get('diagnostics/creer', $placeholder('Nouveau diagnostic'))->name('diagnostics.create');

//         Route::get('devis', $placeholder('Devis'))->name('devis.index');
//         Route::get('devis/creer', $placeholder('Nouveau devis'))->name('devis.create');

//         // ================= INTERVENTIONS =================
//         Route::get('interventions', $placeholder('Interventions'))->name('interventions.index');
//         Route::get('interventions/directe/creer', $placeholder('Intervention directe'))->name('interventions.create-directe');
//         Route::get('interventions/terminees', $placeholder('Interventions terminées'))->name('interventions.terminees');
//         Route::get('interventions/{intervention}', $placeholder('Fiche intervention'))->name('interventions.show');

//         // ================= FACTURATION =================
//         Route::get('factures', $placeholder('Factures'))->name('factures.index');

//         // ================= CLIENTS & VEHICULES =================
//         Route::get('clients', $placeholder('Clients'))->name('clients.index');
//         Route::get('vehicules', $placeholder('Véhicules'))->name('vehicules.index');

//         // ================= STOCK & FOURNISSEURS =================
//         Route::get('pieces', $placeholder('Catalogue pièces'))->name('pieces.index');
//         Route::get('pieces/creer', $placeholder('Ajouter une pièce'))->name('pieces.create');
//         Route::get('fournisseurs', $placeholder('Fournisseurs'))->name('fournisseurs.index');

//         // ================= SERVICES =================
//         Route::get('services', $placeholder('Prestations & tarifs'))->name('services.index');

//         // ================= PORTEFEUILLE =================
//         Route::get('wallet', $placeholder('Portefeuille'))->name('wallet.index');

//         // ================= EQUIPE =================
//         Route::get('equipe', $placeholder('Équipe & mécaniciens'))->name('equipe.index');

//         // ================= PARAMETRES =================
//         Route::get('parametres/profil', $placeholder('Configuration du garage'))->name('parametres.profil');
//     });

// // À terme, remplacez chaque $placeholder(...) par un vrai controller
// // (ex: [RendezVousController::class, 'index']) au fur et à mesure
// // que vous développez chaque section.

/*
|--------------------------------------------------------------------------
| Espace ADMIN DE GARAGE
|--------------------------------------------------------------------------
*/
 $placeholder = fn (string $titre) => fn () => view('admin.placeholder', ['titre' => $titre]);

Route::middleware(['auth', EnsureGarageContext::class])
    ->prefix('admin')->name('admin.')
    ->group(function () use ($placeholder) {

        // ================= TABLEAU DE BORD =================
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

        // ================= RENDEZ-VOUS =================
        Route::get('rendez-vous', $placeholder('Rendez-vous'))->name('rendez-vous.index');
        Route::get('rendez-vous/{rendez_vous}', $placeholder('Détail rendez-vous'))->name('rendez-vous.show');

        // ================= DIAGNOSTICS & DEVIS =================
        Route::get('diagnostics', $placeholder('Diagnostics'))->name('diagnostics.index');
        Route::get('diagnostics/creer', $placeholder('Nouveau diagnostic'))->name('diagnostics.create');
        Route::get('devis', $placeholder('Devis'))->name('devis.index');
        Route::get('devis/creer', $placeholder('Nouveau devis'))->name('devis.create');

        // ================= INTERVENTIONS =================
        Route::get('interventions', $placeholder('Interventions'))->name('interventions.index');
        Route::get('interventions/directe/creer', $placeholder('Intervention directe'))->name('interventions.create-directe');
        Route::get('interventions/terminees', $placeholder('Interventions terminées'))->name('interventions.terminees');
        Route::get('interventions/{intervention}', $placeholder('Fiche intervention'))->name('interventions.show');

        // ================= GARANTIES & RECLAMATIONS =================
        // Voici la ligne manquante !
        Route::get('garanties', $placeholder('Garanties & Réclamations'))->name('garanties.index');

        // ================= FACTURATION =================
        Route::get('factures', $placeholder('Factures'))->name('factures.index');

        // ================= CLIENTS & VEHICULES =================
        //Route::get('clients', $placeholder('Clients'))->name('clients.index');
       // Route::get('vehicules', $placeholder('Véhicules'))->name('vehicules.index');
        // ================= CLIENTS & VEHICULES =================
        Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
        Route::get('clients/{client}', [ClientController::class, 'show'])->name('clients.show');
        
        Route::get('vehicules', [VehiculeController::class, 'index'])->name('vehicules.index');

 
        // ================= STOCK & FOURNISSEURS =================
        Route::get('pieces', $placeholder('Catalogue pièces'))->name('pieces.index');
        Route::get('pieces/creer', $placeholder('Ajouter une pièce'))->name('pieces.create');
        Route::get('fournisseurs', $placeholder('Fournisseurs'))->name('fournisseurs.index');

        // ================= SERVICES =================
        Route::get('services', $placeholder('Prestations & tarifs'))->name('services.index');

        // ================= PORTEFEUILLE =================
        Route::get('wallet', $placeholder('Portefeuille'))->name('wallet.index');

        // ================= EQUIPE =================
        Route::get('equipe', $placeholder('Équipe & mécaniciens'))->name('equipe.index');

        // ================= PARAMETRES =================
        Route::get('parametres/profil', $placeholder('Configuration du garage'))->name('parametres.profil');


        // ================= DEVIS ET DIAGNOSTICS =================
        Route::get('diagnostics', [DiagnosticController::class, 'index'])->name('diagnostics.index');
        Route::get('diagnostics/creer', [DiagnosticController::class, 'create'])->name('diagnostics.create');
        Route::post('diagnostics', [DiagnosticController::class, 'store'])->name('diagnostics.store');

        // ... dans ton groupe admin ...
        Route::get('devis', [DevisController::class, 'index'])->name('devis.index');
        Route::get('devis/creer', [DevisController::class, 'create'])->name('devis.create');
        Route::post('devis', [DevisController::class, 'store'])->name('devis.store');

 

        // ... dans ton groupe admin ...

        // ================= STOCK & FOURNISSEURS =================
        Route::get('pieces', [PieceController::class, 'index'])->name('pieces.index');
        Route::get('pieces/creer', [PieceController::class, 'create'])->name('pieces.create');
        Route::post('pieces', [PieceController::class, 'store'])->name('pieces.store');
        
        Route::get('fournisseurs', [FournisseurController::class, 'index'])->name('fournisseurs.index');
        Route::post('fournisseurs', [FournisseurController::class, 'store'])->name('fournisseurs.store');



        // ================= PORTEFEUILLE =================
        Route::get('wallet', [WalletController::class, 'index'])->name('wallet.index');
        Route::get('wallet/deposit', [WalletController::class, 'createDeposit'])->name('wallet.deposit.create');
        Route::post('wallet/deposit', [WalletController::class, 'storeDeposit'])->name('wallet.deposit.store');

        // ================= ABONNEMENTS =================
        Route::get('subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::post('subscriptions/{plan}/pay', [SubscriptionController::class, 'pay'])->name('subscriptions.pay');


        // ================= RENDEZ-VOUS =================
        Route::get('rendez-vous', [RendezVousController::class, 'index'])->name('rendez-vous.index');
        Route::get('rendez-vous/creer', [RendezVousController::class, 'create'])->name('rendez-vous.create');
        Route::post('rendez-vous', [RendezVousController::class, 'store'])->name('rendez-vous.store');
        Route::patch('rendez-vous/{rendez_vous}/statut', [RendezVousController::class, 'updateStatut'])->name('rendez-vous.updateStatut');
        Route::get('rendez-vous/{rendez_vous}', $placeholder('Détail rendez-vous'))->name('rendez-vous.show');


        // ================= INTERVENTIONS =================
        Route::get('interventions', [InterventionController::class, 'index'])->name('interventions.index');
        Route::get('interventions/directe/creer', [InterventionController::class, 'createDirecte'])->name('interventions.create-directe');
        Route::post('interventions/directe/store', [InterventionController::class, 'storeDirecte'])->name('interventions.store-directe');

        // Les autres restent en placeholder pour l'instant
        Route::get('interventions/terminees', $placeholder('Interventions terminées'))->name('interventions.terminees');
        Route::get('interventions/{intervention}', $placeholder('Fiche intervention'))->name('interventions.show');

    });