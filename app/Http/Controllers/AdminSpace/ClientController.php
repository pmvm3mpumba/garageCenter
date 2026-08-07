<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Garage;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $garage = $request->attributes->get('garage');
        
        // Récupère les utilisateurs ayant le rôle CLIENT dans CE garage
        $clients = $garage->users()
            ->wherePivot('role', 'CLIENT')
            ->withCount('vehicules')
            ->latest()
            ->paginate(10);

        return view('admin.clients.index', compact('clients'));
    }
}