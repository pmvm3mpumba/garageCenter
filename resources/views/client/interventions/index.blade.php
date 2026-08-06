@extends('client.layout')

@section('title', 'Mes interventions')

@php
    $badge = [
        'PLANIFIEE' => 'bg-sky-100 text-sky-700',
        'EN_COURS' => 'bg-amber-100 text-amber-700',
        'TERMINEE' => 'bg-emerald-100 text-emerald-700',
        'ANNULEE' => 'bg-slate-200 text-slate-600',
    ];
@endphp

@section('content')
<div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
    @forelse ($interventions as $intervention)
        <a href="{{ route('client.interventions.show', $intervention) }}" class="flex items-center justify-between px-5 py-4 hover:bg-slate-50">
            <div>
                <p class="font-medium text-slate-800">
                    {{ $intervention->vehicle?->label ?? 'Véhicule non renseigné' }}
                    <span class="text-xs text-slate-400 ml-2">{{ $intervention->type_intervention }}</span>
                </p>
                <p class="text-sm text-slate-500">
                    {{ $intervention->travaux_effectues ?? 'Détails non renseignés' }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                @if ($intervention->garantie)
                    <span class="text-xs px-2 py-1 rounded-full bg-violet-100 text-violet-700">Sous garantie</span>
                @endif
                <span class="text-xs px-2 py-1 rounded-full font-medium {{ $badge[$intervention->statut] ?? 'bg-slate-100 text-slate-600' }}">
                    {{ $intervention->statut }}
                </span>
            </div>
        </a>
    @empty
        <p class="px-5 py-8 text-center text-slate-500 text-sm">Aucune intervention enregistrée pour le moment.</p>
    @endforelse
</div>
@endsection
