@extends('layouts.master')
@section('css')
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    
    <style>
        .sortable-ghost {
            background-color: #f0f0f0;
            opacity: 0.7;
        }

        /* Weight Set Form Styling */
        .weight-set-row {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            position: relative;
        }

        .weight-set-row .remove-row {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .weight-set-row .remove-row:hover {
            background: #c82333;
        }

        .weight-set-row .form-control:disabled {
            background-color: #e9ecef;
            color: #6c757d;
        }

        .weight-set-row .form-label {
            font-weight: 600;
            color: #495057;
        }

        /* Delete button styling */
        .delete-weight-set-btn {
            padding: 4px 8px;
            font-size: 12px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .delete-weight-set-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
        }

        .delete-weight-set-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
            margin-bottom: 3px;
            font-size: 0.85rem;
        }

        .weight-set-row .form-control {
            font-size: 0.85rem;
            padding: 6px 8px;
        }

        .weight-set-row .row {
            margin-bottom: 0;
            align-items: end;
        }

        .weight-set-row .col-md-1 {
            padding-left: 5px;
            padding-right: 5px;
        }

        .weight-set-row .col-md-3 {
            padding-right: 10px;
        }

        /* Responsive adjustments for smaller screens */
        @media (max-width: 1200px) {
            .weight-set-row .col-md-1 {
                flex: 0 0 14.28%;
                max-width: 14.28%;
            }
        }

        @media (max-width: 768px) {
            .weight-set-row .row {
                flex-direction: column;
            }
            
            .weight-set-row .col-md-1,
            .weight-set-row .col-md-3 {
                flex: 0 0 100%;
                max-width: 100%;
                margin-bottom: 10px;
            }
        }

        #weight-set-rows:empty::before {
            content: "No weight set items added yet. Click 'Add Weight Set Item' to start.";
            display: block;
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 20px;
            background-color: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
        }

    </style>
@endsection
@section('content')
<div class="row row-sm">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header">Modifier la Packing List</div>
            <div class="card-body">
                <form id="packing-list-edit-form">
                    @csrf
                    @method('PUT')

                    <input type="hidden" id="packing-list-id" value="{{ $packingList->id }}">
                    <input type="hidden" name="deleted_items" id="deleted-items-edit">

                    {{-- Main fields layout: 2x3 grid on left, Notes on right --}}
                    <div class="row mb-3">
                        {{-- Left section: 2x3 grid --}}
                        <div class="col-md-8">
                            <div class="row">
                                {{-- First row --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Container</label>
                                    <input type="text" class="form-control" name="container" value="{{ $packingList->container }}" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Client</label>
                                    <input type="text" class="form-control" name="client" value="{{ $packingList->client }}" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Proforma</label>
                                    <input type="text" class="form-control" name="proforma" value="{{ $packingList->proforma }}" required>
                                </div>
                            </div>
                            <div class="row">
                                {{-- Second row --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Date</label>
                                    <input type="date" class="form-control" name="date" value="{{ \Carbon\Carbon::parse($packingList->date)->format('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Navalock</label>
                                    <input type="text" class="form-control" name="navalock" value="{{ $packingList->navalock }}" placeholder="Navalock">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Volume</label>
                                    <input type="text" class="form-control" name="volume" value="{{ $packingList->volume }}" placeholder="Volume">
                                </div>
                            </div>
                        </div>
                        
                        {{-- Right section: Notes field --}}
                        <div class="col-md-4">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="6" placeholder="Ajoutez des notes pour cette packing list...">{{ $packingList->notes }}</textarea>
                        </div>
                    </div>

                    {{-- Tableau des items --}}
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="items-table-edit">
                            <thead>
                                <tr>
                                    <th>PAL N°</th>
                                    <th>TYPE PAL</th> 
                                    <th>PAL KGS</th>
                                    <th style="width:50%">DESIGNATION</th>
                                    <th>QUANTITY</th>
                                    <th>BOXES</th>
                                    <th>PIECES</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="items-body-edit">
                                @foreach($packingList->items as $index => $item)
                                <tr>
                                    @if(isset($item->id))
                                        <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                    @endif
                                    <td><input type="text" class="form-control pal-no-field" name="items[{{ $index }}][pal_no]" value="{{ $item->pal_no }}" required></td>
                                    <td>
                                        <select class="form-control" name="items[{{ $index }}][type_pal]">
                                            <option value="_" {{ $item->type_pal == '_' ? 'selected' : '' }}>_</option>
                                            <option value="ER" {{ $item->type_pal == 'ER' ? 'selected' : '' }}>ER</option>
                                        </select>
                                    </td>
                                    <td><input type="number" step="0.01" class="form-control" name="items[{{ $index }}][pal_kgs]" value="{{ $item->pal_kgs }}"></td>
                                    <td><input type="text" class="form-control designation-input" name="items[{{ $index }}][designation]" value="{{ $item->designation }}" required></td>
                                    <td><input type="number" class="form-control quantity-field" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" readonly></td>
                                    <td><input type="number" class="form-control boxes-field" name="items[{{ $index }}][boxes]" value="{{ $item->boxes }}"></td>
                                    <td><input type="number" class="form-control pieces-field" name="items[{{ $index }}][pieces]" value="{{ $item->pieces }}"></td>
                                    <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <input type="number" id="row-count-input" class="form-control d-inline-block me-2" style="width: 100px;" placeholder="Nb lignes" min="1" value="1">
                            <button type="button" class="btn btn-secondary me-2" id="add-row-edit">Ajouter</button>
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </div>


                        <a href="{{ route('packing-lists.index') }}" class="btn btn-secondary">Fermer</a>

                    </div>

                </form>

                <!-- Weight Set Section -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-weight me-2"></i>Weight Set Configuration
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="weight-set-form">
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-success" id="add-weight-set-row">
                                        <i class="fas fa-plus me-2"></i>Add Weight Set Item
                                    </button>
                                </div>
                            </div>
                            
                            <div id="weight-set-rows">
                                <!-- Dynamic rows will be added here -->
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-primary" id="save-weight-sets">
                                        <i class="fas fa-save me-2"></i>Save Weight Sets
                                    </button>
                                    <button type="button" class="btn btn-secondary" id="clear-weight-sets">
                                        <i class="fas fa-trash me-2"></i>Clear All
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Display existing weight sets -->
                        @if($packingList->weightSets && $packingList->weightSets->count() > 0)
                        <div class="mt-4">
                            <h6>Existing Weight Sets:</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered" id="existing-weight-sets-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 25%;">Item</th>
                                            <th style="width: 8%;">Qty</th>
                                            <th style="width: 10%;">Unit Wt (g)</th>
                                            <th style="width: 10%;">Total Wt (kg)</th>
                                            <th style="width: 10%;">Unit Price (€)</th>
                                            <th style="width: 10%;">Total Value (€)</th>
                                            <th style="width: 8%;" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($packingList->weightSets as $weightSet)
                                        <tr data-weight-set-id="{{ $weightSet->id }}">
                                            <td>{{ $weightSet->Item }}</td>
                                            <td>{{ $weightSet->Qty }}</td>
                                            <td>{{ \App\Models\WeightSetPackingList::getItemData()[$weightSet->Item]['weight'] ?? 'N/A' }}</td>
                                            <td>{{ number_format($weightSet->Total_weight, 3) }}</td>
                                            <td>{{ $weightSet->Unit_value }}</td>
                                            <td>{{ number_format($weightSet->Total_Value, 2) }}</td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm delete-weight-set-btn" 
                                                        data-weight-set-id="{{ $weightSet->id }}" 
                                                        title="Delete this weight set">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('input', function (e) {
    if (e.target.classList.contains('designation-input')) {
        let input = e.target;
        let query = input.value;

        if (query.length < 2) return;
         fetch(`/box-quantities/contained?name=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
            const row = e.target.closest('tr');
            const piecesInput = row.querySelector('.pieces-field');
            if (piecesInput) {
                piecesInput.value = data.contained_quantity || 0;
                updateQuantity(row); // met aussi à jour le champ quantity
            }
        });


        fetch(`/packing-lists/search-products?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                let list = document.getElementById('designation-datalist');
                if (list) list.remove(); // remove old list

                list = document.createElement('datalist');
                list.id = 'designation-datalist';

                data.forEach(name => {
                    const option = document.createElement('option');
                    option.value = name;
                    list.appendChild(option);
                });

                document.body.appendChild(list);
                input.setAttribute('list', 'designation-datalist');
            });
    }
});
</script>
<script>
let rowIdx = {{ count($packingList->items) }};

// Activer le tri des lignes dans la page d'édition
new Sortable(document.getElementById('items-body-edit'), {
    animation: 150,
    handle: 'td',
    ghostClass: 'sortable-ghost'
});


// Ajouter une nouvelle ligne
/* document.getElementById('add-row-edit').addEventListener('click', function() {
    const tbody = document.getElementById('items-body-edit');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="form-control pal-no-field" name="items[${rowIdx}][pal_no]" required></td>
        <td><input type="number" step="0.01" class="form-control" name="items[${rowIdx}][pal_kgs]"></td>
        <td><input type="text" class="form-control designation-input" name="items[${rowIdx}][designation]" required></td>
        <td><input type="number" class="form-control quantity-field" name="items[${rowIdx}][quantity]" readonly></td>
        <td><input type="number" class="form-control boxes-field" name="items[${rowIdx}][boxes]"></td>
        <td><input type="number" class="form-control pieces-field" name="items[${rowIdx}][pieces]" value="48"></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
    `;
    tbody.appendChild(tr);
    rowIdx++;
    sortAllRowsByPalNoEdit();
}); */

document.getElementById('add-row-edit').addEventListener('click', function () {
    const tbody = document.getElementById('items-body-edit');
    const countInput = document.getElementById('row-count-input');
    const numRowsToAdd = parseInt(countInput.value) || 1;

    for (let i = 0; i < numRowsToAdd; i++) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" class="form-control pal-no-field" name="items[${rowIdx}][pal_no]" required></td>
            <td>
                <select class="form-control" name="items[${rowIdx}][type_pal]">
                    <option value="_" selected>_</option>
                    <option value="ER">ER</option>
                </select>
            </td>
            <td><input type="number" step="0.01" class="form-control" name="items[${rowIdx}][pal_kgs]"></td>
            <td><input type="text" class="form-control designation-input" name="items[${rowIdx}][designation]" required></td>
            <td><input type="number" class="form-control quantity-field" name="items[${rowIdx}][quantity]" readonly></td>
            <td><input type="number" class="form-control boxes-field" name="items[${rowIdx}][boxes]"></td>
            <td><input type="number" class="form-control pieces-field" name="items[${rowIdx}][pieces]" value="48"></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
        `;
        tbody.appendChild(tr);
        rowIdx++;
    }

    // Don't auto-sort when adding rows - preserve drag and drop order
});

// Function to update order values based on current DOM position
function updateOrderValues() {
    const tbody = document.getElementById('items-body-edit');
    const rows = tbody.querySelectorAll('tr');
    
    rows.forEach((row, index) => {
        // Update the name attributes to reflect the new order
        const inputs = row.querySelectorAll('input, select');
        inputs.forEach(input => {
            if (input.name) {
                // Extract the field name from the current name attribute
                const match = input.name.match(/items\[(\d+)\]\[(.+)\]/);
                if (match) {
                    const fieldName = match[2];
                    input.name = `items[${index}][${fieldName}]`;
                }
            }
        });
    });
}

// Supprimer une ligne
document.getElementById('items-table-edit').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-row')) {
        const row = e.target.closest('tr');
        const idInput = row.querySelector('input[name*="[id]"]');
        if (idInput) {
            // Add the ID to the deleted_items hidden input
            let deleted = document.getElementById('deleted-items-edit').value;
            let ids = deleted ? deleted.split(',') : [];
            ids.push(idInput.value);
            document.getElementById('deleted-items-edit').value = ids.join(',');
        }
        row.remove();
    }
});

// Calcul automatique de quantity
function updateQuantity(row) {
    const boxesInput = row.querySelector('.boxes-field');
    const piecesInput = row.querySelector('.pieces-field');
    const quantityInput = row.querySelector('.quantity-field');

    if (!boxesInput || !piecesInput || !quantityInput) return;

    const boxes = parseInt(boxesInput.value);
    const pieces = parseInt(piecesInput.value);

    if (isNaN(boxes) || boxes === 0) {
        quantityInput.value = isNaN(pieces) ? 0 : pieces;
    } else {
        quantityInput.value = boxes * (isNaN(pieces) ? 0 : pieces);
    }
}

function sortAllRowsByPalNoEdit() {
    const tbody = document.getElementById('items-body-edit');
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

    filled.sort((a, b) => {
        const valA = a.querySelector('.pal-no-field').value.trim();
        const valB = b.querySelector('.pal-no-field').value.trim();
        return Number(valA) - Number(valB);
    });

    tbody.innerHTML = '';
    [...filled, ...zeros, ...empty].forEach(row => tbody.appendChild(row));
}



document.getElementById('items-table-edit').addEventListener('input', handleQuantityChange);
document.getElementById('items-table-edit').addEventListener('change', handleQuantityChange);

function handleQuantityChange(e) {
    if (e.target.classList.contains('boxes-field') || e.target.classList.contains('pieces-field')) {
        const row = e.target.closest('tr');
        updateQuantity(row);
    }
}


// Envoi du formulaire en AJAX
document.getElementById('packing-list-edit-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const id = document.getElementById('packing-list-id').value;
    const form = e.target;
    // 🔄 Update order values based on current DOM position (preserves drag and drop order)
    updateOrderValues();

    const formData = new FormData(form);

    fetch(`/packing-lists/${id}`, {
        method: 'POST', // Laravel accepte POST + _method=PUT
        headers: {
            'X-CSRF-TOKEN': formData.get('_token')
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Packing List mise à jour avec succès ✅');
            window.location.href = '/packing-lists';
        } else {
            alert(data.message || 'Erreur lors de la mise à jour ❌');
        }
    })
    .catch(() => alert('Erreur serveur lors de la mise à jour ❌'));
});

// 🔄 Calculer automatiquement les quantités à l'ouverture de la page et trier par PAL N°
window.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('#items-body-edit tr').forEach(row => {
        updateQuantity(row);
    });
    
    // Trier les items par PAL N° au chargement de la page
    sortAllRowsByPalNoEdit();
});


// Mise à jour immédiate des quantités au chargement
document.querySelectorAll('#items-body-edit tr').forEach(updateQuantity);
// Réagir à tout changement sur les champs boxes et pieces
const tableEdit = document.getElementById('items-table-edit');
tableEdit.addEventListener('input', handleQuantityChange);
tableEdit.addEventListener('change', handleQuantityChange);

function handleQuantityChange(e) {
    if (
        e.target.classList.contains('boxes-field') ||
        e.target.classList.contains('pieces-field')
    ) {
        const row = e.target.closest('tr');
        updateQuantity(row);
    }
}

// Weight Set Functionality
let itemData = {};
let weightSetRowCounter = 0;

// Load item data on page load
document.addEventListener('DOMContentLoaded', function() {
    loadItemData();
});

function loadItemData() {
    fetch('{{ route("packing-lists.weight-set.item-data") }}')
        .then(response => response.json())
        .then(data => {
            itemData = data;
        })
        .catch(error => {
            console.error('Error loading item data:', error);
        });
}

// Add weight set row
document.getElementById('add-weight-set-row').addEventListener('click', function() {
    addWeightSetRow();
});

function addWeightSetRow() {
    weightSetRowCounter++;
    const container = document.getElementById('weight-set-rows');
    
    const rowHtml = `
        <div class="weight-set-row" data-row-id="${weightSetRowCounter}">
            <button type="button" class="remove-row" onclick="removeWeightSetRow(${weightSetRowCounter})">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Item <span class="text-danger">*</span></label>
                    <select class="form-control item-select" data-row="${weightSetRowCounter}" required>
                        <option value="">Select an item</option>
                        ${Object.keys(itemData).map(item => 
                            `<option value="${item}">${item}</option>`
                        ).join('')}
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label">Qty <span class="text-danger">*</span></label>
                    <input type="number" class="form-control qty-input" data-row="${weightSetRowCounter}" min="1" required>
                </div>
                <div class="col-md-1">
                    <label class="form-label">Unit Wt (g)</label>
                    <input type="number" class="form-control unit-weight" data-row="${weightSetRowCounter}" disabled>
                </div>
                <div class="col-md-1">
                    <label class="form-label">Total Wt (kg)</label>
                    <input type="number" class="form-control total-weight" data-row="${weightSetRowCounter}" disabled>
                </div>
                <div class="col-md-1">
                    <label class="form-label">Unit Price (€)</label>
                    <input type="number" class="form-control unit-price" data-row="${weightSetRowCounter}" disabled>
                </div>
                <div class="col-md-1">
                    <label class="form-label">Total Value (€)</label>
                    <input type="number" class="form-control total-value" data-row="${weightSetRowCounter}" disabled>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', rowHtml);
    
    // Add event listeners to the new row
    const newRow = container.querySelector(`[data-row-id="${weightSetRowCounter}"]`);
    addWeightSetRowEventListeners(newRow);
}

function removeWeightSetRow(rowId) {
    const row = document.querySelector(`[data-row-id="${rowId}"]`);
    if (row) {
        row.remove();
    }
}

function addWeightSetRowEventListeners(row) {
    const itemSelect = row.querySelector('.item-select');
    const qtyInput = row.querySelector('.qty-input');
    
    itemSelect.addEventListener('change', function() {
        updateWeightSetCalculations(row);
    });
    
    qtyInput.addEventListener('input', function() {
        updateWeightSetCalculations(row);
    });
}

function updateWeightSetCalculations(row) {
    const itemSelect = row.querySelector('.item-select');
    const qtyInput = row.querySelector('.qty-input');
    const unitWeightInput = row.querySelector('.unit-weight');
    const totalWeightInput = row.querySelector('.total-weight');
    const unitPriceInput = row.querySelector('.unit-price');
    const totalValueInput = row.querySelector('.total-value');
    
    const selectedItem = itemSelect.value;
    const qty = parseFloat(qtyInput.value) || 0;
    
    if (selectedItem && itemData[selectedItem]) {
        const itemInfo = itemData[selectedItem];
        const unitWeight = itemInfo.weight;
        const unitPrice = itemInfo.price;
        
        // Set unit values
        unitWeightInput.value = unitWeight;
        unitPriceInput.value = unitPrice;
        
        // Calculate totals
        const totalWeight = (qty * unitWeight) / 1000; // Convert grams to kg
        const totalValue = qty * unitPrice;
        
        totalWeightInput.value = totalWeight.toFixed(3); // 3 decimal places for kg
        totalValueInput.value = totalValue.toFixed(2);
    } else {
        // Clear all fields if no item selected
        unitWeightInput.value = '';
        unitPriceInput.value = '';
        totalWeightInput.value = '';
        totalValueInput.value = '';
    }
}

// Save weight sets
document.getElementById('save-weight-sets').addEventListener('click', function() {
    saveWeightSets();
});

function saveWeightSets() {
    const rows = document.querySelectorAll('.weight-set-row');
    const weightSets = [];
    
    let hasErrors = false;
    
    rows.forEach((row, index) => {
        const itemSelect = row.querySelector('.item-select');
        const qtyInput = row.querySelector('.qty-input');
        
        if (!itemSelect.value || !qtyInput.value) {
            hasErrors = true;
            row.style.borderColor = '#dc3545';
            return;
        }
        
        row.style.borderColor = '#dee2e6';
        
        weightSets.push({
            Item: itemSelect.value,
            Qty: parseInt(qtyInput.value)
        });
    });
    
    if (hasErrors) {
        alert('Please fill in all required fields (Item and Qty)');
        return;
    }
    
    if (weightSets.length === 0) {
        alert('Please add at least one weight set item');
        return;
    }
    
    // Show loading state
    const saveBtn = document.getElementById('save-weight-sets');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
    saveBtn.disabled = true;
    
    // Send data to server
    fetch(`{{ route('packing-lists.weight-set.store', $packingList->id) }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            weight_sets: weightSets
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Weight sets saved successfully!');
            location.reload(); // Reload to show updated data
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error saving weight sets');
    })
    .finally(() => {
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;
    });
}

// Clear weight sets
document.getElementById('clear-weight-sets').addEventListener('click', function() {
    if (confirm('Are you sure you want to clear all weight set items from the database?')) {
        const clearBtn = this;
        const originalText = clearBtn.innerHTML;
        clearBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Clearing...';
        clearBtn.disabled = true;
        
        fetch(`{{ route('packing-lists.weight-set.clear', $packingList->id) }}`, {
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
                alert(data.message);
                location.reload(); // Reload to show updated data
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error clearing weight sets');
        })
        .finally(() => {
            clearBtn.innerHTML = originalText;
            clearBtn.disabled = false;
        });
    }
});

// Delete individual weight sets
document.addEventListener('click', function(e) {
    if (e.target.closest('.delete-weight-set-btn')) {
        const button = e.target.closest('.delete-weight-set-btn');
        const weightSetId = button.getAttribute('data-weight-set-id');
        const row = button.closest('tr');
        
        if (confirm('Are you sure you want to delete this weight set?')) {
            const originalContent = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            button.disabled = true;
            
            fetch(`{{ route('packing-lists.weight-set.delete', ['packingListId' => $packingList->id, 'weightSetId' => '__WEIGHT_SET_ID__']) }}`.replace('__WEIGHT_SET_ID__', weightSetId), {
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
                    // Remove the row from the table
                    row.remove();
                    
                    // Check if table is empty and hide it
                    const tbody = document.querySelector('#existing-weight-sets-table tbody');
                    if (tbody && tbody.children.length === 0) {
                        const tableContainer = document.querySelector('#existing-weight-sets-table').closest('.mt-4');
                        if (tableContainer) {
                            tableContainer.style.display = 'none';
                        }
                    }
                    
                    alert(data.message);
                } else {
                    alert('Error: ' + data.message);
                    // Restore button state
                    button.innerHTML = originalContent;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting weight set');
                // Restore button state
                button.innerHTML = originalContent;
                button.disabled = false;
            });
        }
    }
});
</script>
@endsection
