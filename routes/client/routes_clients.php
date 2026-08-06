<?php

use Illuminate\Support\Facades\Route;

Route::prefix('client')->group(function () {
    Route::view('/invoices', 'welcome')->name('billing.invoices.index');
    Route::view('/invoices/{id}', 'welcome')->name('billing.invoices.show');

    Route::get('/commande', function () {
        return view('client.commande');
    })->name('client.commande');
});