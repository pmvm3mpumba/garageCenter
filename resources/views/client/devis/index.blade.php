@extends('client.layout')

@section('title', 'Mes devis')

@php
    $badge = [
        'EN_ATTENTE' => 'bg-amber-100 text-amber-700',
        'ACCEPTE' => 'bg-emerald-100 text-emerald-700',
        'REFUSE' => 'bg-red-100 text-red-700',
        'MODIFICATION_DEMANDEE' => 'bg-sky-100 text-sky-700',
    ];
@endphp

@section('content')
<div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
    @forelse ($devis as $devi)
        <a href="{{ route('client.devis.show', $devi) }}" class="flex items-center justify-between px-5 py-4 hover:bg-slate-50">
            <div>
                <p class="font-medium text-slate-800">Devis #{{ $devi->id }} — {{ $devi->vehicle->label }}</p>
                <p class="text-sm text-slate-500">
                    Montant estimé : {{ number_format($devi->montant_total_estime, 0, ',', ' ') }} FBu
                </p>
            </div>
            <span class="text-xs px-2 py-1 rounded-full font-medium {{ $badge[$devi->statut] ?? 'bg-slate-100 text-slate-600' }}">
                {{ str_replace('_', ' ', $devi->statut) }}
            </span>
        </a>
    @empty
        <p class="px-5 py-8 text-center text-slate-500 text-sm">Aucun devis pour le moment.</p>
    @endforelse
</div>
@endsection
