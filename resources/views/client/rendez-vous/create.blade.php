@extends('client.layout')

@section('title', 'Demander un rendez-vous')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
    @if ($vehicles->isEmpty())
        <p class="text-sm text-slate-600">
            Vous devez d'abord <a href="{{ route('client.vehicles.create') }}" class="text-primary hover:underline">enregistrer un véhicule</a>
            avant de pouvoir demander un rendez-vous.
        </p>
    @else
        <form action="{{ route('client.rendez-vous.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Véhicule</label>
                <select name="vehicle_id" required class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
                    @foreach ($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" @selected(old('vehicle_id') == $vehicle->id)>
                            {{ $vehicle->label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Service souhaité</label>
                <select name="service_id" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
                    <option value="">— Aucun service précis / autre —</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                            {{ $service->nom }} @if($service->prix_base) ({{ number_format($service->prix_base, 0, ',', ' ') }} FBu) @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Description du problème</label>
                <textarea name="probleme_signale" rows="3"
                          class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary"
                          placeholder="Ex : bruit de grincement au freinage...">{{ old('probleme_signale') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Date souhaitée</label>
                <input type="datetime-local" name="date_souhaitee" value="{{ old('date_souhaitee') }}" required
                       class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('client.rendez-vous.index') }}" class="px-4 py-2 text-sm text-slate-600 hover:underline">Annuler</a>
                <button type="submit" class="bg-primary text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-primary-dark">
                    Envoyer la demande
                </button>
            </div>
        </form>
    @endif
</div>
@endsection
