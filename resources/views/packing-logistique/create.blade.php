@extends('layouts.master')

@section('css')
<style>
    .status-filter {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 12px 24px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        background-color: #ffffff;
        margin: 20px 0 20px 15px;
        font-size: 14px;
        color: #1b2e4b;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        width: fit-content;
    }

    .status-filter span {
        display: flex;
        align-items: center;
        font-weight: bold;
        margin-right: 10px;
    }

    .info-header {
        display: flex;
        align-items: center;
        gap: 30px;
        padding: 12px 24px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        background-color: #ffffff;
        margin: 20px 0 20px 15px;
        font-size: 14px;
        color: #1b2e4b;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        width: fit-content;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
    }

    .info-label {
        font-weight: bold;
        color: #1b2e4b;
    }

    .info-value {
        color: #171ca5;
        font-weight: 600;
    }

    .btn-reception {
        background-color: #171ca5;
        color: white;
        font-weight: bold;
        border-radius: 4px;
        padding: 4px 10px;
    }

    .btn-reception:hover {
        background-color: #5998df;
    }

    .table td,
    .table th {
        padding-top: 6px !important;
        padding-bottom: 6px !important;
        height: 30px !important;
        font-size: 13px !important;
    }

    .table thead th {
        font-weight: 800 !important;
        font-size: 11px !important;
        color: #212529 !important;
        background-color: #b4b0b0 !important;
        vertical-align: middle !important;
        padding: 12px 8px !important;
        text-transform: uppercase;
        text-align: center !important;
        border: 1px solid #dee2e6 !important;
    }

    .table td .btn {
        padding: 2px 6px !important;
        font-size: 12px !important;
        line-height: 1.2 !important;
        border-radius: 3px !important;
    }

    .table th.text-center, 
    .table td.text-center {
        text-align: center !important;
        vertical-align: middle !important;
    }

    /* Styles spécifiques pour les inputs du formulaire */
    .table td input {
        width: 100%;
        padding: 4px 8px;
        font-size: 12px;
        border: 1px solid #e0e0e0;
        border-radius: 3px;
        background-color: #fff;
        transition: all 0.2s ease;
    }

    .table td input:focus {
        border-color: #171ca5;
        outline: none;
        box-shadow: 0 0 0 1px rgba(92, 96, 245, 0.2);
    }

    .table td input:hover {
        border-color: #171ca5;
    }

    .table td input[readonly] {
        background-color: #f8f9fa;
        color: #6c757d;
        cursor: not-allowed;
        font-weight: 600;
    }

    /* Numéro de palette style */
    .palette-number {
        font-weight: 700;
        font-size: 12px;
        color: #1b2e4b;
        text-align: center;
        padding: 4px 8px;
        background-color: #f8f9fa;
        border-radius: 3px;
        border: 1px solid #e0e0e0;
    }

    /* Ligne de séparation entre Vrac et Hauteur */
    .table th:nth-child(4) {
        border-right: 4px solid #b4b0b0 !important;
    }

    .table td:nth-child(3) {
        border-right: 1px solid #32292917 !important
    }

    /* Supprimer le trait entre Hauteur et Largeur */
    .table th:nth-child(5) {
        border-left: none !important;
    }

    .table td:nth-child(5) {
        border-left: none !important;
    }

    /* Groupes de colonnes avec couleurs subtiles */
    .weight-group {
        background-color: rgba(255, 193, 7, 0.1) !important;
    }

    .volume-group {
        background-color: rgba(40, 167, 69, 0.1) !important;
    }

    /* Section des totaux séparée */
    .totals-header {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 30px;
        padding: 12px 24px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        background-color: #f8f9fa;
        margin: 10px 0 20px 15px;
        font-size: 14px;
        color: #1b2e4b;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        width: fit-content;
    }

    .totals-header .info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
    }

    .totals-header .info-label {
        font-weight: bold;
        color: #1b2e4b;
    }

    .totals-header .info-value {
        color: #28a745;
        font-weight: 700;
        font-size: 16px;
    }

    /* Bouton submit avec style cohérent */
    .submit-container {
        text-align: center;
        margin-top: 20px;
    }

    button[type="submit"] {
        padding: 8px 20px;
        background-color: #171ca5;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-transform: uppercase;
    }

    button[type="submit"]:hover {
        background-color: #5998df;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .info-header,
        .totals-header {
            flex-direction: column;
            gap: 10px;
        }
        
        .info-item {
            justify-content: space-between;
            width: 100%;
        }
        
        .table {
            font-size: 11px !important;
        }
        
        .table th, .table td {
            padding: 4px !important;
        }
    }
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0">Fiche des Mesures</h4>
    </div>
</div>
@endsection

@section('content')
<div class="row row-sm">
    <div class="col-xl-12">
        <!-- Informations du client -->
        <div class="info-header">
            <span>📋 <strong>Informations :</strong></span>
            <div class="info-item">
                <span class="info-label">Proforma:</span>
                <span class="info-value">{{ $packingList->proforma }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Client:</span>
                <span class="info-value">{{ $packingList->client }}</span>
            </div>
        </div>

        <!-- Totaux séparés -->
        <div class="totals-header">
            <span>📊 <strong>Totaux :</strong></span>
            <div class="info-item">
                <span class="info-label">Total Gross Weight:</span>
                <span class="info-value" id="total_gross_weight_display">0.00</span>
            </div>
            <div class="info-item">
                <span class="info-label">Total Net Weight:</span>
                <span class="info-value" id="total_net_weight_display">0.00</span>
            </div>
            <div class="info-item">
                <span class="info-label">Volume M³:</span>
                <span class="info-value" id="total_volume_display">0.00</span>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('packing-logistique.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="packing_list_id" value="{{ $packingList->id }}">

                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th rowspan="2">Numéro de Palette</th>
                                    <th colspan="2" class="text-center weight-group">Poids</th>
                                    <th colspan="4" class="text-center volume-group">Volume</th>
                                </tr>
                                <tr>
                                    <th class="weight-group">Palettes PF</th>
                                    <th class="weight-group">Palettes Vides</th>
                                    <th class="volume-group">Hauteur</th>
                                    <th class="volume-group">Largeur</th>
                                    <th class="volume-group">Longueur</th>
                                    <th class="volume-group">Total </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($uniquePalNumbers as $palNumber)
                                    <tr>
                                        <td>
                                            <div class="palette-number">
                                                <input type="text" name="pal_number[]" class="form-control pal-number-input" 
                                                       value="{{ $palNumber }}" 
                                                       style="text-align: center; font-weight: bold; background-color: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 3px; padding: 4px 8px; font-size: 12px; color: #1b2e4b;" required>
                                            </div>
                                        </td>
                                        <td><input type="number" name="weight_pf[]" class="form-control" placeholder="0.00" step="any"></td>
                                        <td><input type="number" name="weight_empty[]" class="form-control" placeholder="0.00" step="any"></td>
                                        <td><input type="number" name="height[]" class="form-control height" oninput="calculateVrac80x120()" step="any" placeholder="0.00"></td>
                                        <td><input type="number" name="width[]" class="form-control width" oninput="calculateVrac80x120()" step="any" placeholder="0.00"></td>
                                        <td><input type="number" name="length[]" class="form-control length" value="1.20" readonly></td>
                                        <td><input type="number" name="vrac_80x120[]" class="form-control" readonly placeholder="Auto"></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Inputs cachés pour les totaux -->
                    <input type="hidden" id="total_gross_weight" name="total_gross_weight" value="0">
                    <input type="hidden" id="total_net_weight" name="total_net_weight" value="0">
                    <input type="hidden" id="total_volume" name="total_volume" value="0">

                    <!-- Dynamic Lines Addition -->
                    <div class="dynamic-lines-container" style="margin: 20px 0; padding: 15px; border: 1px solid #e0e0e0; border-radius: 4px; background-color: #f8f9fa;">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="additionalLines" class="form-label">
                                    <strong>📝 Ajouter des lignes supplémentaires:</strong>
                                </label>
                                <div class="input-group">
                                    <input type="number" id="additionalLines" class="form-control" min="1" max="50" placeholder="Nombre de lignes à ajouter">
                                    <button type="button" id="addLinesBtn" class="btn btn-success">
                                        <i class="bi bi-plus-circle"></i> Ajouter
                                    </button>
                                </div>
                                <small class="form-text text-muted">Entrez le nombre de lignes supplémentaires à ajouter</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    <strong>🔄 Réorganiser:</strong>
                                </label>
                                <div>
                                    <button type="button" id="sortLinesBtn" class="btn btn-info">
                                        <i class="bi bi-sort-alpha-down"></i> Trier (Nombres puis Lettres)
                                    </button>
                                </div>
                                <small class="form-text text-muted">Trie automatiquement: nombres d'abord, puis lettres</small>
                            </div>
                        </div>
                    </div>

                    <div class="submit-container">
                        <button type="submit" class="btn btn-primary">Enregistrer les Mesures</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    // Fonction pour calculer Vrac 80x120
    function calculateVrac80x120() {
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const height = row.querySelector('.height').value;
            const width = row.querySelector('.width').value;
            const length = row.querySelector('.length').value;

            // Si la Hauteur et la Largeur sont remplies, calculer le Vrac 80x120
            if (height && width && length) {
                const vrac80x120 = (parseFloat(height) * parseFloat(width) * parseFloat(length)).toFixed(2);
                row.querySelector('[name="vrac_80x120[]"]').value = vrac80x120;
            }
        });
    }

    function calculateTotals() {
        const rows = document.querySelectorAll('tbody tr');

        let totalGross = 0;
        let totalNet = 0;
        let totalVolume = 0;

        rows.forEach(row => {
            const pf = parseFloat(row.querySelector('[name="weight_pf[]"]')?.value) || 0;
            const empty = parseFloat(row.querySelector('[name="weight_empty[]"]')?.value) || 0;
            const height = parseFloat(row.querySelector('.height')?.value) || 0;
            const width = parseFloat(row.querySelector('.width')?.value) || 0;
            const length = parseFloat(row.querySelector('.length')?.value) || 1.2;

            // Calcul volume
            const vrac80 = parseFloat((height * width * length).toFixed(2)) || 0;
            row.querySelector('[name="vrac_80x120[]"]').value = vrac80;

            totalGross += pf;
            totalNet += (pf - empty);
            totalVolume += vrac80;
        });

        document.getElementById("total_gross_weight").value = totalGross.toFixed(2);
        document.getElementById("total_net_weight").value = totalNet.toFixed(2);
        document.getElementById("total_volume").value = totalVolume.toFixed(2);
        
        // Mise à jour des affichages
        document.getElementById("total_gross_weight_display").textContent = totalGross.toFixed(2);
        document.getElementById("total_net_weight_display").textContent = totalNet.toFixed(2);
        document.getElementById("total_volume_display").textContent = totalVolume.toFixed(2);
    }

    // Smart sorting function: numbers first, then letters
    function smartSort(a, b) {
        const aStr = a.toString();
        const bStr = b.toString();
        
        // Check if both are numbers
        const aIsNum = !isNaN(aStr) && !isNaN(parseFloat(aStr));
        const bIsNum = !isNaN(bStr) && !isNaN(parseFloat(bStr));
        
        if (aIsNum && bIsNum) {
            // Both are numbers, sort numerically
            return parseFloat(aStr) - parseFloat(bStr);
        } else if (aIsNum && !bIsNum) {
            // a is number, b is not - numbers come first
            return -1;
        } else if (!aIsNum && bIsNum) {
            // b is number, a is not - numbers come first
            return 1;
        } else {
            // Both are strings, sort alphabetically
            return aStr.localeCompare(bStr);
        }
    }

    // Function to add new lines dynamically
    function addNewLines(count) {
        const tbody = document.querySelector('tbody');
        const existingRows = tbody.querySelectorAll('tr');
        const startIndex = existingRows.length;
        
        for (let i = 0; i < count; i++) {
            const newRow = document.createElement('tr');
            const rowIndex = startIndex + i;
            
            newRow.innerHTML = `
                <td>
                    <div class="palette-number">
                        <input type="text" name="pal_number[]" class="form-control pal-number-input" 
                               placeholder="Ex: ${rowIndex + 1} ou A${rowIndex + 1}" 
                               style="text-align: center; font-weight: bold; background-color: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 3px; padding: 4px 8px; font-size: 12px; color: #1b2e4b;" required>
                    </div>
                </td>
                <td><input type="number" name="weight_pf[]" class="form-control" placeholder="0.00" step="any"></td>
                <td><input type="number" name="weight_empty[]" class="form-control" placeholder="0.00" step="any"></td>
                <td><input type="number" name="height[]" class="form-control height" oninput="calculateVrac80x120()" step="any" placeholder="0.00"></td>
                <td><input type="number" name="width[]" class="form-control width" oninput="calculateVrac80x120()" step="any" placeholder="0.00"></td>
                <td><input type="number" name="length[]" class="form-control length" value="1.20" readonly></td>
                <td><input type="number" name="vrac_80x120[]" class="form-control" readonly placeholder="Auto"></td>
            `;
            
            tbody.appendChild(newRow);
        }
        
        // Recalculate totals after adding new lines
        calculateTotals();
        
        // Add event listeners to new inputs
        const newInputs = newRow.querySelectorAll('input');
        newInputs.forEach(input => {
            input.addEventListener('input', calculateTotals);
        });
    }

    // Function to sort lines by palette number
    function sortLinesByPaletteNumber() {
        const tbody = document.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        // Sort rows based on palette number
        rows.sort((a, b) => {
            const aPalNumber = a.querySelector('.pal-number-input')?.value || '';
            const bPalNumber = b.querySelector('.pal-number-input')?.value || '';
            
            return smartSort(aPalNumber, bPalNumber);
        });
        
        // Clear tbody and re-append sorted rows
        tbody.innerHTML = '';
        rows.forEach(row => tbody.appendChild(row));
        
        // Recalculate totals after sorting
        calculateTotals();
    }

    // Event listeners for dynamic functionality
    document.addEventListener('DOMContentLoaded', () => {
        calculateTotals();

        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('input', calculateTotals);
        });

        // Add lines button
        document.getElementById('addLinesBtn').addEventListener('click', () => {
            const count = parseInt(document.getElementById('additionalLines').value);
            if (count && count > 0 && count <= 50) {
                addNewLines(count);
                document.getElementById('additionalLines').value = '';
                
                // Show success message
                const btn = document.getElementById('addLinesBtn');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check-circle"></i> Ajouté!';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-success');
                
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.classList.remove('btn-outline-success');
                    btn.classList.add('btn-success');
                }, 2000);
            } else {
                alert('Veuillez entrer un nombre entre 1 et 50');
            }
        });

        // Sort lines button
        document.getElementById('sortLinesBtn').addEventListener('click', () => {
            sortLinesByPaletteNumber();
            
            // Show success message
            const btn = document.getElementById('sortLinesBtn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check-circle"></i> Trié!';
            btn.classList.remove('btn-info');
            btn.classList.add('btn-outline-info');
            
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.classList.remove('btn-outline-info');
                btn.classList.add('btn-info');
            }, 2000);
        });

        // Allow Enter key to add lines
        document.getElementById('additionalLines').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                document.getElementById('addLinesBtn').click();
            }
        });
    });
</script>
@endsection