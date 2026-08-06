@extends('client.layout')

@section('title', 'Mes véhicules')

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('client.vehicles.create') }}"
       class="bg-primary text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-primary-dark">
        + Ajouter un véhicule
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
            <tr>
                <th class="text-left px-5 py-3">Véhicule</th>
                <th class="text-left px-5 py-3">Année</th>
                <th class="text-left px-5 py-3">Plaque</th>
                <th class="text-left px-5 py-3">Kilométrage</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($vehicles as $vehicle)
                <tr>
                    <td class="px-5 py-3 font-medium text-slate-800">{{ $vehicle->marque }} {{ $vehicle->modele }}</td>
                    <td class="px-5 py-3 text-slate-600">{{ $vehicle->annee ?? '—' }}</td>
                    <td class="px-5 py-3 text-slate-600">{{ $vehicle->plaque_immatriculation }}</td>
                    <td class="px-5 py-3 text-slate-600">{{ number_format($vehicle->kilometrage) }} km</td>
                    <td class="px-5 py-3 text-right space-x-3">
                        <a href="{{ route('client.vehicles.edit', $vehicle) }}" class="text-primary hover:underline">Modifier</a>
                        <form action="{{ route('client.vehicles.destroy', $vehicle) }}" method="POST" class="inline"
                              onsubmit="return confirm('Supprimer ce véhicule ?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-accent hover:underline">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-slate-500">
                        Aucun véhicule enregistré. <a href="{{ route('client.vehicles.create') }}" class="text-primary hover:underline">Ajoutez-en un</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
