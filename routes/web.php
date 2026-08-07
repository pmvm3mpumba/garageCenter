<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebSiteSpace\WebSiteController;
require __DIR__.'/admin/routes-admin.php';

require __DIR__.'/client/routes_clients.php';

require __DIR__.'/super_admin/routes_super_user.php';

require __DIR__.'/website/route_website.php';
require __DIR__.'/dev.php';

Route::get('/', [WebSiteController::class, 'index'])->name('index');



// Dans tes imports en haut de web.php
use App\Http\Controllers\AdminSpace\ClientController;
use App\Http\Controllers\AdminSpace\RendezVousController;

// ... à l'intérieur de ton groupe admin ...

        // ================= RENDEZ-VOUS =================
        Route::get('rendez-vous', [RendezVousController::class, 'index'])->name('rendez-vous.index');
        Route::get('rendez-vous/{rendez_vous}', $placeholder('Détail rendez-vous'))->name('rendez-vous.show');

        // ... (Diagnostics, Devis, Interventions restent en placeholder pour le moment) ...

        // ================= CLIENTS & VEHICULES =================
        Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
        Route::get('vehicules', $placeholder('Véhicules'))->name('vehicules.index');