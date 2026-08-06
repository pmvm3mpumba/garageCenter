@extends('client.layout')

@section('title', 'Facture #'.$facture->id)

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 space-y-6">

    <div class="flex items-start justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Facture #{{ $facture->id }}</h2>
            <p class="text-sm text-slate-500">
                {{ $facture->date_emission?->translatedFormat('d M Y') }}
                @if ($facture->intervention?->vehicle)
                    · {{ $facture->intervention->vehicle->label }}
                @endif
            </p>
        </div>
        <span class="text-xs px-2 py-1 rounded-full font-medium {{ $facture->statut ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
            {{ $facture->statut ? 'Payée' : 'Non payée' }}
        </span>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="text-left px-4 py-2">Désignation</th>
                    <th class="text-right px-4 py-2">Qté</th>
                    <th class="text-right px-4 py-2">Prix unitaire</th>
                    <th class="text-right px-4 py-2">Montant</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($facture->details as $ligne)
                    <tr>
                        <td class="px-4 py-2">{{ $ligne->designation ?? $ligne->piece?->nom }}</td>
                        <td class="px-4 py-2 text-right">{{ $ligne->quantite ?? '—' }}</td>
                        <td class="px-4 py-2 text-right">{{ $ligne->prix_unitaire ? number_format($ligne->prix_unitaire, 0, ',', ' ').' FBu' : '—' }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($ligne->montant_ligne, 0, ',', ' ') }} FBu</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <dl class="text-sm space-y-1">
        <div class="flex justify-between">
            <dt class="text-slate-500">Pièces</dt>
            <dd class="text-slate-700">{{ number_format($facture->sous_total_pieces, 0, ',', ' ') }} FBu</dd>
        </div>
        <div class="flex justify-between">
            <dt class="text-slate-500">Main d'œuvre</dt>
            <dd class="text-slate-700">{{ number_format($facture->sous_total_main_oeuvre, 0, ',', ' ') }} FBu</dd>
        </div>
        <div class="flex justify-between">
            <dt class="text-slate-500">Taxes</dt>
            <dd class="text-slate-700">{{ number_format($facture->montant_taxes, 0, ',', ' ') }} FBu</dd>
        </div>
        <div class="flex justify-between font-semibold text-base pt-2 border-t border-slate-100">
            <dt>Total</dt>
            <dd>{{ number_format($facture->montant_total, 0, ',', ' ') }} FBu</dd>
        </div>
        @if ($resteAPayer > 0)
            <div class="flex justify-between text-accent font-medium">
                <dt>Reste à payer</dt>
                <dd>{{ number_format($resteAPayer, 0, ',', ' ') }} FBu</dd>
            </div>
        @endif
    </dl>

    @if ($resteAPayer > 0)
        <form action="{{ route('client.factures.pay', $facture) }}" method="POST"
              class="pt-4 border-t border-slate-100 flex items-end gap-3">
            @csrf
            <div class="flex-1">
                <label class="block text-sm font-medium text-slate-700 mb-1">Montant à payer</label>
                <input type="number" step="1" min="1" max="{{ $resteAPayer }}" name="montant" value="{{ $resteAPayer }}"
                       class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
            </div>
            <button type="submit" class="bg-primary text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-primary-dark">
                Payer
            </button>
        </form>
        <p class="text-xs text-slate-400">
            Astuce : vous pouvez payer un montant inférieur au reste dû pour effectuer un paiement partiel.
        </p>
    @endif

    <a href="{{ route('client.factures.index') }}" class="block text-sm text-slate-500 hover:underline">← Retour</a>
</div>
@endsection
