<?php 
 
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\WebSiteSpace\GarageController;
use App\Http\Controllers\WebSiteSpace\WebSiteController;
use Illuminate\Support\Facades\Route;

Route::prefix('garage')->name('garage.')->group(function () {

    // Landing page & Annuaire dynamique
    Route::get('/index', [WebSiteController::class, 'index'])->name('index');
 
    // Connexion
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');


    // Fiche détaillée d'un garage
    Route::get('/details/{garage}', [WebSiteController::class, 'show'])->name('details');

    // Inscription & Connexion
    Route::get('/inscription', [RegisteredUserController::class, 'create'])->name('inscription');
    Route::post('/inscription', [RegisteredUserController::class, 'store'])->name('inscription.store');

    // Espace Authentifié
    Route::middleware('auth')->group(function () {

        Route::get('/bienvenue', [RegisteredUserController::class, 'welcome'])->name('bienvenue');

        // Création & suivi du garage par le client/garagiste
        Route::get('/create', [GarageController::class, 'create'])->name('create');
        Route::post('/create', [GarageController::class, 'store'])->name('create.store');
        Route::get('/create/{garage}/succes', [GarageController::class, 'success'])->name('create.success');

    });

});
