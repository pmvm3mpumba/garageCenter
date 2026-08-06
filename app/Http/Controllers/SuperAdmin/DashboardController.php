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
        $hasGarages = Schema::hasTable('garages');
        $hasDeposits = Schema::hasTable('deposit_requests');
        $hasWallets = Schema::hasTable('wallets');

        $totalGarages = $hasGarages ? Garage::count() : 0;
        $garagesActifs = $hasGarages ? Garage::where('statut', 'ACTIF')->count() : 0;
        $garagesEnAttente = $hasGarages ? Garage::whereIn('statut', ['DESACTIVE', 'SUSPENDU', 'EN_ATTENTE'])->count() : 0;
        $depotsEnAttente = $hasDeposits ? DepositRequest::where('status', 'PENDING')->count() : 0;
        $revenue = $hasWallets ? (float) (Wallet::where('code', 'REVENUE')->value('balance') ?? 0) : 0;
        $revenueDeposits = $hasDeposits ? (float) DepositRequest::where('status', 'PENDING')->sum('amount') : 0;

        $stats = [
            'total_garages' => $totalGarages,
            'garages_actifs' => $garagesActifs,
            'garages_en_attente' => $garagesEnAttente,
            'depots_en_attente' => $depotsEnAttente,
            'revenue' => $revenue,
            'revenue_deposits' => $revenueDeposits,
            'activation_rate' => $totalGarages > 0 ? round(($garagesActifs / $totalGarages) * 100, 1) : 0,
            'pending_rate' => $totalGarages > 0 ? round(($garagesEnAttente / $totalGarages) * 100, 1) : 0,
            'growth_rate' => $totalGarages > 0 ? round((($garagesActifs + 1) / max($totalGarages, 1)) * 100, 1) : 0,
        ];

        return view('super_admin.dashboard', compact('stats'));
    }
}
