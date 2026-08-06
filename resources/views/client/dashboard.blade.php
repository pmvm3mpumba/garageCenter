@extends('client.layout')

@section('title', 'Tableau de bord')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5 mb-8">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs uppercase tracking-wide text-slate-400">Véhicules</p>
        <p class="text-3xl font-bold text-primary mt-1">{{ $vehicles->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs uppercase tracking-wide text-slate-400">Devis en attente</p>
        <p class="text-3xl font-bold text-primary mt-1">{{ $devisEnAttente }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs uppercase tracking-wide text-slate-400">Factures impayées</p>
        <p class="text-3xl font-bold text-accent mt-1">{{ $facturesImpayees->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <p class="text-xs uppercase tracking-wide text-slate-400">Notifications</p>
        <p class="text-3xl font-bold text-primary mt-1">{{ $notificationsNonLues->count() }}</p>
    </div>
    <a href="{{ route('client.wallet.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:border-primary transition">
        <p class="text-xs uppercase tracking-wide text-slate-400">Solde portefeuille</p>
        <p class="text-3xl font-bold text-primary mt-1">{{ number_format($soldeWallet ?? 0, 0, ',', ' ') }}</p>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-slate-800">Prochain rendez-vous</h2>
            <a href="{{ route('client.rendez-vous.create') }}" class="text-sm text-primary font-medium hover:underline">+ Nouvelle demande</a>
        </div>

        @if ($prochainRdv)
            <p class="text-sm text-slate-600">
                <strong>{{ $prochainRdv?->vehicle?->plaque_immatriculation }}</strong><br>
                {{ $prochainRdv->service_souhaite ?? $prochainRdv->service?->nom ?? 'Service non précisé' }}<br>
                {{ $prochainRdv->date_souhaitee?->translatedFormat('d M Y à H:i') }}
            </p>
            <span class="inline-block mt-3 text-xs px-2 py-1 rounded-full bg-primary/10 text-primary font-medium">
                {{ $prochainRdv->statut }}
            </span>
        @else
            <p class="text-sm text-slate-500">Aucun rendez-vous en cours.</p>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-slate-800">Factures impayées</h2>
            <a href="{{ route('client.factures.index') }}" class="text-sm text-primary font-medium hover:underline">Voir tout</a>
        </div>

        @forelse ($facturesImpayees->take(3) as $facture)
            <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0">
                <span class="text-sm text-slate-600">Facture #{{ $facture->id }}</span>
                <span class="text-sm font-semibold text-accent">
                    {{ number_format($facture->resteAPayer(), 0, ',', ' ') }} FBu
                </span>
            </div>
        @empty
            <p class="text-sm text-slate-500">Aucune facture impayée. 🎉</p>
        @endforelse
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 lg:col-span-2">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-slate-800">Mes véhicules</h2>
            <a href="{{ route('client.vehicles.create') }}" class="text-sm text-primary font-medium hover:underline">+ Ajouter</a>
        </div>

        @forelse ($vehicles as $vehicle)
            <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0 text-sm">
                <span>{{ $vehicle->label }}</span>
                <span class="text-slate-500">{{ number_format($vehicle->kilometrage) }} km</span>
            </div>
        @empty
            <p class="text-sm text-slate-500">Aucun véhicule enregistré pour le moment.</p>
        @endforelse
    </div>
</div>
@endsection
