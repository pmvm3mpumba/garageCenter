<?php

namespace App\Http\Controllers\AdminSpace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RendezVous;

class RendezVousController extends Controller
{
    public function index(Request $request)
    {
        $garage = $request->attributes->get('garage');

        $rendezVous = RendezVous::where('garage_id', $garage->id)
            ->with(['client', 'vehicule', 'service'])
            ->latest()
            ->paginate(10);

        return view('admin.rendez-vous.index', compact('rendezVous'));
    }
}