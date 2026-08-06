@extends('client.layout')

@section('title', 'Déposer une réclamation de garantie')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
    @if ($interventionsEligibles->isEmpty())
        <p class="text-sm text-slate-600">
            Aucune de vos interventions terminées n'est actuellement couverte par une garantie valide.
        </p>
        <a href="{{ route('client.interventions.index') }}" class="inline-block mt-3 text-sm text-primary hover:underline">
            Voir mes interventions →
        </a>
    @else
        <form action="{{ route('client.garanties.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Intervention concernée</label>
                <select name="intervention_origine_id" required class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
                    @foreach ($interventionsEligibles as $intervention)
                        <option value="{{ $intervention->id }}" @selected(old('intervention_origine_id') == $intervention->id)>
                            #{{ $intervention->id }} — {{ $intervention->vehicle?->label }}
                            (garantie jusqu'au {{ $intervention->garantie->date_expiration?->translatedFormat('d M Y') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Motif de la réclamation</label>
                <textarea name="motif" rows="4" required
                          class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary"
                          placeholder="Décrivez le problème rencontré depuis la précédente intervention...">{{ old('motif') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('client.garanties.index') }}" class="px-4 py-2 text-sm text-slate-600 hover:underline">Annuler</a>
                <button type="submit" class="bg-primary text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-primary-dark">
                    Envoyer la réclamation
                </button>
            </div>
        </form>
    @endif
</div>
@endsection
