@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Nom</label>
    <input type="text" name="nom" class="form-control" value="{{ old('nom', $plan->nom ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Prix (FC)</label>
    <input type="number" step="0.01" name="prix" class="form-control" value="{{ old('prix', $plan->prix ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Durée (en jours)</label>
    <input type="number" name="duree_jours" class="form-control" value="{{ old('duree_jours', $plan->duree_jours ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $plan->description ?? '') }}</textarea>
</div>

@isset($plan)
<div class="form-check mb-3">
    <input type="checkbox" name="actif" value="1" class="form-check-input" id="actif" {{ $plan->actif ? 'checked' : '' }}>
    <label class="form-check-label" for="actif">Plan actif</label>
</div>
@endisset