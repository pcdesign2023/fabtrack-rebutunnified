@extends('layouts.master')

@section('css')
<!-- PDF Export Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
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

    /* PDF Export Button Styles */
    #exportPdfBtn {
        background-color: #dc3545;
        color: white;
        font-weight: bold;
        border-radius: 4px;
        padding: 6px 12px;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
    }

    #exportPdfBtn:hover {
        background-color: #c82333;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(220, 53, 69, 0.4);
    }

    #exportPdfBtn:active {
        transform: translateY(0);
        box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
    }

    /* PDF Export Container */
    .pdf-export-container {
        margin: 0;
        padding: 0;
        background: white;
    }

    /* Hide elements during PDF export */
    .pdf-export-hide {
        display: none !important;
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

    .table td:nth-child(4) {
        border-right: 4px solid #b4b0b0!important;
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

    /* Delete button styling for dynamic rows only */
    .remove-row-btn {
        padding: 4px 8px;
        font-size: 12px;
        border-radius: 4px;
        transition: all 0.2s ease;
    }

    .remove-row-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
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

@section('content')
<div class="row row-sm">
    <div class="col-xl-12">
        <!-- Header -->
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
            <div class="info-item ml-auto">
                <button type="button" id="exportPdfBtn" class="btn btn-danger btn-sm">
                    <i class="fas fa-file-pdf"></i> Exporter PDF
                </button>
            </div>
        </div>

        <!-- Totaux -->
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

        <!-- Formulaire -->
        <form action="{{ route('packing-logistique.update', $packingList->id) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="packing_list_id" value="{{ $packingList->id }}">

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th rowspan="2">Palette</th>
                            <th colspan="2" class="weight-group">Poids</th>
                            <th colspan="4" class="volume-group">Volume</th>
                        </tr>
                        <tr>
                            <th class="weight-group">Palettes PF</th>
                            <th class="weight-group">Palettes Vides</th>
                            <th class="volume-group">Hauteur</th>
                            <th class="volume-group">Largeur</th>
                            <th class="volume-group">Longueur</th>
                            <th class="volume-group">Vrac 80x120</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mesures as $mesure)
                            <tr data-mesure-id="{{ $mesure->id }}">
                                <td>
                                    <div class="palette-number">
                                        <input type="text" name="pal_number[]" class="form-control pal-number-input" 
                                               value="{{ $mesure->pal_number }}" 
                                               style="text-align: center; font-weight: bold; background-color: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 3px; padding: 4px 8px; font-size: 12px; color: #1b2e4b;" required>
                                        <input type="hidden" name="mesure_ids[]" value="{{ $mesure->id }}">
                                    </div>
                                </td>
                                <td><input type="number" name="weight_pf[]" class="form-control weight-pf" value="{{ $mesure->weight_pf }}" step="any"></td>
                                <td><input type="number" name="weight_empty[]" class="form-control weight-empty" value="{{ $mesure->weight_empty }}" step="any"></td>
                                <td><input type="number" name="height[]" class="form-control height" value="{{ $mesure->height }}" step="any"></td>
                                <td><input type="number" name="width[]" class="form-control width" value="{{ $mesure->width }}" step="any"></td>
                                <td><input type="number" name="length[]" class="form-control length" value="{{ $mesure->length ?? 1.2 }}" readonly step="any"></td>
                                <td><input type="number" name="vrac_volume[]" class="form-control vrac-volume" value="{{ $mesure->vrac_volume }}" readonly step="any"></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm remove-row-btn" title="Supprimer cette ligne">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Inputs cachés -->
            <input type="hidden" name="total_gross_weight" id="total_gross_weight">
            <input type="hidden" name="total_net_weight" id="total_net_weight">
            <input type="hidden" name="total_volume" id="total_volume">
            <input type="hidden" name="deleted_mesures" id="deleted_mesures" value="">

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
                <button type="submit">Enregistrer les Modifications</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
function calculateVrac80x120() {
    const rows = document.querySelectorAll('tbody tr');

    rows.forEach(row => {
        const height = parseFloat(row.querySelector('.height')?.value || 0);
        const width = parseFloat(row.querySelector('.width')?.value || 0);
        const length = parseFloat(row.querySelector('.length')?.value || 1.2);

        if (height && width && length) {
            const result = (height * width * length).toFixed(2);
            row.querySelector('.vrac-volume').value = result;
        }
    });

    calculateTotals();
}

function calculateTotals() {
    let totalGross = 0;
    let totalEmpty = 0;
    let totalVolume = 0;

    document.querySelectorAll('.weight-pf').forEach(input => {
        totalGross += parseFloat(input.value) || 0;
    });

    document.querySelectorAll('.weight-empty').forEach(input => {
        totalEmpty += parseFloat(input.value) || 0;
    });

    document.querySelectorAll('.vrac-volume').forEach(input => {
        totalVolume += parseFloat(input.value) || 0;
    });

    const totalNet = totalGross - totalEmpty;

    document.getElementById('total_gross_weight').value = totalGross.toFixed(2);
    document.getElementById('total_net_weight').value = totalNet.toFixed(2);
    document.getElementById('total_volume').value = totalVolume.toFixed(2);

    // Affichage
    document.getElementById('total_gross_weight_display').textContent = totalGross.toFixed(2);
    document.getElementById('total_net_weight_display').textContent = totalNet.toFixed(2);
    document.getElementById('total_volume_display').textContent = totalVolume.toFixed(2);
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
                    <input type="hidden" name="mesure_ids[]" value="">
                </div>
            </td>
            <td><input type="number" name="weight_pf[]" class="form-control weight-pf" placeholder="0.00" step="any"></td>
            <td><input type="number" name="weight_empty[]" class="form-control weight-empty" placeholder="0.00" step="any"></td>
            <td><input type="number" name="height[]" class="form-control height" oninput="calculateVrac80x120()" step="any" placeholder="0.00"></td>
            <td><input type="number" name="width[]" class="form-control width" oninput="calculateVrac80x120()" step="any" placeholder="0.00"></td>
            <td><input type="number" name="length[]" class="form-control length" value="1.20" readonly step="any"></td>
            <td><input type="number" name="vrac_volume[]" class="form-control vrac-volume" placeholder="Auto" readonly step="any"></td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm remove-row-btn" title="Supprimer cette ligne">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        
        // Add event listeners to this specific row's inputs
        const newInputs = newRow.querySelectorAll('input');
        newInputs.forEach(input => {
            input.addEventListener('input', calculateTotals);
        });
        
        // Add delete button event listener to this specific row
        const deleteButton = newRow.querySelector('.remove-row-btn');
        if (deleteButton) {
            console.log('Adding event listener to delete button'); // Debug log
            deleteButton.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Delete button clicked'); // Debug log
                removeRow(this);
            });
        } else {
            console.error('Delete button not found in new row');
        }
        
        tbody.appendChild(newRow);
    }
    
    // Recalculate totals after adding new lines
    calculateTotals();
}

// Function to remove a row (immediate database deletion)
function removeRow(button) {
    console.log('removeRow function called'); // Debug log
    
    const row = button.closest('tr');
    if (!row) {
        console.error('Could not find row element');
        return;
    }
    
    const tbody = document.querySelector('tbody');
    if (!tbody) {
        console.error('Could not find tbody element');
        return;
    }
    
    // Confirm deletion
    if (confirm('Êtes-vous sûr de vouloir supprimer cette ligne ?')) {
        console.log('User confirmed deletion');
        
        // Get the mesure ID if it's an existing row
        const mesureId = row.getAttribute('data-mesure-id');
        
        if (mesureId) {
            // This is an existing row - delete from database immediately
            deleteMesureFromDatabase(mesureId, row);
        } else {
            // This is a new row - remove it completely
            row.remove();
            calculateTotals(); // Recalculate totals after deletion
        }
    } else {
        console.log('User cancelled deletion');
    }
}

// Function to delete mesure from database via AJAX
function deleteMesureFromDatabase(mesureId, row) {
    // Show loading state
    const deleteButton = row.querySelector('.remove-row-btn');
    const originalContent = deleteButton.innerHTML;
    deleteButton.innerHTML = '<i class="bi bi-hourglass-split"></i>';
    deleteButton.disabled = true;
    
    // Make AJAX request
    fetch(`/packing-logistique/mesure/${mesureId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Mesure deleted successfully:', data.message);
            // Remove the row from DOM
            row.remove();
            calculateTotals(); // Recalculate totals after deletion
        } else {
            console.error('Error deleting mesure:', data.message);
            alert('Erreur lors de la suppression: ' + data.message);
            // Restore button state
            deleteButton.innerHTML = originalContent;
            deleteButton.disabled = false;
        }
    })
    .catch(error => {
        console.error('AJAX error:', error);
        alert('Erreur de connexion lors de la suppression');
        // Restore button state
        deleteButton.innerHTML = originalContent;
        deleteButton.disabled = false;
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
document.addEventListener('DOMContentLoaded', function () {
    calculateVrac80x120();

    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('input', calculateTotals);
    });

    // Add event listeners to existing delete buttons
    const existingDeleteButtons = document.querySelectorAll('.remove-row-btn');
    existingDeleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Existing delete button clicked'); // Debug log
            removeRow(this);
        });
    });

    // Form submission handler (simplified since deletion is now immediate)
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            console.log('Form submitted - all deletions have been processed immediately');
        });
    }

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

    // PDF Export functionality
    document.getElementById('exportPdfBtn').addEventListener('click', function() {
        exportToPDF();
    });
});

// PDF Export Function
function exportToPDF() {
    // Show loading state
    const btn = document.getElementById('exportPdfBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Export...';
    btn.disabled = true;

    // Get the main content container
    const contentContainer = document.querySelector('.row.row-sm .col-xl-12');
    
    // Create a temporary container for PDF export
    const pdfContainer = document.createElement('div');
    pdfContainer.className = 'pdf-export-container';
    pdfContainer.style.cssText = `
        position: absolute;
        left: -9999px;
        top: -9999px;
        width: 210mm;
        min-height: 297mm;
        padding: 20mm;
        background: white;
        font-family: Arial, sans-serif;
        font-size: 12px;
        line-height: 1.4;
    `;

    // Clone the content
    const clonedContent = contentContainer.cloneNode(true);
    
    // Remove elements that shouldn't be in PDF
    clonedContent.querySelectorAll('.pdf-export-hide, button, .btn, #exportPdfBtn').forEach(el => {
        el.remove();
    });

    // Style the cloned content for PDF
    const style = document.createElement('style');
    style.textContent = `
        .pdf-export-container * {
            box-sizing: border-box;
        }
        .pdf-export-container .info-header,
        .pdf-export-container .totals-header {
            background: #f8f9fa !important;
            border: 1px solid #dee2e6 !important;
            margin: 10px 0 !important;
            padding: 15px !important;
            border-radius: 4px !important;
        }
        .pdf-export-container .table {
            border-collapse: collapse !important;
            width: 100% !important;
            margin: 20px 0 !important;
        }
        .pdf-export-container .table th,
        .pdf-export-container .table td {
            border: 1px solid #000 !important;
            padding: 8px !important;
            text-align: center !important;
            font-size: 11px !important;
        }
        .pdf-export-container .table thead th {
            background: #e9ecef !important;
            font-weight: bold !important;
        }
        .pdf-export-container input {
            border: 1px solid #ccc !important;
            padding: 4px !important;
            width: 100% !important;
            text-align: center !important;
        }
        .pdf-export-container .dynamic-lines-container {
            display: none !important;
        }
        .pdf-export-container .submit-container {
            display: none !important;
        }
        @page {
            margin: 20mm;
            size: A4;
        }
        @media print {
            body { margin: 0; }
            .pdf-export-container {
                position: static !important;
                left: auto !important;
                top: auto !important;
                width: auto !important;
                min-height: auto !important;
                padding: 0 !important;
            }
        }
    `;

    // Add style and content to container
    pdfContainer.appendChild(style);
    pdfContainer.appendChild(clonedContent);
    
    // Add to body temporarily
    document.body.appendChild(pdfContainer);

    // Use html2canvas and jsPDF for better PDF generation
    if (typeof html2canvas !== 'undefined' && typeof jsPDF !== 'undefined') {
        html2canvas(pdfContainer, {
            scale: 2,
            useCORS: true,
            allowTaint: true,
            backgroundColor: '#ffffff'
        }).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const pdf = new jsPDF('p', 'mm', 'a4');
            
            const imgWidth = 210;
            const pageHeight = 295;
            const imgHeight = (canvas.height * imgWidth) / canvas.width;
            let heightLeft = imgHeight;
            
            let position = 0;
            
            pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;
            
            while (heightLeft >= 0) {
                position = heightLeft - imgHeight;
                pdf.addPage();
                pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;
            }
            
            // Generate filename with current date
            const now = new Date();
            const dateStr = now.toISOString().split('T')[0];
            const filename = `Packing_Logistique_${dateStr}_${document.querySelector('.info-value').textContent.trim()}.pdf`;
            
            pdf.save(filename);
            
            // Cleanup
            document.body.removeChild(pdfContainer);
            
            // Reset button
            btn.innerHTML = originalText;
            btn.disabled = false;
        }).catch(error => {
            console.error('PDF generation error:', error);
            fallbackPrint();
        });
    } else {
        // Fallback to window.print() if libraries not available
        fallbackPrint();
    }
}

// Fallback print function
function fallbackPrint() {
    const btn = document.getElementById('exportPdfBtn');
    const originalText = btn.innerHTML;
    
    // Create print-friendly version
    const printWindow = window.open('', '_blank');
    const contentContainer = document.querySelector('.row.row-sm .col-xl-12');
    const clonedContent = contentContainer.cloneNode(true);
    
    // Remove buttons and form elements
    clonedContent.querySelectorAll('button, .btn, input[type="submit"], .dynamic-lines-container').forEach(el => {
        el.remove();
    });
    
    printWindow.document.write(`
        <html>
            <head>
                <title>Packing Logistique - Export</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    .info-header, .totals-header {
                        background: #f8f9fa;
                        border: 1px solid #dee2e6;
                        margin: 10px 0;
                        padding: 15px;
                        border-radius: 4px;
                    }
                    .table { border-collapse: collapse; width: 100%; margin: 20px 0; }
                    .table th, .table td { border: 1px solid #000; padding: 8px; text-align: center; font-size: 11px; }
                    .table thead th { background: #e9ecef; font-weight: bold; }
                    input { border: 1px solid #ccc; padding: 4px; width: 100%; text-align: center; }
                    @media print { body { margin: 0; } }
                </style>
            </head>
            <body>
                ${clonedContent.outerHTML}
            </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.print();
    printWindow.close();
    
    // Reset button
    btn.innerHTML = originalText;
    btn.disabled = false;
}

document.addEventListener('input', function (event) {
    if (
        event.target.classList.contains('weight-pf') ||
        event.target.classList.contains('weight-empty') ||
        event.target.classList.contains('height') ||
        event.target.classList.contains('width')
    ) {
        calculateVrac80x120();
    }
});
</script>


@endsection
