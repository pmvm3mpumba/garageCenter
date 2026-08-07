<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;

class VehiculeController extends Controller
{
    public function index(Request $request)
    {
        $garage = $request->attributes->get('garage');
        
        // Récupérer les IDs des clients de CE garage
        $clientIds = $garage->users()->wherePivot('role', 'CLIENT')->pluck('users.id');
        
        // Récupérer les véhicules de ces clients
        $vehicules = Vehicle::whereIn('user_id', $clientIds)
            ->with('client')
            ->latest()
            ->paginate(10);

        return view('admin.vehicules.index', compact('vehicules'));
    }
}