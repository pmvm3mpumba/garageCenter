<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebSiteSpace\WebSiteController;
require __DIR__.'/admin/routes-admin.php';

require __DIR__.'/client/routes_clients.php';

require __DIR__.'/super_admin/routes_super_user.php';

require __DIR__.'/website/route_website.php';
require __DIR__.'/dev.php';

Route::get('/', [WebSiteController::class, 'index'])->name('index');



