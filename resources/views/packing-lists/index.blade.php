@extends('layouts.master')
<head><meta name="csrf-token" content="{{ csrf_token() }}"></head>
@section('css')
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
    <style>
        .designation-input {
            min-width: 260px;
        }
        
        /* Select2 styling for designation dropdowns */
        .select2-container {
            width: 100% !important;
        }
        .select2-container--bootstrap-5 .select2-selection {
            min-height: 38px;
            border: 1px solid #ced4da;
        }
        .select2-container--bootstrap-5 .select2-selection--single {
            height: 38px;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
            padding-left: 12px;
        }
        .select2-dropdown {
            z-index: 99999 !important;
        }
        .select2-container {
            z-index: 99999 !important;
        }
        .select2-container--open .select2-dropdown {
            z-index: 99999 !important;
        }
        /* Fix dropdown width consistency */
        .select2-container--bootstrap-5 .select2-selection--single {
            width: 100% !important;
            min-width: 200px !important;
            max-width: 100% !important;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            width: 100% !important;
            max-width: 100% !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
            display: block !important;
        }
        .select2-dropdown {
            min-width: 200px !important;
            width: auto !important;
        }
        /* Ensure table cell doesn't expand */
        .designation-select {
            max-width: 100% !important;
        }
        .designation-cell {
            max-width: 200px !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
        }
        /* Force ellipsis on Select2 selection text */
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            max-width: 180px !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
        }
        .small-input {
            width: 90px !important;
            max-width: 100%;
        }

        /* Optionnel : Forcer une table responsive en scroll */
        #items-table {
            min-width: 900px;
        }
        .sortable-ghost {
            background-color: #f0f0f0;
            opacity: 0.7;
        }
        #packingListsTable td, #packingListsTable th {
            padding-top: 6px !important;
            padding-bottom: 6px !important;
            font-size: 13px;
            vertical-align: middle !important;
            text-align: center;
        }
        
        .btn-sm i {
            font-size: 1rem;
        }
        .btn-sm {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 6px;
        }
        td.text-center .btn-sm:not(:last-child) {
            margin-right: 4px;
        }
        #packingListsTable td .btn-sm {
            margin: 0 2px;
        }
         .table thead th {
            font-weight: 800 !important;     /* gras fort */
            font-size: 10px !important;      /* plus grand */
            color: #212529 !important;       /* texte foncé */
            background-color: #b4b0b0 !important; /* gris clair optionnel */
            vertical-align: middle !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
             text-transform: uppercase;       /* optionnel : tout en majuscules */
         }

         /* Export Button Styles */
         .export-btn {
             background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
             border: none;
             border-radius: 8px;
             color: white;
             font-weight: 600;
             transition: all 0.3s ease;
             box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3);
         }

         .export-btn:hover {
             transform: translateY(-2px);
             box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
             background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
             color: white;
         }

         .export-btn:focus {
             box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
         }

         /* Modal Styles */
         .export-modal .modal-content {
             border: none;
             border-radius: 16px;
             box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
             overflow: hidden;
         }

         .export-modal .modal-header {
             background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
             border: none;
             padding: 1.5rem;
         }

         .export-modal .modal-title {
             color: white;
             font-weight: 600;
             font-size: 1.25rem;
         }

         .export-modal .modal-body {
             padding: 2rem;
             background: #f8f9fa;
         }

         .export-modal .modal-footer {
             background: white;
             border: none;
             padding: 1rem 2rem;
         }

         .export-option {
             background: white;
             border: 2px solid #e9ecef;
             border-radius: 12px;
             padding: 1.5rem;
             margin-bottom: 1rem;
             cursor: pointer;
             transition: all 0.3s ease;
             text-decoration: none;
             display: block;
         }

         .export-option:hover {
             border-color: #007bff;
             transform: translateY(-2px);
             box-shadow: 0 8px 25px rgba(0, 123, 255, 0.15);
             text-decoration: none;
         }

         .export-option.full:hover {
             border-color: #007bff;
             box-shadow: 0 8px 25px rgba(0, 123, 255, 0.15);
         }

         .export-option.simple:hover {
             border-color: #28a745;
             box-shadow: 0 8px 25px rgba(40, 167, 69, 0.15);
         }

         .export-icon {
             width: 48px;
             height: 48px;
             border-radius: 50%;
             display: flex;
             align-items: center;
             justify-content: center;
             margin-bottom: 1rem;
             font-size: 1.5rem;
         }

         .export-icon.full {
             background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
             color: white;
         }

         .export-icon.simple {
             background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
             color: white;
         }

         .export-title {
             font-size: 1.1rem;
             font-weight: 600;
             color: #333;
             margin-bottom: 0.5rem;
         }

         .export-subtitle {
             color: #6c757d;
             font-size: 0.9rem;
             margin: 0;
         }






    </style>
@endsection

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Packing Lists</h4>
            </div>
        </div>
    </div>
@endsection

@section('content')
        <div class="row row-sm">
            <div class="col-xl-12">
                <!-- Bouton pour ouvrir la modale -->
                <div class="d-flex justify-content-between align-items-center mb-4">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createPackingListModal">
                Nouvelle Packing List
            </button>
            <div style="width: 300px;">
                <input type="text" id="searchInput" class="form-control" placeholder="Rechercher...">
            </div>
        </div>

        <!-- Modal de création -->
        <div class="modal fade" id="createPackingListModal" tabindex="-1" role="dialog"
            aria-labelledby="createPackingListModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createPackingListModalLabel">Nouvelle Packing List</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        @include('packing-lists.form') {{-- on insère le formulaire --}}
                    </div>
                </div>
            </div>
        </div>

         <!-- Export Modal -->
         <div class="modal fade export-modal" id="exportModal" tabindex="-1" role="dialog" aria-labelledby="exportModalLabel" aria-hidden="true">
             <div class="modal-dialog modal-lg" role="document">
                 <div class="modal-content">
                     <div class="modal-header">
                         <h5 class="modal-title" id="exportModalLabel">
                             <i class="bi bi-download me-2"></i>
                             Choisir le type d'export
                         </h5>
                         <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer">
                             <span aria-hidden="true">&times;</span>
                         </button>
                     </div>
                     <div class="modal-body">
                         <div class="row">
                             <!-- Export Complet -->
                             <div class="col-md-6 mb-3">
                                 <div class="export-option full" onclick="exportPackingList('full')">
                                     <div class="export-icon full">
                                         <i class="bi bi-file-earmark-excel"></i>
                                     </div>
                                     <div class="export-title">Export Complet</div>
                                     <div class="export-subtitle">Toutes les colonnes incluses</div>
                                 </div>
                             </div>
                             
                             <!-- Export Simplifié -->
                             <div class="col-md-6 mb-3">
                                 <div class="export-option simple" onclick="exportPackingList('simple')">
                                     <div class="export-icon simple">
                                         <i class="bi bi-file-earmark-text"></i>
                                     </div>
                                     <div class="export-title">Export Simplifié</div>
                                     <div class="export-subtitle">Colonnes essentielles uniquement</div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <div class="modal-footer">
                         <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                             <i class="bi bi-x-circle me-1"></i>
                             Annuler
                         </button>
                     </div>
                 </div>
             </div>
         </div>

        <div class="card">
            <div class="card-header">Packing Lists enregistrées</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle" id="packingListsTable">
                        <thead>
                            <tr>
                                <th>Proforma</th>
                                <th>Client</th>
                                <th>Container</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($packingLists as $packingList)
                            <tr>
                                <td>{{ $packingList->proforma }}</td>
                                <td>{{ $packingList->client }}</td>
                                <td>{{ $packingList->container }}</td>
                                
                                <td>{{ $packingList->date->format('d/m/Y') }}</td>
                                <td class="text-center">
                                     <button type="button" class="btn export-btn btn-sm" title="Exporter Excel" onclick="showExportModal({{ $packingList->id }})">
                                         <i class="bi bi-download"></i>
                                     </button>
                                    <a href="{{ route('packing-lists.print', $packingList->id) }}" class="btn btn-info btn-sm" title="Imprimer" target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    <a href="{{ route('packing-lists.edit', $packingList->id) }}" class="btn btn-warning btn-sm" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="{{ route('packing-lists.show', $packingList->id) }}" class="btn btn-primary btn-sm" title="Afficher">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button onclick="duplicatePackingList({{ $packingList->id }})" class="btn btn-success btn-sm" title="Dupliquer">
                                        <i class="bi bi-files"></i>
                                    </button>
                                    <button onclick="deletePackingList({{ $packingList->id }})" class="btn btn-danger btn-sm" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Aucune Packing List enregistrée.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    console.log('jQuery and DOM ready');
    
    // Function to initialize Select2 for designation dropdowns
    window.initializeDesignationSelect2 = function(selectElement) {
        console.log('Initializing Select2 for:', selectElement);
        
        if (!$(selectElement).length) {
            console.error('Select element not found');
            return;
        }
        
        try {
            // First, let's try a simple version without AJAX to test if Select2 works
            console.log('Testing basic Select2 initialization...');
            
            // Load all products first
            fetch('/packing-lists/search-products?q=')
                .then(response => response.json())
                .then(data => {
                    console.log('Loaded products:', data.length);
                    
                    // Clear existing options
                    $(selectElement).empty();
                    $(selectElement).append('<option value="">Sélectionner un produit...</option>');
                    
                    // Add all products as options
                    data.forEach(function(product) {
                        $(selectElement).append('<option value="' + product + '">' + product + '</option>');
                    });
                    
                    // Now initialize Select2
                    $(selectElement).select2({
                        theme: 'bootstrap-5',
                        placeholder: 'Sélectionner un produit...',
                        allowClear: true,
                        dropdownParent: $('#createPackingListModal'),
                        language: {
                            noResults: function () {
                                return 'Aucun produit trouvé';
                            }
                        }
                    }).on('select2:select', function (e) {
                        console.log('Product selected:', e.params.data.text);
                        const selectedProduct = e.params.data.text;
                        const row = $(this).closest('tr');
                        const piecesInput = row.find('.pieces-field');
                        
                        // Get contained quantity for the selected product
                        fetch(`/box-quantities/contained?name=${encodeURIComponent(selectedProduct)}`)
                            .then(res => res.json())
                            .then(data => {
                                if (piecesInput.length) {
                                    piecesInput.val(data.contained_quantity || 0);
                                    updateQuantity(row[0]); // Update quantity calculation
                                }
                            })
                            .catch(error => {
                                console.error('Error fetching contained quantity:', error);
                            });
                    });
                    
                    console.log('Select2 initialized successfully');
                })
                .catch(error => {
                    console.error('Error loading products:', error);
                });
        } catch (error) {
            console.error('Error initializing Select2:', error);
        }
    };
});
</script>

<script>
let rowIdx = 0;

// Fonction pour ajouter une ligne au tableau
// Fonction pour ajouter une ligne au tableau
function addRow() {
    console.log('Adding new row, rowIdx:', rowIdx);
    const tbody = document.getElementById('items-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="form-control small-input pal-no-field" name="items[${rowIdx}][pal_no]" required autocomplete="off"></td>
       <td>
            <select class="form-control" name="items[${rowIdx}][type_pal]">
                <option value="_">_</option>
                <option value="ER">ER</option>
            </select>
        </td>
        <td><input type="number" step="0.01" class="form-control small-input" name="items[${rowIdx}][pal_kgs]" autocomplete="off"></td>
        <td class="designation-cell">
            <select class="form-control designation-select" name="items[${rowIdx}][designation]" required>
                <option value="">Sélectionner un produit...</option>
            </select>
        </td>
        <td><input type="number" class="form-control small-input quantity-field" name="items[${rowIdx}][quantity]" readonly autocomplete="off"></td>
        <td><input  type="number" class="form-control small-input boxes-field" name="items[${rowIdx}][boxes]" autocomplete="off" ></td>
        <td><input type="number" class="form-control small-input pieces-field" name="items[${rowIdx}][pieces]" value="48" ></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
    `;
    tbody.appendChild(tr);
    
    // Initialize Select2 for the new designation dropdown
    const designationSelect = tr.querySelector('.designation-select');
    console.log('Found designation select:', designationSelect);
    if (designationSelect) {
        window.initializeDesignationSelect2(designationSelect);
    } else {
        console.error('Designation select not found in new row');
    }
    
    rowIdx++;
    //sortAllRowsByPalNoEdit();
}


// Quand la modale s'ouvre, on ajoute 30 lignes si le tableau est vide
$('#createPackingListModal').on('shown.bs.modal', function () {
    const form = document.getElementById('packing-list-form');

    // 1. Réinitialise les champs principaux
    form.reset();

    // 2. Vide les lignes existantes
    const tbody = document.getElementById('items-body');
    tbody.innerHTML = '';

    // 3. Réinitialise l'index des lignes si nécessaire
    rowIdx = 0;

    // 4. Ajoute 30 lignes vides comme au démarrage
    /* for (let i = 0; i < 30; i++) {
        addRow();
    } */
    // Forcer le calcul des quantités si pieces est prérempli
    document.querySelectorAll('#items-body tr').forEach(row => {
        updateQuantity(row);
    });

    // Initialize Select2 for any existing designation dropdowns
    $('.designation-select').each(function() {
        if (!$(this).hasClass('select2-hidden-accessible')) {
            window.initializeDesignationSelect2(this);
        }
    });
});

// Activer le tri des lignes dans la création
new Sortable(document.getElementById('items-body'), {
    animation: 150,
    handle: 'td',
    ghostClass: 'sortable-ghost'
});


document.getElementById('add-row').addEventListener('click', function() {
    console.log('Add row button clicked');
    const tbody = document.getElementById('items-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="form-control small-input pal-no-field" name="items[${rowIdx}][pal_no]" required autocomplete="off"></td>
        <td>
            <select class="form-control" name="items[${rowIdx}][type_pal]">
                <option value="_">_</option>
                <option value="ER">ER</option>
            </select>
        </td>
        <td><input type="number" step="0.01" class="form-control small-input" name="items[${rowIdx}][pal_kgs]" autocomplete="off"></td>
        <td class="designation-cell">
            <select class="form-control designation-select" name="items[${rowIdx}][designation]" required>
                <option value="">Sélectionner un produit...</option>
            </select>
        </td>
        <td><input type="number" class="form-control small-input quantity-field" name="items[${rowIdx}][quantity]" readonly autocomplete="off"></td>
        <td><input type="number" class="form-control small-input boxes-field" name="items[${rowIdx}][boxes]" autocomplete="off"></td>
        <td><input type="number" class="form-control small-input pieces-field" name="items[${rowIdx}][pieces]" autocomplete="off" value="48"></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
    `;
    tbody.appendChild(tr);
    
    // Initialize Select2 for the new designation dropdown
    const designationSelect = tr.querySelector('.designation-select');
    console.log('Found designation select in add-row:', designationSelect);
    if (designationSelect) {
        window.initializeDesignationSelect2(designationSelect);
    } else {
        console.error('Designation select not found in add-row');
    }
    
    rowIdx++;
    sortAllRowsByPalNo();
});

document.getElementById('items-table').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-row')) {
        e.target.closest('tr').remove();
    }
});

// Fonction de calcul automatique de la quantité
 function updateQuantity(row) {
    const boxesInput = row.querySelector('.boxes-field');
    const piecesInput = row.querySelector('.pieces-field');
    const quantityInput = row.querySelector('.quantity-field');

    if (!boxesInput || !piecesInput || !quantityInput) return;

    const boxes = parseInt(boxesInput.value);
    const pieces = parseInt(piecesInput.value);

    if (isNaN(boxes)) {
        // Si BOXES est vide ou invalide, on fait quantity = pieces
        quantityInput.value = isNaN(pieces) ? 0 : pieces;
    } else {
        // Sinon, quantity = boxes * pieces
        quantityInput.value = boxes * (isNaN(pieces) ? 0 : pieces);
    }
} 

// Ajoutez également un event listener pour gérer les changements de select
document.getElementById('items-table').addEventListener('change', function(e) {
    if (e.target.tagName === 'SELECT' && e.target.name && e.target.name.includes('[type_pal]')) {
        // Le select a changé, la valeur est automatiquement mise à jour
        console.log('Type PAL sélectionné:', e.target.value);
    }
});

// Fonction pour déboguer - ajoutez ceci temporairement pour vérifier
function debugFormData() {
    const form = document.getElementById('packing-list-form');
    const formData = new FormData(form);
    
    console.log('=== DEBUG FORM DATA ===');
    for (let [key, value] of formData.entries()) {
        if (key.includes('type_pal')) {
            console.log(key, '=', value);
        }
    }
}


document.getElementById('items-table').addEventListener('input', function(e) {
    if (e.target.classList.contains('boxes-field') || e.target.classList.contains('pieces-field')) {
        const row = e.target.closest('tr');
        updateQuantity(row);
    }
});

// Initialiser la première ligne
window.addEventListener('DOMContentLoaded', function() {
    const firstRow = document.querySelector('#items-body tr');
    if (firstRow) {
        const boxes = firstRow.querySelector('.boxes-field');
        const pieces = firstRow.querySelector('.pieces-field');
        boxes && boxes.addEventListener('input', () => updateQuantity(firstRow));
        pieces && pieces.addEventListener('input', () => updateQuantity(firstRow));
    }
});

document.getElementById('packing-list-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    fetch("{{ route('packing-lists.store') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': formData.get('_token'),
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message || 'Erreur lors de l\'enregistrement.');
        }
    })
    .catch(() => alert('Erreur lors de l\'enregistrement.'));
});
</script>
<script>
    document.getElementById('searchInput').addEventListener('input', function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#packingListsTable tbody tr');

        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>
<script>
    // Insère une ligne TR à la bonne position selon son PAL N°
    function insertRowInOrder(row) {
        const tbody   = document.getElementById('items-body');
        const rows    = Array.from(tbody.querySelectorAll('tr')).filter(r => r !== row);

        const curValRaw = row.querySelector('.pal-no-field')?.value.trim() || '';
        const curVal    = isNaN(curValRaw) ? curValRaw : Number(curValRaw);

        // Cherche la première ligne dont la valeur PAL N° est > à la nôtre
        let insertBeforeRow = null;

        for (const r of rows) {
            const valRaw = r.querySelector('.pal-no-field')?.value.trim() || '';
            const val    = isNaN(valRaw) ? valRaw : Number(valRaw);

            if (curVal < val) {           // ordre croissant
                insertBeforeRow = r;
                break;
            }
        }

        if (insertBeforeRow) {
            tbody.insertBefore(row, insertBeforeRow);
        } else {
            tbody.appendChild(row);       // va en bas si c’est le plus grand
        }
    }

    function sortAllRowsByPalNo() {
        const tbody = document.getElementById('items-body');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        const filled = rows.filter(row => {
            const pal = row.querySelector('.pal-no-field')?.value.trim();
            return pal !== '' && pal !== '0';
        });

        const zeros = rows.filter(row => {
            const pal = row.querySelector('.pal-no-field')?.value.trim();
            return pal === '0';
        });

        const empty = rows.filter(row => {
            const pal = row.querySelector('.pal-no-field')?.value.trim();
            return pal === '';
        });

        // Trie les PAL N° >= 1
        filled.sort((a, b) => {
            const valA = a.querySelector('.pal-no-field')?.value.trim();
            const valB = b.querySelector('.pal-no-field')?.value.trim();

            if (!isNaN(valA) && !isNaN(valB)) {
                return Number(valA) - Number(valB);
            }

            return valA.localeCompare(valB);
        });
        tbody.innerHTML = '';
        [...filled, ...zeros, ...empty].forEach(row => tbody.appendChild(row));
    }


</script>
<script>
    function deletePackingList(id) {
        if (!confirm("Confirmer la suppression de cette Packing List ?")) return;

        fetch(`/packing-lists/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message || 'Supprimé avec succès');
                window.location.reload();
            } else {
                alert(data.message || 'Échec de la suppression');
            }
        })
        .catch(() => alert('Erreur serveur'));
    }

    function duplicatePackingList(id) {
        if (!confirm("Confirmer la duplication de cette Packing List ?")) return;

        fetch(`/packing-lists/${id}/duplicate`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message || 'Packing List dupliquée avec succès');
                window.location.reload();
            } else {
                alert(data.message || 'Échec de la duplication');
            }
        })
        .catch(() => alert('Erreur serveur'));
    }

    window.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('#items-body tr').forEach(row => {
            updateQuantity(row);
        });
    });


function addCustomRows() {
    const tbody = document.getElementById('items-body');
    if (!tbody) {
        alert('Le tableau n\'est pas encore chargé. Veuillez ouvrir la modale avant de générer les lignes.');
        return;
    }

    const count = parseInt(document.getElementById('linesCount').value);
    if (!isNaN(count) && count > 0) {
        for (let i = 0; i < count; i++) {
            addRow();
        }
        sortAllRowsByPalNo(); // Optionnel
    } else {
        alert('Veuillez saisir un nombre valide de lignes.');
    }
}

// ========================================
// FONCTION DROPDOWN POUR CHAMP CLIENT
// ========================================
document.addEventListener('DOMContentLoaded', function () {
    const clientInput = document.getElementById('client');
    const dropdown = document.getElementById('client-dropdown');
    
    if (clientInput && dropdown) {
        console.log('Client input found, setting up dropdown');
        
        // Cacher le dropdown quand on clique ailleurs
        document.addEventListener('click', function(e) {
            if (!clientInput.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });
        
        clientInput.addEventListener('input', function () {
            const query = this.value.trim();
            
            console.log('Client input changed:', query);
            
            if (query.length < 2) {
                dropdown.style.display = 'none';
                return;
            }
            
            // Construction de l'URL avec le bon chemin
            const url = `${window.location.origin}/packing/designations?q=${encodeURIComponent(query)}`;
            console.log('Fetching from URL:', url);
            
            fetch(url, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Data received:', data);
                
                // Vider le dropdown
                dropdown.innerHTML = '';
                
                if (data.length === 0) {
                    dropdown.style.display = 'none';
                    return;
                }
                
                // Ajouter les options
                data.forEach(designation => {
                    const item = document.createElement('button');
                    item.className = 'dropdown-item';
                    item.type = 'button';
                    item.textContent = designation;
                    
                    item.addEventListener('click', function() {
                        clientInput.value = designation;
                        dropdown.style.display = 'none';
                    });
                    
                    dropdown.appendChild(item);
                });
                
                // Afficher le dropdown
                dropdown.style.display = 'block';
            })
            .catch(error => {
                console.error('Error fetching client designations:', error);
                dropdown.style.display = 'none';
            });
        });
        
        // Gérer les touches fléchées et Enter
        clientInput.addEventListener('keydown', function(e) {
            const items = dropdown.querySelectorAll('.dropdown-item');
            let activeItem = dropdown.querySelector('.dropdown-item:focus');
            let activeIndex = activeItem ? Array.from(items).indexOf(activeItem) : -1;
            
            switch(e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    if (dropdown.style.display === 'block') {
                        activeIndex = activeIndex < items.length - 1 ? activeIndex + 1 : 0;
                        items[activeIndex]?.focus();
                    }
                    break;
                    
                case 'ArrowUp':
                    e.preventDefault();
                    if (dropdown.style.display === 'block') {
                        activeIndex = activeIndex > 0 ? activeIndex - 1 : items.length - 1;
                        items[activeIndex]?.focus();
                    }
                    break;
                    
                case 'Enter':
                    e.preventDefault();
                    if (activeItem) {
                        activeItem.click();
                    }
                    break;
                    
                case 'Escape':
                    dropdown.style.display = 'none';
                    break;
            }
        });
    } else {
        console.log('Client input or dropdown not found');
    }
});

// Export modal functions
let currentPackingListId = null;

function showExportModal(packingListId) {
    currentPackingListId = packingListId;
    $('#exportModal').modal('show');
}

function exportPackingList(type) {
    if (!currentPackingListId) {
        alert('Erreur: ID de packing list non trouvé');
        return;
    }
    
    let exportUrl;
    if (type === 'full') {
        exportUrl = `/packing-lists/${currentPackingListId}/export`;
    } else if (type === 'simple') {
        exportUrl = `/packing-lists/${currentPackingListId}/export-simple`;
    } else {
        alert('Type d\'export non reconnu');
        return;
    }
    
    // Close modal
    $('#exportModal').modal('hide');
    
    // Redirect to export URL
    window.location.href = exportUrl;
}

</script>
@endsection 