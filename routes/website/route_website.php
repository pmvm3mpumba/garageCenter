<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminSpace\InvoiceController;


Route::prefix('garage')->group(function () { 
    Route::get('/teste', function () {
        return view('website.teste');
    })->name('testex');
});
