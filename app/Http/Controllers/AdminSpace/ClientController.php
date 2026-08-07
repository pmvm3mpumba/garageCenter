<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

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

    public function show(Request $request, User $client)
    {
        $garage = $request->attributes->get('garage');
        
        // Sécurité : s'assurer que ce client appartient bien au garage connecté
        abort_unless($garage->users()->where('users.id', $client->id)->wherePivot('role', 'CLIENT')->exists(), 403);

        $vehicules = $client->vehicules()->latest()->get();

        return view('admin.clients.show', compact('client', 'vehicules'));
    }
}