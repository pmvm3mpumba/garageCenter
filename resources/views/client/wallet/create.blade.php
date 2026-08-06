@extends('client.layout')

@section('title', 'Demander une recharge')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
    <p class="text-sm text-slate-500 mb-5">
        Votre demande sera transmise au garage pour vérification. Une fois approuvée,
        le montant sera automatiquement ajouté à votre solde disponible.
    </p>

    <form action="{{ route('client.wallet.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Montant souhaité</label>
            <input type="number" step="1" min="1" name="amount" value="{{ old('amount') }}" required
                   class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Moyen de paiement utilisé</label>
            @if ($methodesPaiement->isNotEmpty())
                <select name="payment_method" required class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
                    @foreach ($methodesPaiement as $methode)
                        <option value="{{ $methode->nom }}" @selected(old('payment_method') === $methode->nom)>
                            {{ $methode->nom }}
                        </option>
                    @endforeach
                </select>
            @else
                <input type="text" name="payment_method" value="{{ old('payment_method') }}" required
                       placeholder="Ex : Mobile Money, Espèces, Virement..."
                       class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
            @endif
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Référence de paiement (optionnel)</label>
            <input type="text" name="payment_reference" value="{{ old('payment_reference') }}"
                   placeholder="Ex : numéro de transaction Mobile Money"
                   class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Justificatif (optionnel)</label>
            <textarea name="proof" rows="2" class="w-full rounded-lg border-slate-300 focus:border-primary focus:ring-primary"
                      placeholder="Toute information utile pour que le garage puisse vérifier le paiement...">{{ old('proof') }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('client.wallet.index') }}" class="px-4 py-2 text-sm text-slate-600 hover:underline">Annuler</a>
            <button type="submit" class="bg-primary text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-primary-dark">
                Envoyer la demande
            </button>
        </div>
    </form>
</div>
@endsection
