<?php

// public function boot(): void
// {
//     RateLimiter::for('api', function (Request $request) {
//         return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
//     });

//     $this->routes(function () {
//         Route::middleware('api')
//             ->prefix('api')
//             ->group(base_path('routes/api.php'));

//         // Tes routes web classiques (landing page, etc.)
//         Route::middleware('web')
//             ->group(base_path('routes/web.php'));

//         // === NOUVEAU : Tes routes admin ===
//         Route::middleware('web') // On garde le middleware web !
//             ->group(base_path('routes/admin.php'));
//     });
//}