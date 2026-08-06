@extends('client.layout')

@section('title', 'Mes garages')

@php
    $statutBadge = [
        'ACTIF' => 'bg-emerald-100 text-emerald-700',
        'SUSPENDU' => 'bg-amber-100 text-amber-700',
        'DESACTIVE' => 'bg-slate-200 text-slate-600',
    ];
@endphp

@section('content')
<p class="text-sm text-slate-500 mb-4">
    Vous êtes enregistré comme client dans {{ $garageUsers->count() }} garage(s).
    Choisissez celui que vous souhaitez consulter : vos véhicules, rendez-vous, devis,
    interventions, garanties et factures affichés ailleurs dans l'application
    correspondent toujours au garage actif ci-dessous.
</p>

<div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
    @forelse ($garageUsers as $garageUser)
        @php $isActive = $garageUser->id === $activeGarageUserId; @endphp
        <div class="flex items-center justify-between px-5 py-4 {{ $isActive ? 'bg-primary/5' : '' }}">
            <div>
                <p class="font-medium text-slate-800 flex items-center gap-2">
                    {{ $garageUser->garage->nom }}
                    @if ($isActive)
                        <span class="text-xs px-2 py-0.5 rounded-full bg-primary text-white">Garage actif</span>
                    @endif
                </p>
                <p class="text-sm text-slate-500">{{ $garageUser->garage->adresse ?? 'Adresse non renseignée' }}</p>
                <p class="text-xs text-slate-400 mt-1">
                    Client depuis le {{ $garageUser->joined_at?->translatedFormat('d M Y') ?? '—' }}
                </p>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-xs px-2 py-1 rounded-full font-medium {{ $statutBadge[$garageUser->garage->statut] ?? 'bg-slate-100 text-slate-600' }}">
                    {{ $garageUser->garage->statut }}
                </span>

                @if (! $isActive)
                    @if ($garageUser->garage->statut === 'ACTIF')
                        <form action="{{ route('client.garages.select', $garageUser) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-sm text-primary font-medium hover:underline whitespace-nowrap">
                                Utiliser ce garage
                            </button>
                        </form>
                    @else
                        <span class="text-xs text-slate-400 whitespace-nowrap">Indisponible</span>
                    @endif
                @endif
            </div>
        </div>
    @empty
        <p class="px-5 py-8 text-center text-slate-500 text-sm">
            Vous n'êtes enregistré comme client dans aucun garage pour le moment.
        </p>
    @endforelse
</div>
@endsection
