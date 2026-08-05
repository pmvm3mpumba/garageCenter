<?php

use Illuminate\Support\Facades\Route;

Route::prefix('garage')->group(function () {
    Route::get('/teste', function () {
        return view('website.teste');
    })->name('testex');
});
