<?php

use App\Models\GarageUser;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::prefix('dev')->name('dev.')->group(function () {

    Route::get('/login', function () {
        $users = User::query()->with('garageUsers')->orderBy('nom')->get();

        return response()->view('dev.login', ['users' => $users]);
    })->name('login');

    Route::get('/login/{user}', function (User $user) {
        Auth::login($user);
        request()->session()->regenerate();

        if ($user->is_superuser) {
            session(['user_role' => 'SUPER_ADMIN', 'active_garage_id' => null]);

            return redirect()->route('super_admin.dashboard');
        }

        $garageAdmin = GarageUser::where('user_id', $user->id)->where('role', 'ADMIN')->first();

        if ($garageAdmin) {
            session(['user_role' => 'GARAGE_ADMIN', 'active_garage_id' => $garageAdmin->garage_id]);

            $adminRoute = collect(['admin.dashboard', 'garage_admin.dashboard'])
                ->first(fn ($name) => Route::has($name));

            return redirect()->to($adminRoute ? route($adminRoute) : '/');
        }

        session(['user_role' => 'CLIENT', 'active_garage_id' => null]);

        return redirect()->route('client.dashboard');
    })->name('login.as');

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('dev.login');
    })->name('logout');
});
