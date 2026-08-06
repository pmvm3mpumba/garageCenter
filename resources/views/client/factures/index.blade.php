@extends('client.layout')

@section('title', 'Mes factures')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
    @forelse ($factures as $facture)
        <a href="{{ route('client.factures.show', $facture) }}" class="flex items-center justify-between px-5 py-4 hover:bg-slate-50">
            <div>
                <p class="font-medium text-slate-800">Facture #{{ $facture->id }}</p>
                <p class="text-sm text-slate-500">
                    {{ $facture->date_emission?->translatedFormat('d M Y') }}
                    @if ($facture->intervention?->vehicle)
                        · {{ $facture->intervention->vehicle->label }}
                    @endif
                </p>
            </div>
            <div class="text-right">
                <p class="font-semibold text-slate-800">{{ number_format($facture->montant_total, 0, ',', ' ') }} FBu</p>
                <span class="text-xs px-2 py-1 rounded-full font-medium {{ $facture->statut ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                    {{ $facture->statut ? 'Payée' : 'Non payée' }}
                </span>
            </div>
        </a>
    @empty
        <p class="px-5 py-8 text-center text-slate-500 text-sm">Aucune facture pour le moment.</p>
    @endforelse
</div>
@endsection
