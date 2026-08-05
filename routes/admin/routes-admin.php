<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::view('/invoices', 'welcome')->name('billing.invoices.index');
    Route::view('/invoices/{id}', 'welcome')->name('billing.invoices.show');
});