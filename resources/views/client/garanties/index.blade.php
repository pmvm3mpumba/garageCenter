@extends('client.layout')

@section('title', 'Mes réclamations de garantie')

@php
    $badge = [
        'en_attente' => 'bg-amber-100 text-amber-700',
        'acceptee' => 'bg-emerald-100 text-emerald-700',
        'refusee' => 'bg-red-100 text-red-700',
    ];
@endphp

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('client.garanties.create') }}"
       class="bg-primary text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-primary-dark">
        + Déposer une réclamation
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
    @forelse ($reclamations as $reclamation)
        <a href="{{ route('client.garanties.show', $reclamation) }}" class="flex items-center justify-between px-5 py-4 hover:bg-slate-50">
            <div>
                <p class="font-medium text-slate-800">
                    {{ $reclamation->interventionOrigine->vehicle?->label ?? 'Véhicule non renseigné' }}
                </p>
                <p class="text-sm text-slate-500 line-clamp-1">{{ $reclamation->motif }}</p>
            </div>
            <span class="text-xs px-2 py-1 rounded-full font-medium {{ $badge[$reclamation->decision] ?? 'bg-slate-100 text-slate-600' }}">
                {{ str_replace('_', ' ', $reclamation->decision) }}
            </span>
        </a>
    @empty
        <p class="px-5 py-8 text-center text-slate-500 text-sm">
            Aucune réclamation de garantie. <a href="{{ route('client.garanties.create') }}" class="text-primary hover:underline">En déposer une</a>.
        </p>
    @endforelse
</div>
@endsection
