@extends('layouts.admin.garage_admin_layout')

@section('title', 'Nouveau Devis')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Établir un nouveau devis</h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.devis.store') }}" method="POST" id="devisForm">
            @csrf
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Diagnostic préalable (Optionnel)</label>
                    <select name="diagnostic_id" id="diagnostic_select" class="form-select">
                        <option value="">-- Aucun (Devis direct) --</option>
                        @foreach($diagnostics as $diag)
                            <option value="{{ $diag->id }}" data-vehicle="{{ $diag->vehicle_id }}" data-client="{{ $diag->vehicule->user_id ?? '' }}">
                                #D-{{ str_pad($diag->id, 5, '0', STR_PAD_LEFT) }} - {{ $diag->vehicule->marque ?? '' }} {{ $diag->vehicule->modele ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Si le devis découle d'un diagnostic, sélectionnez-le ici.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Véhicule concerné</label>
                    <select name="vehicle_id" id="vehicule_select" class="form-select" required>
                        <option value="">-- Choisir un véhicule --</option>
                        @foreach($vehicules as $vehicule)
                            <option value="{{ $vehicule->id }}" data-client="{{ $vehicule->client->id ?? '' }}">
                                {{ $vehicule->marque }} {{ $vehicule->modele }} ({{ $vehicule->plaque_immatriculation }}) - {{ $vehicule->client->nom ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
          
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Véhicule concerné</label>
                    <select name="vehicle_id" id="vehicule_select" class="form-select" required>
                        <option value="">-- Choisir un véhicule --</option>
                        @foreach($vehicules as $vehicule)
                            <option value="{{ $vehicule->id }}" data-client="{{ $vehicule->client->id ?? '' }}">
                                {{ $vehicule->marque }} {{ $vehicule->modele }} ({{ $vehicule->plaque_immatriculation }}) - {{ $vehicule->client->nom ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Client (Auto-rempli)</label>
                    <input type="text" id="client_display" class="form-control bg-light" readonly>
                    <input type="hidden" name="user_id" id="user_id_input">
                </div>
            </div>

            <h6 class="fw-bold mb-3">Pièces et fournitures prévues</h6>
            <div class="table-responsive mb-3">
                <table class="table table-bordered" id="piecesTable">
                    <thead class="table-light">
                        <tr>
                            <th>Pièce</th>
                            <th style="width: 100px;">Quantité</th>
                            <th style="width: 150px;">Prix Unitaire Estimé</th>
                            <th style="width: 150px;">Sous-total</th>
                            <th style="width: 50px;"></th>
                        </tr>
                    </thead>
                    <tbody id="piecesContainer">
                        <!-- Ligne ajoutée par JS -->
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary mb-4" onclick="addPieceRow()"><i class="fe fe-plus"></i> Ajouter une ligne</button>

            <div class="row justify-content-end mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-medium">Main d'œuvre estimée (BIF)</label>
                    <input type="number" name="main_oeuvre_estimee" id="main_oeuvre" class="form-control" value="0" min="0" oninput="calculateTotal()">
                </div>
                <div class="col-md-4 mt-4">
                    <div class="bg-light p-3 rounded d-flex justify-content-between align-items-center">
                        <span class="fw-bold">MONTANT TOTAL DEVIS :</span>
                        <span class="fs-4 fw-bold text-primary" id="montant_total_display">0 BIF</span>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.devis.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="fe fe-save me-1"></i> Valider le devis</button>
            </div>
        </form>
    </div>
</div>

<script>
    const piecesData = @json($pieces);
    
    // Remplir automatiquement le client quand on choisit un véhicule
    document.getElementById('vehicule_select').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const clientId = selectedOption.getAttribute('data-client');
        const clientName = selectedOption.text.split(' - ')[1] || 'N/A';
        
        document.getElementById('user_id_input').value = clientId;
        document.getElementById('client_display').value = clientName;
    });

    // Gestion dynamique des pièces du devis
    function addPieceRow() {
        const container = document.getElementById('piecesContainer');
        const row = document.createElement('tr');
        
        let options = '<option value="">-- Choisir --</option>';
        piecesData.forEach(p => {
            options += `<option value="${p.id}" data-prix="${p.prix_unitaire}">${p.nom} (Stock: ${p.quantite_stock})</option>`;
        });

        row.innerHTML = `
            <td>
                <select name="pieces[][piece_id]" class="form-select form-select-sm piece-select" onchange="updatePrice(this)">
                    ${options}
                </select>
            </td>
            <td><input type="number" name="pieces[][quantite]" class="form-control form-control-sm piece-qty" value="1" min="1" oninput="calculateTotal()"></td>
            <td><input type="number" name="pieces[][prix_unitaire_estime]" class="form-control form-control-sm piece-price" value="0" min="0" oninput="calculateTotal()"></td>
            <td class="fw-bold piece-subtotal">0 BIF</td>
            <td><button type="button" class="btn btn-sm btn-danger" onclick="this.parentElement.parentElement.remove(); calculateTotal();"><i class="fe fe-x"></i></button></td>
        `;
        container.appendChild(row);
    }

    function updatePrice(selectElement) {
        const selectedOpt = selectElement.options[selectElement.selectedIndex];
        const prix = selectedOpt.getAttribute('data-prix') || 0;
        const row = selectElement.parentElement.parentElement;
        row.querySelector('.piece-price').value = prix;
        calculateTotal();
    }

    function calculateTotal() {
        let totalPieces = 0;
        document.querySelectorAll('#piecesContainer tr').forEach(row => {
            const qty = parseFloat(row.querySelector('.piece-qty').value) || 0;
            const price = parseFloat(row.querySelector('.piece-price').value) || 0;
            const subTotal = qty * price;
            row.querySelector('.piece-subtotal').textContent = subTotal.toLocaleString('fr-FR') + ' BIF';
            totalPieces += subTotal;
        });

        const mainOeuvre = parseFloat(document.getElementById('main_oeuvre').value) || 0;
        const total = totalPieces + mainOeuvre;
        
        document.getElementById('montant_total_display').textContent = total.toLocaleString('fr-FR') + ' BIF';
    }

    // Ajouter une première ligne vide au chargement
    addPieceRow();
</script>
<script>
    // Pré-remplir le véhicule si on choisit un diagnostic
    document.getElementById('diagnostic_select').addEventListener('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        const vehicleId = selectedOpt.getAttribute('data-vehicle');
        const clientId = selectedOpt.getAttribute('data-client');
        
        if (vehicleId) {
            const vehiculeSelect = document.getElementById('vehicule_select');
            vehiculeSelect.value = vehicleId;
            vehiculeSelect.dispatchEvent(new Event('change')); // Déclenche l'événement pour remplir le client
        }
    });
    
    // (Garde le script addPieceRow() et calculateTotal() que je t'avais donné avant)
</script>
@endsection