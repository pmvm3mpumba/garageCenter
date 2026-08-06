@extends('client.layout')

@section('title', 'Mes rendez-vous')

@php
    $badge = [
        'EN_ATTENTE' => 'bg-amber-100 text-amber-700',
        'ACCEPTE' => 'bg-emerald-100 text-emerald-700',
        'REFUSE' => 'bg-red-100 text-red-700',
        'REPORTE' => 'bg-slate-200 text-slate-600',
    ];
@endphp

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('client.rendez-vous.create') }}"
       class="bg-primary text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-primary-dark">
        + Demander un rendez-vous
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
    @forelse ($rendezVous as $rdv)
        <a href="{{ route('client.rendez-vous.show', $rdv) }}" class="flex items-center justify-between px-5 py-4 hover:bg-slate-50">
            <div>
                <p class="font-medium text-slate-800">{{ $rdv->vehicle->label }}</p>
                <p class="text-sm text-slate-500">
                    {{ $rdv->service_souhaite ?? $rdv->service?->nom ?? 'Service non précisé' }}
                    · {{ $rdv->date_souhaitee?->translatedFormat('d M Y à H:i') }}
                </p>
            </div>
            <span class="text-xs px-2 py-1 rounded-full font-medium {{ $badge[$rdv->statut] ?? 'bg-slate-100 text-slate-600' }}">
                {{ $rdv->statut }}
            </span>
        </a>
    @empty
        <p class="px-5 py-8 text-center text-slate-500 text-sm">
            Aucune demande de rendez-vous. <a href="{{ route('client.rendez-vous.create') }}" class="text-primary hover:underline">Créez-en une</a>.
        </p>
    @endforelse
</div>
@endsection
