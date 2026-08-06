@extends('client.layout')

@section('title', 'Détail de l\'intervention')

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 space-y-6">

    <div class="flex items-start justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">{{ $intervention->vehicle?->label ?? 'Véhicule non renseigné' }}</h2>
            <p class="text-sm text-slate-500">{{ $intervention->type_intervention }}</p>
        </div>
        <span class="text-xs px-2 py-1 rounded-full font-medium bg-primary/10 text-primary">
            {{ $intervention->statut }}
        </span>
    </div>

    @if ($intervention->interventionOrigine)
        <p class="text-sm text-slate-500">
            ↳ Fait suite à l'intervention
            <a href="{{ route('client.interventions.show', $intervention->interventionOrigine) }}" class="text-primary hover:underline">
                #{{ $intervention->interventionOrigine->id }}
            </a>
        </p>
    @endif

    @if ($intervention->travaux_effectues)
        <div>
            <dt class="text-slate-400 text-sm mb-1">Travaux effectués</dt>
            <dd class="text-slate-700 text-sm bg-slate-50 rounded-lg p-3">{{ $intervention->travaux_effectues }}</dd>
        </div>
    @endif

    @if ($intervention->observations_techniques)
        <div>
            <dt class="text-slate-400 text-sm mb-1">Observations techniques</dt>
            <dd class="text-slate-700 text-sm bg-slate-50 rounded-lg p-3">{{ $intervention->observations_techniques }}</dd>
        </div>
    @endif

    @if ($intervention->details->isNotEmpty())
        <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="text-left px-4 py-2">Pièce utilisée</th>
                        <th class="text-right px-4 py-2">Qté</th>
                        <th class="text-right px-4 py-2">Prix unitaire</th>
                        <th class="text-center px-4 py-2">Garantie</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($intervention->details as $ligne)
                        <tr>
                            <td class="px-4 py-2">{{ $ligne->piece?->nom ?? '—' }}</td>
                            <td class="px-4 py-2 text-right">{{ $ligne->quantite_utilisee }}</td>
                            <td class="px-4 py-2 text-right">{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FBu</td>
                            <td class="px-4 py-2 text-center">{{ $ligne->couverte_par_garantie ? '✅' : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($intervention->garantie)
        <div class="bg-violet-50 border border-violet-200 rounded-lg p-4 text-sm">
            <p class="font-medium text-violet-800">Garantie {{ str_replace('_', ' ', $intervention->garantie->type_couverture) }}</p>
            <p class="text-violet-700">
                Valable jusqu'au {{ $intervention->garantie->date_expiration?->translatedFormat('d M Y') ?? '—' }}
                @if ($intervention->garantie->isValide())
                    <span class="ml-1 text-emerald-600 font-medium">(active)</span>
                @else
                    <span class="ml-1 text-red-600 font-medium">(expirée)</span>
                @endif
            </p>
            @if ($intervention->statut === 'TERMINEE' && $intervention->garantie->isValide())
                <a href="{{ route('client.garanties.create') }}" class="inline-block mt-2 text-sm text-primary hover:underline">
                    Signaler un problème sous garantie →
                </a>
            @endif
        </div>
    @endif

    @if ($intervention->facture)
        <a href="{{ route('client.factures.show', $intervention->facture) }}"
           class="inline-block text-sm text-primary hover:underline">
            Voir la facture associée (#{{ $intervention->facture->id }}) →
        </a>
    @endif

    <a href="{{ route('client.interventions.index') }}" class="block text-sm text-slate-500 hover:underline pt-2 border-t border-slate-100">← Retour</a>
</div>
@endsection
