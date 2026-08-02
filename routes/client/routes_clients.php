<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminSpace\InvoiceController;


Route::prefix('client')->group(function () {

    Route::get('/invoices', [InvoiceController::class, 'index'])
        ->name('billing.invoices.index');

    Route::get('/invoices/{id}', [InvoiceController::class, 'show'])
        ->name('billing.invoices.show');

});