<?php

use App\Http\Controllers\AdminSpace\DashboardController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

});
