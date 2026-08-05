<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\DepositRequest;
use App\Models\Garage;
use App\Models\Wallet;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_garages' => Schema::hasTable('garages') ? Garage::count() : 0,
            'garages_actifs' => Schema::hasTable('garages') ? Garage::where('statut', 'ACTIF')->count() : 0,
            'garages_en_attente' => Schema::hasTable('garages') ? Garage::whereIn('statut', ['DESACTIVE', 'SUSPENDU'])->count() : 0,
            'depots_en_attente' => Schema::hasTable('deposit_requests') ? DepositRequest::where('status', 'PENDING')->count() : 0,
            'revenue' => Schema::hasTable('wallets') ? Wallet::where('code', 'REVENUE')->value('balance') ?? 0 : 0,
        ];

        return view('super_admin.dashboard', compact('stats'));
    }
}
