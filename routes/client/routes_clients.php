<?php

use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\DevisController;
use App\Http\Controllers\Client\FactureController;
use App\Http\Controllers\Client\GarageController;
use App\Http\Controllers\Client\InterventionController;
use App\Http\Controllers\Client\NotificationController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Client\ReclamationGarantieController;
use App\Http\Controllers\Client\RendezVousController;
use App\Http\Controllers\Client\VehicleController;
use App\Http\Controllers\Client\WalletController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::view('/client/invoices', 'welcome')->name('billing.invoices.index');
Route::view('/client/invoices/{id}', 'welcome')->name('billing.invoices.show');

Route::prefix('client')
    ->name('client.')
    ->middleware(['auth', 'client'])
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/commande', fn () => redirect()->route('client.dashboard'))->name('commande');

        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

        Route::get('/garages', [GarageController::class, 'index'])->name('garages.index');
        Route::post('/garages/{garageUser}/selectionner', [GarageController::class, 'select'])->name('garages.select');

        Route::get('/portefeuille', [WalletController::class, 'index'])->name('wallet.index');
        Route::get('/portefeuille/recharger', [WalletController::class, 'create'])->name('wallet.create');
        Route::post('/portefeuille/recharger', [WalletController::class, 'store'])->name('wallet.store');

        Route::resource('vehicles', VehicleController::class)->except(['show']);

        Route::get('/rendez-vous', [RendezVousController::class, 'index'])->name('rendez-vous.index');
        Route::get('/rendez-vous/create', [RendezVousController::class, 'create'])->name('rendez-vous.create');
        Route::post('/rendez-vous', [RendezVousController::class, 'store'])->name('rendez-vous.store');
        Route::get('/rendez-vous/{rendezVous}', [RendezVousController::class, 'show'])->name('rendez-vous.show');
        Route::delete('/rendez-vous/{rendezVous}', [RendezVousController::class, 'cancel'])->name('rendez-vous.cancel');

        Route::get('/devis', [DevisController::class, 'index'])->name('devis.index');
        Route::get('/devis/{devi}', [DevisController::class, 'show'])->name('devis.show');
        Route::post('/devis/{devi}/accepter', [DevisController::class, 'accept'])->name('devis.accept');
        Route::post('/devis/{devi}/refuser', [DevisController::class, 'refuse'])->name('devis.refuse');
        Route::post('/devis/{devi}/modification', [DevisController::class, 'requestModification'])->name('devis.request-modification');

        Route::get('/interventions', [InterventionController::class, 'index'])->name('interventions.index');
        Route::get('/interventions/{intervention}', [InterventionController::class, 'show'])->name('interventions.show');

        Route::get('/garanties', [ReclamationGarantieController::class, 'index'])->name('garanties.index');
        Route::get('/garanties/create', [ReclamationGarantieController::class, 'create'])->name('garanties.create');
        Route::post('/garanties', [ReclamationGarantieController::class, 'store'])->name('garanties.store');
        Route::get('/garanties/{reclamation}', [ReclamationGarantieController::class, 'show'])->name('garanties.show');

        Route::get('/factures', [FactureController::class, 'index'])->name('factures.index');
        Route::get('/factures/{facture}', [FactureController::class, 'show'])->name('factures.show');
        Route::post('/factures/{facture}/payer', [FactureController::class, 'pay'])->name('factures.pay');

        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/lu', [NotificationController::class, 'markRead'])->name('notifications.mark-read');
        Route::post('/notifications/tout-lu', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
