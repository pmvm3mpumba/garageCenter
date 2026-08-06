@extends('client.layout')

@section('title', 'Réclamation de garantie #'.$reclamation->id)

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 space-y-5">

    <div class="flex items-start justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">
                {{ $reclamation->interventionOrigine->vehicle?->label ?? 'Véhicule non renseigné' }}
            </h2>
            <p class="text-sm text-slate-500">
                Intervention d'origine :
                <a href="{{ route('client.interventions.show', $reclamation->interventionOrigine) }}" class="text-primary hover:underline">
                    #{{ $reclamation->interventionOrigine->id }}
                </a>
            </p>
        </div>
        <span class="text-xs px-2 py-1 rounded-full font-medium bg-primary/10 text-primary">
            {{ str_replace('_', ' ', $reclamation->decision) }}
        </span>
    </div>

    <div>
        <dt class="text-slate-400 text-sm mb-1">Motif</dt>
        <dd class="text-slate-700 text-sm bg-slate-50 rounded-lg p-3">{{ $reclamation->motif }}</dd>
    </div>

    @if ($reclamation->motif_refus)
        <div>
            <dt class="text-slate-400 text-sm mb-1">Motif du refus (garage)</dt>
            <dd class="text-red-700 text-sm bg-red-50 rounded-lg p-3">{{ $reclamation->motif_refus }}</dd>
        </div>
    @endif

    @if ($reclamation->interventionResultante)
        <a href="{{ route('client.interventions.show', $reclamation->interventionResultante) }}"
           class="inline-block text-sm text-primary hover:underline">
            Voir l'intervention de reprise (#{{ $reclamation->interventionResultante->id }}) →
        </a>
    @endif

    <a href="{{ route('client.garanties.index') }}" class="block text-sm text-slate-500 hover:underline pt-2 border-t border-slate-100">← Retour</a>
</div>
@endsection
