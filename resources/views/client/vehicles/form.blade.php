@extends('client.layout')

@section('title', $vehicle->exists ? 'Modifier le véhicule' : 'Ajouter un véhicule')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
    <form action="{{ $vehicle->exists ? route('client.vehicles.update', $vehicle) : route('client.vehicles.store') }}"
          method="POST" class="space-y-5">
        @csrf
        @if ($vehicle->exists) @method('PUT') @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Marque</label>
                <input type="text" name="marque" value="{{ old('marque', $vehicle->marque) }}" required
                       class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Modèle</label>
                <input type="text" name="modele" value="{{ old('modele', $vehicle->modele) }}" required
                       class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Année</label>
                <input type="number" name="annee" value="{{ old('annee', $vehicle->annee) }}"
                       class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kilométrage</label>
                <input type="number" name="kilometrage" value="{{ old('kilometrage', $vehicle->kilometrage) }}"
                       class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Plaque d'immatriculation</label>
            <input type="text" name="plaque_immatriculation" value="{{ old('plaque_immatriculation', $vehicle->plaque_immatriculation) }}" required
                   class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('client.vehicles.index') }}" class="px-4 py-2 text-sm text-slate-600 hover:underline">Annuler</a>
            <button type="submit" class="bg-primary text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-primary-dark">
                {{ $vehicle->exists ? 'Enregistrer' : 'Ajouter' }}
            </button>
        </div>
    </form>
</div>
@endsection
