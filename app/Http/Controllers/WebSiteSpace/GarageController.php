<?php

namespace App\Http\Controllers\WebSiteSpace;

use App\Http\Controllers\Controller;
use App\Http\Requests\WebSiteSpace\StoreGarageRequest;
use App\Models\Garage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GarageController extends Controller
{
    /**
     * Affiche le formulaire de création de garage.
     * Protégé par le middleware auth (voir routes/web.php).
     */
    public function create(): View
    {
        return view('website.create_garage');
    }

    /**
     * Enregistre le garage, le lie à l'utilisateur connecté en tant qu'ADMIN,
     * puis redirige vers l'écran "en attente d'activation".
     */
    public function store(StoreGarageRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_couverture')) {
            $data['image_couverture'] = $request->file('image_couverture')
                ->store('garages/covers', 'public');
        }

        // Le statut par défaut (DESACTIVE) et date_activation (null) viennent de la migration.
        $garage = Garage::create($data);

        $garage->users()->attach(Auth::id(), [
            'role' => 'ADMIN',
            'joined_at' => now(),
        ]);

        return redirect()->route('garage.create.success', $garage);
    }

    /**
     * Écran de confirmation affiché juste après la création du garage.
     */
    public function success(Garage $garage): View
    {
        // Seul un admin de CE garage peut voir cet écran.
        abort_unless(
            $garage->admins()->whereKey(Auth::id())->exists(),
            403
        );

        return view('website.garage_pending', ['garage' => $garage]);
    }
}