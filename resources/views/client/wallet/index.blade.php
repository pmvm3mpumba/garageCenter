@extends('client.layout')

@section('title', 'Mon portefeuille')

@php
    $depositBadge = [
        'PENDING' => 'bg-amber-100 text-amber-700',
        'APPROVED' => 'bg-emerald-100 text-emerald-700',
        'REJECTED' => 'bg-red-100 text-red-700',
    ];
@endphp

@section('content')

@if (! $wallet)
    <div class="bg-white rounded-xl border border-slate-200 p-6 text-sm text-slate-600">
        Aucun portefeuille n'est encore associé à votre compte. Contactez le garage pour son ouverture.
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
        <div class="bg-primary rounded-xl p-5 text-white md:col-span-1">
            <p class="text-xs uppercase tracking-wide text-white/70">Solde disponible</p>
            <p class="text-3xl font-bold mt-1">{{ number_format($wallet->balance, 0, ',', ' ') }} {{ $wallet->currency ?? 'FBu' }}</p>
            <p class="text-xs text-white/60 mt-2">Statut du portefeuille : {{ $wallet->status }}</p>
        </div>

        <div class="md:col-span-2 bg-white rounded-xl border border-slate-200 p-5 flex items-center justify-between">
            <div>
                <p class="font-medium text-slate-800">Besoin de recharger votre portefeuille ?</p>
                <p class="text-sm text-slate-500">Envoyez une demande au garage, elle sera traitée par leur équipe.</p>
            </div>
            <a href="{{ route('client.wallet.create') }}"
               class="bg-primary text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-primary-dark whitespace-nowrap">
                + Demander une recharge
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl border border-slate-200">
            <h2 class="font-semibold text-slate-800 px-5 pt-5 pb-3">Mes demandes de recharge</h2>
            <div class="divide-y divide-slate-100">
                @forelse ($depositRequests as $demande)
                    <div class="px-5 py-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-800">{{ number_format($demande->amount, 0, ',', ' ') }} FBu</p>
                            <p class="text-xs text-slate-500">
                                {{ $demande->payment_method }} · {{ $demande->created_at?->translatedFormat('d M Y') }}
                            </p>
                            @if ($demande->status === 'REJECTED' && $demande->rejection_reason)
                                <p class="text-xs text-red-600 mt-1">{{ $demande->rejection_reason }}</p>
                            @endif
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full font-medium {{ $depositBadge[$demande->status] ?? 'bg-slate-100 text-slate-600' }}">
                            {{ $demande->status }}
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-slate-500 text-sm">Aucune demande de recharge pour le moment.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200">
            <h2 class="font-semibold text-slate-800 px-5 pt-5 pb-3">Historique des mouvements</h2>
            <div class="divide-y divide-slate-100">
                @forelse ($transactions as $mouvement)
                    <div class="px-5 py-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-800">{{ $mouvement->description ?? $mouvement->type }}</p>
                            <p class="text-xs text-slate-500">{{ $mouvement->created_at?->translatedFormat('d M Y à H:i') }}</p>
                        </div>
                        <span class="text-sm font-semibold {{ $mouvement->direction === 'CREDIT' ? 'text-emerald-600' : 'text-accent' }}">
                            {{ $mouvement->direction === 'CREDIT' ? '+' : '-' }}{{ number_format($mouvement->amount, 0, ',', ' ') }} FBu
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-slate-500 text-sm">Aucun mouvement pour le moment.</p>
                @endforelse
            </div>
        </div>
    </div>
@endif
@endsection
