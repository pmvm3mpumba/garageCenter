<?php


// Route::prefix('garage')->group(function () { 

//     // index
//     Route::get('/index', function () {
//         return view('website.index');
//     })->name('testex');

//     // Login
//     Route::get('/login', function () {
//         return view('website.login');
//     })->name('testex');

//     // details
//     Route::get('/details', function () {
//         return view('website.garage_details');
//     })->name('testex');

//     // inscription
//     Route::get('/inscription', function () {
//         return view('website.inscription');
//     })->name('testex');

//     // create_garage
//     Route::get('/create', function () {
//         return view('website.create_garage');
//     })->name('testex');

// });


use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\WebSiteSpace\GarageController;
use Illuminate\Support\Facades\Route;

Route::prefix('garage')->name('garage.')->group(function () {

    // Accueil / annuaire des garages
    Route::get('/index', function () {
        return view('website.index');
    })->name('index');

    // Connexion (à dynamiser à l'étape suivante)
    Route::get('/login', function () {
        return view('website.login');
    })->name('login');

    // Fiche détaillée d'un garage
    Route::get('/details', function () {
        return view('website.garage_details');
    })->name('details');

    // Création de compte : GET affiche le formulaire, POST le traite
    Route::get('/inscription', [RegisteredUserController::class, 'create'])->name('inscription');
    Route::post('/inscription', [RegisteredUserController::class, 'store'])->name('inscription.store');

    // Tout ce qui suit nécessite d'être connecté
    Route::middleware('auth')->group(function () {

        // Écran de suggestion affiché juste après l'inscription
        Route::get('/bienvenue', [RegisteredUserController::class, 'welcome'])->name('bienvenue');

        // Création de garage : GET affiche le formulaire, POST le traite
        Route::get('/create', [GarageController::class, 'create'])->name('create');
        Route::post('/create', [GarageController::class, 'store'])->name('create.store');

        // Écran "en attente d'activation" après la création
        Route::get('/create/{garage}/succes', [GarageController::class, 'success'])->name('create.success');

    });

});


