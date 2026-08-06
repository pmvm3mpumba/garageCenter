@extends('client.layout')

@section('title', 'Mon profil')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6 space-y-5">

    <div>
        <p class="text-xs uppercase tracking-wide text-slate-400">Nom complet</p>
        <p class="text-slate-800 font-medium">{{ $user->prenom }} {{ $user->nom }}</p>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-400">Email</p>
            <p class="text-slate-800">{{ $user->email }}</p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-400">Téléphone</p>
            <p class="text-slate-800">{{ $user->telephone ?? '—' }}</p>
        </div>
    </div>

    <div>
        <p class="text-xs uppercase tracking-wide text-slate-400">Garage</p>
        <p class="text-slate-800">{{ $garageUser->garage->nom }}</p>
        <p class="text-sm text-slate-500">Client depuis le {{ $garageUser->joined_at?->translatedFormat('d M Y') ?? '—' }}</p>
    </div>

    <p class="text-xs text-slate-400 pt-4 border-t border-slate-100">
        La modification de vos informations personnelles (email, mot de passe) se fera depuis
        le module de compte commun à tous les utilisateurs, une fois disponible.
    </p>
</div>
@endsection
