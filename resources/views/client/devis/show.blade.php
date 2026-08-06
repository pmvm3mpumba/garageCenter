@extends('client.layout')

@section('title', 'Devis #'.$devis->id)

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 space-y-6">

    <div class="flex items-start justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">{{ $devis->vehicle->label }}</h2>
            @if ($devis->diagnostic)
                <p class="text-sm text-slate-500 mt-1">Constat : {{ $devis->diagnostic->constat }}</p>
            @endif
        </div>
        <span class="text-xs px-2 py-1 rounded-full font-medium bg-primary/10 text-primary">
            {{ str_replace('_', ' ', $devis->statut) }}
        </span>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                <tr>
                    <th class="text-left px-4 py-2">Pièce</th>
                    <th class="text-right px-4 py-2">Qté</th>
                    <th class="text-right px-4 py-2">Prix unitaire estimé</th>
                    <th class="text-right px-4 py-2">Sous-total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($devis->details as $ligne)
                    <tr>
                        <td class="px-4 py-2">{{ $ligne->piece?->nom ?? '—' }}</td>
                        <td class="px-4 py-2 text-right">{{ $ligne->quantite }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($ligne->prix_unitaire_estime, 0, ',', ' ') }} FBu</td>
                        <td class="px-4 py-2 text-right">{{ number_format($ligne->montant_ligne, 0, ',', ' ') }} FBu</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <dl class="text-sm space-y-1">
        <div class="flex justify-between">
            <dt class="text-slate-500">Main d'œuvre estimée</dt>
            <dd class="text-slate-700">{{ number_format($devis->main_oeuvre_estimee, 0, ',', ' ') }} FBu</dd>
        </div>
        <div class="flex justify-between font-semibold text-base pt-2 border-t border-slate-100">
            <dt>Total estimé</dt>
            <dd>{{ number_format($devis->montant_total_estime, 0, ',', ' ') }} FBu</dd>
        </div>
    </dl>

    @if ($devis->isRespondable())
        <div class="pt-4 border-t border-slate-100 space-y-4">
            <div class="flex gap-3">
                <form action="{{ route('client.devis.accept', $devis) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-emerald-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-emerald-700">
                        Accepter le devis
                    </button>
                </form>
                <form action="{{ route('client.devis.refuse', $devis) }}" method="POST"
                      onsubmit="return confirm('Refuser ce devis ?');">
                    @csrf
                    <button type="submit" class="bg-white border border-red-200 text-accent text-sm font-medium px-4 py-2 rounded-lg hover:bg-red-50">
                        Refuser
                    </button>
                </form>
            </div>

            <form action="{{ route('client.devis.request-modification', $devis) }}" method="POST" class="space-y-2">
                @csrf
                <label class="block text-sm font-medium text-slate-700">Demander une modification</label>
                <textarea name="commentaire" rows="2" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary"
                          placeholder="Précisez ce que vous souhaitez modifier..."></textarea>
                <button type="submit" class="text-sm text-sky-700 font-medium hover:underline">Envoyer la demande de modification</button>
            </form>
        </div>
    @endif

    <a href="{{ route('client.devis.index') }}" class="inline-block text-sm text-slate-500 hover:underline">← Retour</a>
</div>
@endsection
