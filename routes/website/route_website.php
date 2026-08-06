<?php 
 
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\WebSiteSpace\GarageController;
use App\Http\Controllers\WebSiteSpace\WebSiteController;
use Illuminate\Support\Facades\Route;

Route::prefix('garage')->name('garage.')->group(function () {
    Route::get('/index', [WebSiteController::class, 'index'])->name('index');
    Route::get('/teste', function () {
        return view('website.teste');
    })->name('testex');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/details/{garage}', [WebSiteController::class, 'show'])->name('details');

    Route::get('/inscription', [RegisteredUserController::class, 'create'])->name('inscription');
    Route::post('/inscription', [RegisteredUserController::class, 'store'])->name('inscription.store');

    Route::middleware('auth')->group(function () {
        Route::get('/bienvenue', [RegisteredUserController::class, 'welcome'])->name('bienvenue');
        Route::get('/create', [GarageController::class, 'create'])->name('create');
        Route::post('/create', [GarageController::class, 'store'])->name('create.store');
        Route::get('/create/{garage}/succes', [GarageController::class, 'success'])->name('create.success');
    });
});
