<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\GarageController;
use App\Http\Controllers\SuperAdmin\PlanController;
use App\Http\Controllers\SuperAdmin\DepositRequestController;

// TODO: réactiver le middleware auth + super_admin une fois l'authentification prête
Route::prefix('super-admin')->name('super_admin.')->group(function () {


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');



    Route::get('/garages', [GarageController::class, 'index'])->name('garages.index');
    Route::get('/garages/{garage}', [GarageController::class, 'show'])->name('garages.show');
    Route::patch('/garages/{garage}/activate', [GarageController::class, 'activate'])->name('garages.activate');
    Route::patch('/garages/{garage}/deactivate', [GarageController::class, 'deactivate'])->name('garages.deactivate');
    Route::patch('/garages/{garage}/suspend', [GarageController::class, 'suspendSubscription'])->name('garages.suspend');

    Route::resource('plans', PlanController::class);

    Route::get('/deposits', [DepositRequestController::class, 'index'])->name('deposits.index');
    Route::patch('/deposits/{depositRequest}/approve', [DepositRequestController::class, 'approve'])->name('deposits.approve');
    Route::patch('/deposits/{depositRequest}/reject', [DepositRequestController::class, 'reject'])->name('deposits.reject');
});