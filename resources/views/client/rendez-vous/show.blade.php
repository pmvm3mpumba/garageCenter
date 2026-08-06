@extends('client.layout')

@section('title', 'Détail du rendez-vous')

@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 space-y-5">

    <div class="flex items-start justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">{{ $rendezVous->vehicle->label }}</h2>
            <p class="text-sm text-slate-500">
                {{ $rendezVous->service_souhaite ?? $rendezVous->service?->nom ?? 'Service non précisé' }}
            </p>
        </div>
        <span class="text-xs px-2 py-1 rounded-full font-medium bg-primary/10 text-primary">
            {{ $rendezVous->statut }}
        </span>
    </div>

    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div>
            <dt class="text-slate-400">Date souhaitée</dt>
            <dd class="text-slate-700">{{ $rendezVous->date_souhaitee?->translatedFormat('d M Y à H:i') }}</dd>
        </div>
        <div>
            <dt class="text-slate-400">Date confirmée</dt>
            <dd class="text-slate-700">{{ $rendezVous->date_confirmee?->translatedFormat('d M Y à H:i') ?? '—' }}</dd>
        </div>
    </dl>

    @if ($rendezVous->probleme_signale)
        <div>
            <dt class="text-slate-400 text-sm mb-1">Problème signalé</dt>
            <dd class="text-slate-700 text-sm bg-slate-50 rounded-lg p-3">{{ $rendezVous->probleme_signale }}</dd>
        </div>
    @endif

    @if ($rendezVous->diagnostics->isNotEmpty())
        <div>
            <h3 class="text-sm font-semibold text-slate-700 mb-2">Diagnostics associés</h3>
            <ul class="space-y-2">
                @foreach ($rendezVous->diagnostics as $diagnostic)
                    <li class="text-sm bg-slate-50 rounded-lg p-3">
                        {{ $diagnostic->constat }}
                        @if ($diagnostic->devis->isNotEmpty())
                            <div class="mt-2">
                                @foreach ($diagnostic->devis as $devis)
                                    <a href="{{ route('client.devis.show', $devis) }}" class="text-primary text-xs hover:underline">
                                        Voir le devis #{{ $devis->id }} →
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex justify-between items-center pt-3 border-t border-slate-100">
        <a href="{{ route('client.rendez-vous.index') }}" class="text-sm text-slate-500 hover:underline">← Retour</a>

        @if ($rendezVous->isModifiable())
            <form action="{{ route('client.rendez-vous.cancel', $rendezVous) }}" method="POST"
                  onsubmit="return confirm('Annuler cette demande de rendez-vous ?');">
                @csrf @method('DELETE')
                <button type="submit" class="text-sm text-accent font-medium hover:underline">Annuler la demande</button>
            </form>
        @endif
    </div>
</div>
@endsection
